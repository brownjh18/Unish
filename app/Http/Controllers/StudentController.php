<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\PesapalPaymentSync;
use App\Services\PesapalService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->check() && auth()->user()->role === 'student', 403);

            return $next($request);
        });
    }

    private function accessibleCourseIds($studentId): array
    {
        $classIds = \App\Models\SchoolClass::whereHas('students', fn ($q) => $q->where('student_id', $studentId))->pluck('id');

        $compulsoryClassCourseIds = Course::whereIn('class_id', $classIds)
            ->where('is_compulsory', true)
            ->pluck('id');

        $optionalEnrolledIds = Course::whereIn('class_id', $classIds)
            ->where('is_compulsory', false)
            ->whereHas('students', fn ($q) => $q->where('student_id', $studentId))
            ->pluck('id');

        $directCourseIds = Course::whereHas('students', fn ($q) => $q->where('student_id', $studentId))->pluck('id');

        return $compulsoryClassCourseIds->merge($optionalEnrolledIds)->merge($directCourseIds)->unique()->values()->all();
    }

    private function canAccessCourse(Course $course, int $studentId): bool
    {
        $inClass = $course->schoolClass && $course->schoolClass->students()->where('student_id', $studentId)->exists();

        if ($course->is_compulsory) {
            return $inClass || $course->students()->where('student_id', $studentId)->exists();
        }

        return $course->students()->where('student_id', $studentId)->exists();
    }

    public function dashboard()
    {
        if (auth()->user()->role !== 'student') {
            abort(403);
        }

        $student = auth()->user();
        $courseIds = $this->accessibleCourseIds($student->id);

        $classes = $student->classes ?? collect();
        $assignments = Assignment::whereIn('course_id', $courseIds)->with('course')->get() ?? collect();
        $submissions = AssignmentSubmission::where('student_id', $student->id)->with('assignment')->get() ?? collect();

        $totalAssignments = AssignmentSubmission::where('student_id', $student->id)->count();
        $gradedAssignments = AssignmentSubmission::where('student_id', $student->id)->whereNotNull('grade')->count();
        $averageGrade = AssignmentSubmission::where('student_id', $student->id)->whereNotNull('grade')->avg('grade');

        $upcomingAssignments = Assignment::whereIn('course_id', $courseIds)
            ->where('due_date', '>', now())
            ->where('due_date', '<=', now()->addDays(7))
            ->with('course')
            ->orderBy('due_date')
            ->get();

        $allInvoices = \App\Models\Invoice::where('student_id', $student->id)->with('payments')->get();
        $pendingInvoices = $allInvoices->sum(function ($inv) {
            $paid = (float) $inv->payments->where('status', 'completed')->sum('amount');
            return max(0, (float) $inv->amount - $paid);
        });

        $recentNotifications = $student->notifications()
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'classes',
            'assignments',
            'submissions',
            'totalAssignments',
            'gradedAssignments',
            'averageGrade',
            'upcomingAssignments',
            'pendingInvoices',
            'recentNotifications'
        ));
    }

    public function assignments()
    {
        $student = auth()->user();
        $assignments = Assignment::whereIn('course_id', $this->accessibleCourseIds($student->id))->with('course')->get();

        $submissions = AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        return view('student.assignments.index', compact('assignments', 'submissions'));
    }

    public function showAssignment(Assignment $assignment)
    {
        $student = auth()->user();
        $assignment->loadMissing('course.schoolClass', 'course.students');

        $inClass = $assignment->course->schoolClass && $assignment->course->schoolClass->students()->where('student_id', $student->id)->exists();
        if (! $this->canAccessCourse($assignment->course, $student->id) && ! $inClass) {
            abort(403, 'You do not have access to this assignment.');
        }

        $submission = AssignmentSubmission::firstOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            ['status' => 'draft']
        );

        $questions = $assignment->assessmentQuestions()->with('options')->get();
        $attempt = \App\Models\AssessmentAttempt::where('assessable_type', \App\Models\Assignment::class)
            ->where('assessable_id', $assignment->id)
            ->where('user_id', $student->id)
            ->with('responses')
            ->first();

        return view('student.assignment-show', compact('assignment', 'submission', 'questions', 'attempt'));
    }

    public function submitAssignment(Request $request, Assignment $assignment)
    {
        $student = auth()->user();
        $assignment->loadMissing('course.schoolClass', 'course.students');

        if (! $this->canAccessCourse($assignment->course, $student->id)) {
            abort(403, 'You do not have access to this assignment.');
        }

        if (! $assignment->acceptsSubmissions()) {
            $message = $assignment->submissions_closed
                ? 'Submissions for this assignment are closed.'
                : 'This assignment is past its due date and no longer accepts submissions.';

            return redirect()->back()->with('error', $message);
        }

        $request->validate([
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,zip,ppt,pptx,xls,xlsx|max:10240',
            'files' => 'nullable|array|max:10',
            'files.*' => 'file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,zip,ppt,pptx,xls,xlsx|max:10240',
        ]);

        $submission = AssignmentSubmission::firstOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id]
        );

        $records = $submission->fileRecords();
        $incoming = [];
        if ($request->hasFile('files')) {
            $incoming = $request->file('files');
        } elseif ($request->hasFile('file')) {
            $incoming = [$request->file('file')];
        }

        foreach ($incoming as $file) {
            $original = $file->getClientOriginalName();
            $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $original);
            $path = $file->storeAs('assignments/submissions/'.$assignment->id.'/'.$student->id, time().'_'.$safe, 'public');
            $records[] = ['path' => $path, 'original_name' => $original];
        }

        $submission->files = array_values($records);
        $submission->file_path = $records[0]['path'] ?? null;
        $submission->submitted_at = now();
        $submission->status = 'submitted';
        $submission->save();

        return redirect()->back()->with('success', 'Assignment submitted successfully!');
    }

    public function removeSubmission(Request $request, Assignment $assignment)
    {
        $student = auth()->user();
        $assignment->loadMissing('course.schoolClass', 'course.students');

        if (! $this->canAccessCourse($assignment->course, $student->id)) {
            abort(403, 'You do not have access to this assignment.');
        }

        if (! $assignment->acceptsSubmissions()) {
            return redirect()->back()->with('error', 'This submission can no longer be changed because submissions are closed.');
        }

        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        if ($submission) {
            foreach ($submission->fileRecords() as $f) {
                if (!empty($f['path'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($f['path']);
                }
            }
            $submission->files = [];
            $submission->file_path = null;
            $submission->submitted_at = null;
            $submission->status = 'draft';
            $submission->grade = null;
            $submission->feedback = null;
            $submission->save();
        }

        return redirect()->back()->with('success', 'Submission removed. You can upload a new file before the deadline.');
    }

    public function submitAssignmentAttempt(Request $request, Assignment $assignment)
    {
        $student = auth()->user();
        $assignment->loadMissing('course.schoolClass', 'course.students', 'assessmentQuestions.options');
        if (! $this->canAccessCourse($assignment->course, $student->id)) abort(403);
        if (! $assignment->acceptsSubmissions()) return back()->with('error', 'Submissions are closed.');

        $attempt = \App\Models\AssessmentAttempt::firstOrCreate(
            ['assessable_type' => Assignment::class, 'assessable_id' => $assignment->id, 'user_id' => $student->id],
            ['tenant_id' => $student->tenant_id, 'started_at' => now(), 'status' => 'in_progress']
        );
        if (in_array($attempt->status, ['submitted','graded'])) return back()->with('error', 'You have already submitted this assessment.');

        $answers = $request->input('answers', []);
        $textAnswers = $request->input('text_answers', []);
        $total = 0; $score = 0; $hasText = false;
        foreach ($assignment->assessmentQuestions as $q) {
            $total += (float) $q->points;
            if (($q->type ?? 'objective') === 'text') {
                $hasText = true;
                $ans = trim((string)($textAnswers[$q->id] ?? ''));
                \App\Models\AssessmentResponse::updateOrCreate(
                    ['attempt_id' => $attempt->id, 'question_id' => $q->id],
                    ['option_id' => null, 'answer_text' => $ans, 'is_correct' => false, 'points_awarded' => 0]
                );
                continue;
            }
            $selected = $answers[$q->id] ?? null;
            $correctOpt = $q->options->firstWhere('is_correct', true);
            $isCorrect = $selected && $correctOpt && (int)$selected === (int)$correctOpt->id;
            $pts = $isCorrect ? (float)$q->points : 0;
            $score += $pts;
            \App\Models\AssessmentResponse::updateOrCreate(
                ['attempt_id' => $attempt->id, 'question_id' => $q->id],
                ['option_id' => $selected ? (int)$selected : null, 'answer_text' => null, 'is_correct' => $isCorrect, 'points_awarded' => $pts]
            );
        }
        $status = $hasText ? 'submitted' : 'graded';
        $attempt->update(['submitted_at'=>now(),'status'=>$status,'score'=>$score,'total_points'=>$total]);

        $percent = $total > 0 ? round(($score/$total)*100,2) : 0;
        $submission = AssignmentSubmission::firstOrCreate(['assignment_id'=>$assignment->id,'student_id'=>$student->id], ['status'=>'submitted','submitted_at'=>now()]);
        $subData = ['submitted_at'=>$submission->submitted_at ?? now()];
        if (! $hasText) {
            $subData['status'] = 'graded';
            $subData['grade'] = $percent;
        } else {
            $subData['status'] = 'submitted';
        }
        $submission->update($subData);

        return back()->with('success', $hasText ? 'Assessment submitted. Typed answers are pending teacher review.' : 'Assessment submitted and auto-graded.');
    }

    public function submitExamAttempt(Request $request, \App\Models\Exam $exam)
    {
        $student = auth()->user();
        $exam->loadMissing('course.schoolClass', 'course.students', 'assessmentQuestions.options');
        $inClass = $exam->course->schoolClass && $exam->course->schoolClass->students()->where('student_id',$student->id)->exists();
        if (! $this->canAccessCourse($exam->course, $student->id) && ! $inClass) abort(403);
        if (($exam->status ?? 'published') === 'closed') return back()->with('error','This exam is closed.');

        $attempt = \App\Models\AssessmentAttempt::firstOrCreate(
            ['assessable_type' => \App\Models\Exam::class, 'assessable_id' => $exam->id, 'user_id' => $student->id],
            ['tenant_id' => $student->tenant_id, 'started_at' => now(), 'status' => 'in_progress']
        );
        if (in_array($attempt->status, ['submitted','graded'])) return back()->with('error', 'You have already submitted this exam.');

        $answers = $request->input('answers', []);
        $textAnswers = $request->input('text_answers', []);
        $total = 0; $score = 0; $hasText = false;
        foreach ($exam->assessmentQuestions as $q) {
            $total += (float) $q->points;
            if (($q->type ?? 'objective') === 'text') {
                $hasText = true;
                $ans = trim((string)($textAnswers[$q->id] ?? ''));
                \App\Models\AssessmentResponse::updateOrCreate(
                    ['attempt_id' => $attempt->id, 'question_id' => $q->id],
                    ['option_id' => null, 'answer_text' => $ans, 'is_correct' => false, 'points_awarded' => 0]
                );
                continue;
            }
            $selected = $answers[$q->id] ?? null;
            $correctOpt = $q->options->firstWhere('is_correct', true);
            $isCorrect = $selected && $correctOpt && (int)$selected === (int)$correctOpt->id;
            $pts = $isCorrect ? (float)$q->points : 0;
            $score += $pts;
            \App\Models\AssessmentResponse::updateOrCreate(
                ['attempt_id' => $attempt->id, 'question_id' => $q->id],
                ['option_id' => $selected ? (int)$selected : null, 'answer_text' => null, 'is_correct' => $isCorrect, 'points_awarded' => $pts]
            );
        }
        $status = $hasText ? 'submitted' : 'graded';
        $attempt->update(['submitted_at'=>now(),'status'=>$status,'score'=>$score,'total_points'=>$total]);

        $percent = $total > 0 ? round(($score/$total)*100,2) : 0;
        $marks = $total > 0 ? round(($score/$total)*($exam->total_marks ?? 100),2) : 0;
        if (! $hasText) {
            \App\Models\ExamResult::updateOrCreate(
                ['exam_id'=>$exam->id,'student_id'=>$student->id],
                ['tenant_id'=>$student->tenant_id,'marks_obtained'=>$marks,'grade'=>$this->calculateGrade($percent,100),'remarks'=>'Auto-graded from objective questions.']
            );
        }

        return back()->with('success', $hasText ? 'Exam submitted. Typed answers are pending teacher review.' : 'Exam submitted and auto-graded.');
    }

    public function grades()
    {
        $student = auth()->user();
        $submissions = AssignmentSubmission::where('student_id', $student->id)
            ->whereNotNull('grade')
            ->with(['assignment.course'])
            ->latest('updated_at')
            ->get();

        $examResults = \App\Models\ExamResult::where('student_id', $student->id)
            ->whereNotNull('marks_obtained')
            ->with(['exam.course'])
            ->latest('updated_at')
            ->get();

        return view('student.grades.index', compact('submissions', 'examResults', 'student'));
    }

    public function courses()
    {
        $student = auth()->user();
        $courses = Course::whereIn('id', $this->accessibleCourseIds($student->id))->with('schoolClass', 'teacher')->get();

        $classIds = \App\Models\SchoolClass::whereHas('students', fn ($q) => $q->where('student_id', $student->id))->pluck('id');
        $availableCourses = Course::whereIn('class_id', $classIds)
            ->where('is_compulsory', false)
            ->whereDoesntHave('students', fn ($q) => $q->where('student_id', $student->id))
            ->with('schoolClass', 'teacher')
            ->orderBy('name')
            ->get();

        return view('student.courses.index', compact('courses', 'availableCourses'));
    }

    public function showCourse(Course $course)
    {
        $student = auth()->user();
        $course->loadMissing('schoolClass', 'students');

        $inClass = $course->schoolClass && $course->schoolClass->students()->where('student_id', $student->id)->exists();
        $enrolled = $course->students()->where('student_id', $student->id)->exists();
        $canEnroll = ! $course->is_compulsory && $inClass && ! $enrolled;

        if (! $this->canAccessCourse($course, $student->id) && ! $canEnroll) {
            abort(403, 'You do not have access to this course.');
        }

        $hasAccess = $this->canAccessCourse($course, $student->id);
        $canViewDetails = $hasAccess || $inClass;
        $canUnenroll = ! $course->is_compulsory && $inClass && $enrolled;

        $assignments = $canViewDetails
            ? $course->assignments()->with('submissions')->latest('due_date')->get()
            : collect();

        $exams = $canViewDetails
            ? $course->exams()->latest('exam_date')->get()
            : collect();

        return view('student.course-show', compact('course', 'assignments', 'exams', 'enrolled', 'canEnroll', 'canUnenroll', 'inClass'));
    }

    public function enrollCourse(Request $request, Course $course)
    {
        $student = auth()->user();
        $course->loadMissing('schoolClass', 'students');

        $inClass = $course->schoolClass && $course->schoolClass->students()->where('student_id', $student->id)->exists();
        abort_unless($inClass, 403, 'You can only enroll in courses assigned to your class.');

        if ($course->is_compulsory) {
            return redirect()->route('student.courses.show', $course)->with('success', 'This course is compulsory and already available to you.');
        }

        $course->students()->syncWithoutDetaching([$student->id]);

        return redirect()->route('student.courses.show', $course)->with('success', 'Enrolled successfully.');
    }

    public function unenrollCourse(Request $request, Course $course)
    {
        $student = auth()->user();
        $course->loadMissing('schoolClass', 'students');

        if ($course->is_compulsory) {
            return redirect()->route('student.courses.show', $course)->with('error', 'You cannot unenroll from a compulsory subject.');
        }

        $inClass = $course->schoolClass && $course->schoolClass->students()->where('student_id', $student->id)->exists();
        abort_unless($inClass, 403);

        $course->students()->detach($student->id);

        return redirect()->route('student.courses.index')->with('success', 'You have unenrolled from this subject.');
    }

    public function exams()
    {
        $student = auth()->user();
        $exams = \App\Models\Exam::whereIn('course_id', $this->accessibleCourseIds($student->id))->with('course')->get();
        $results = \App\Models\ExamResult::where('student_id', $student->id)
            ->whereIn('exam_id', $exams->pluck('id'))
            ->get()
            ->keyBy('exam_id');

        return view('student.exams', compact('exams', 'results'));
    }

    public function showExam(\App\Models\Exam $exam)
    {
        $student = auth()->user();
        $exam->loadMissing('course.schoolClass', 'course.students');

        $inClass = $exam->course->schoolClass && $exam->course->schoolClass->students()->where('student_id', $student->id)->exists();
        if (! $this->canAccessCourse($exam->course, $student->id) && ! $inClass) {
            abort(403, 'You do not have access to this exam.');
        }

        $result = \App\Models\ExamResult::where('exam_id', $exam->id)->where('student_id', $student->id)->first();
        $questions = $exam->assessmentQuestions()->with('options')->get();
        $attempt = \App\Models\AssessmentAttempt::where('assessable_type', \App\Models\Exam::class)
            ->where('assessable_id', $exam->id)
            ->where('user_id', $student->id)
            ->with('responses')
            ->first();

        return view('student.exam-show', compact('exam', 'result', 'questions', 'attempt'));
    }

    public function submitExam(Request $request, \App\Models\Exam $exam)
    {
        $student = auth()->user();
        $exam->loadMissing('course.schoolClass', 'course.students');

        if (! $this->canAccessCourse($exam->course, $student->id)) {
            abort(403, 'You do not have access to this exam.');
        }
        if (($exam->status ?? 'published') === 'closed') {
            return redirect()->back()->with('error', 'This exam is closed.');
        }

        $request->validate([
            'marks_obtained' => 'nullable|numeric|min:0|max:'.$exam->total_marks,
            'remarks' => 'nullable|string|max:500',
        ]);

        \App\Models\ExamResult::updateOrCreate(
            ['exam_id' => $exam->id, 'student_id' => $student->id],
            [
                'marks_obtained' => $request->marks_obtained,
                'grade' => $this->calculateGrade($request->marks_obtained, $exam->total_marks),
                'remarks' => $request->remarks,
            ]
        );

        return redirect()->back()->with('success', 'Exam submitted successfully!');
    }

    private function calculateGrade($marks, $total)
    {
        if ($marks === null || $total == 0) {
            return null;
        }
        $percentage = ($marks / $total) * 100;
        if ($percentage >= 90) {
            return 'A';
        }
        if ($percentage >= 80) {
            return 'B';
        }
        if ($percentage >= 70) {
            return 'C';
        }
        if ($percentage >= 60) {
            return 'D';
        }

        return 'F';
    }

    public function library()
    {
        $user = auth()->user();
        $resources = \App\Http\Controllers\LibraryController::accessibleQuery($user)
            ->where('is_public', true)
            ->with('uploader')
            ->latest()->get();

        return view('student.library', compact('resources'));
    }

    public function showResource(\App\Models\LibraryResource $resource)
    {
        $this->authorize('view', $resource);
        $resource->load('uploader');

        return view('student.resource-show', compact('resource'));
    }

    public function borrowResource(\App\Models\LibraryResource $resource)
    {
        $student = auth()->user();

        if ($resource->status === 'borrowed') {
            return redirect()->back()->with('error', 'This resource is currently borrowed by another student.');
        }

        $resource->update([
            'borrowed_by' => $student->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14),
            'status' => 'borrowed',
        ]);

        return redirect()->back()->with('success', 'Resource borrowed successfully! Due date: '.$resource->due_date->format('Y-m-d'));
    }

    public function fees()
    {
        $student = auth()->user();
        $invoices = \App\Models\Invoice::where('student_id', $student->id)->with('payments')->latest()->get();

        return view('student.fees', compact('invoices'));
    }

    public function showInvoice(\App\Models\Invoice $invoice)
    {
        $student = auth()->user();

        if ($invoice->student_id !== $student->id) {
            abort(403, 'You do not have access to this invoice.');
        }

        $invoice->load('payments');

        return view('student.invoice-show', compact('invoice'));
    }

    public function payInvoice(Request $request, \App\Models\Invoice $invoice, PesapalService $pesapal)
    {
        $student = auth()->user();

        if ($invoice->student_id !== $student->id) {
            abort(403, 'You do not have access to this invoice.');
        }

        $paid = (float) $invoice->payments()->where('status', 'completed')->sum('amount');
        $balance = max(0, (float) $invoice->amount - $paid);

        if ($balance <= 0) {
            if ($invoice->status !== 'paid') {
                $invoice->update(['status' => 'paid']);
            }
            return redirect()->back()->with('error', 'This invoice is already paid.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:'.$balance,
        ]);

        $currency = strtoupper((string) config('registration.currency', 'UGX'));

        // Demo mode keeps the old instant-payment behaviour so the portal works
        // before Pesapal credentials are connected.
        if ($pesapal->isMock()) {
            Payment::create([
                'tenant_id' => $student->tenant_id,
                'invoice_id' => $invoice->id,
                'amount' => $validated['amount'],
                'currency' => $currency,
                'payment_method' => 'demo',
                'gateway' => 'demo',
                'transaction_id' => 'TXN_'.time().'_'.rand(1000, 9999),
                'reference' => 'DEMO-'.strtoupper(Str::random(10)),
                'status' => 'completed',
                'processed_at' => now(),
            ]);

            $this->syncInvoiceStatus($invoice);

            return redirect()->back()->with('success', 'Test payment recorded (Pesapal is in demo mode).');
        }

        // Do not leave previous checkout attempts open for the same invoice.
        Payment::where('invoice_id', $invoice->id)
            ->where('status', 'pending')
            ->update(['status' => 'failed', 'notes' => 'Superseded by a new Pesapal checkout attempt.']);

        $payment = Payment::create([
            'tenant_id' => $invoice->tenant_id,
            'invoice_id' => $invoice->id,
            'amount' => $validated['amount'],
            'currency' => $currency,
            'payment_method' => 'pesapal',
            'gateway' => 'pesapal',
            'reference' => 'INV-'.strtoupper(Str::random(14)),
            'status' => 'pending',
            'notes' => 'Pesapal checkout started.',
        ]);

        try {
            $order = $pesapal->submitInvoiceOrder($payment, $invoice, $student);

            $payment->update([
                'tracking_id' => $order['order_tracking_id'],
                'redirect_url' => $order['redirect_url'],
            ]);

            return redirect()->away($order['redirect_url']);
        } catch (\Throwable $e) {
            report($e);

            $payment->update([
                'status' => 'failed',
                'notes' => Str::limit($e->getMessage(), 500),
            ]);

            return back()->withErrors([
                'payment' => $e->getMessage() ?: 'We could not start the Pesapal checkout. Please try again.',
            ])->withInput();
        }
    }

    /**
     * Re-check the latest pending Pesapal payment for an invoice.
     */
    public function refreshInvoicePayment(\App\Models\Invoice $invoice, PesapalService $pesapal, PesapalPaymentSync $sync)
    {
        $student = auth()->user();

        if ($invoice->student_id !== $student->id) {
            abort(403, 'You do not have access to this invoice.');
        }

        $payment = Payment::where('invoice_id', $invoice->id)
            ->where('status', 'pending')
            ->whereNotNull('tracking_id')
            ->latest()
            ->first();

        if (! $payment) {
            return redirect()->back()->with('error', 'There is no pending Pesapal payment to check.');
        }

        try {
            $status = $pesapal->getTransactionStatus($payment->tracking_id);
            $sync->recordInvoice($payment, $status, $pesapal);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->with('error', 'Could not check the payment status right now. Please try again.');
        }

        if ($payment->fresh()->status === 'completed') {
            return redirect()->back()->with('success', 'Payment received. Your invoice has been updated.');
        }

        return redirect()->back()->with('error', 'Payment is still pending. Complete it on Pesapal and check again.');
    }

    private function syncInvoiceStatus(\App\Models\Invoice $invoice): void
    {
        $paid = (float) $invoice->payments()->where('status', 'completed')->sum('amount');

        if ($paid >= (float) $invoice->amount) {
            $invoice->update(['status' => 'paid']);
        }
    }

    public function achievements()
    {
        $student = auth()->user();
        $achievements = \App\Models\Achievement::where('student_id', $student->id)->latest('awarded_at')->get();

        return view('student.achievements', compact('achievements'));
    }

    public function reportCard()
    {
        $student = auth()->user();
        $courseIds = $this->accessibleCourseIds($student->id);

        $courses = Course::whereIn('id', $courseIds)->with('teacher')->orderBy('name')->get();

        $submissions = AssignmentSubmission::where('student_id', $student->id)
            ->whereNotNull('grade')
            ->with('assignment.course')
            ->get();

        $examResults = \App\Models\ExamResult::where('student_id', $student->id)
            ->with('exam.course')
            ->get();

        $courseResults = $courses->map(function (Course $course) use ($submissions, $examResults) {
            $courseSubmissions = $submissions->filter(fn ($submission) => $submission->assignment?->course_id === $course->id);
            $courseExams = $examResults->filter(fn ($result) => $result->exam?->course_id === $course->id);

            $assignmentAverage = $courseSubmissions->avg('grade');
            $examAverage = $courseExams->avg('marks_obtained');
            $overall = collect([$assignmentAverage, $examAverage])->filter(fn ($value) => $value !== null)->avg();

            return [
                'course' => $course,
                'assignments' => $courseSubmissions->count(),
                'assignment_average' => $assignmentAverage,
                'exams' => $courseExams->count(),
                'exam_average' => $examAverage,
                'overall' => $overall,
                'grade' => $this->calculateGrade($overall, 100),
            ];
        });

        $overallAverage = $courseResults->pluck('overall')->filter(fn ($value) => $value !== null)->avg();

        return view('student.report-card', compact('student', 'courseResults', 'overallAverage'));
    }
}
