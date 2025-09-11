<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\SchoolClass;
use App\Models\Course;
use App\Models\Exam;
use App\Models\LibraryResource;
use App\Models\Invoice;
use App\Models\Achievement;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'student') {
            abort(403);
        }

        $student = auth()->user();

        // Get student's classes with null check
        $classes = $student->classes ?? collect();

        // Get assignments for student's classes with null check
        $assignments = Assignment::whereHas('course.schoolClass.students', function ($query) use ($student) {
            $query->where('student_id', $student->id);
        })->with('course')->get() ?? collect();

        // Get student's submissions with null check
        $submissions = AssignmentSubmission::where('student_id', $student->id)->with('assignment')->get() ?? collect();

        // Performance statistics
        $totalAssignments = AssignmentSubmission::where('student_id', $student->id)->count();
        $gradedAssignments = AssignmentSubmission::where('student_id', $student->id)->whereNotNull('grade')->count();
        $averageGrade = AssignmentSubmission::where('student_id', $student->id)->whereNotNull('grade')->avg('grade');

        // Upcoming assignments
        $upcomingAssignments = Assignment::whereHas('course.schoolClass.students', function ($query) use ($student) {
            $query->where('student_id', $student->id);
        })->where('due_date', '>', now())
        ->where('due_date', '<=', now()->addDays(7))
        ->with('course')
        ->orderBy('due_date')
        ->get();

        // Pending payments
        $pendingInvoices = \App\Models\Invoice::where('student_id', $student->id)
            ->where('status', 'pending')
            ->sum('amount');

        // Recent notifications
        $recentNotifications = \App\Models\Notification::where('user_id', $student->id)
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
        $assignments = Assignment::whereHas('course.schoolClass.students', function ($query) use ($student) {
            $query->where('student_id', $student->id);
        })->with('course')->get();

        return view('student.assignments.index', compact('assignments'));
    }

    public function showAssignment(Assignment $assignment)
    {
        $student = auth()->user();

        // Check if student has access to this assignment
        $hasAccess = $assignment->course->schoolClass->students()->where('student_id', $student->id)->exists();

        if (!$hasAccess) {
            abort(403, 'You do not have access to this assignment.');
        }

        // Get or create submission
        $submission = AssignmentSubmission::firstOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            ['status' => 'draft']
        );

        return view('student.assignment-show', compact('assignment', 'submission'));
    }

    public function submitAssignment(Request $request, Assignment $assignment)
    {
        $student = auth()->user();

        // Check if student has access to this assignment
        $hasAccess = $assignment->course->schoolClass->students()->where('student_id', $student->id)->exists();

        if (!$hasAccess) {
            abort(403, 'You do not have access to this assignment.');
        }

        $request->validate([
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png|max:10240',
        ]);

        // Get or create submission
        $submission = AssignmentSubmission::firstOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id]
        );

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments', $fileName, 'public');
            $submission->file_path = $filePath;
        }

        $submission->submitted_at = now();
        $submission->status = 'submitted';
        $submission->save();

        return redirect()->back()->with('success', 'Assignment submitted successfully!');
    }

    public function grades()
    {
        $student = auth()->user();
        $submissions = AssignmentSubmission::where('student_id', $student->id)
            ->whereNotNull('grade')
            ->with(['assignment.course'])
            ->get();

        return view('student.grades.index', compact('submissions'));
    }

    public function courses()
    {
        $student = auth()->user();
        $courses = Course::whereHas('schoolClass.students', function ($query) use ($student) {
            $query->where('student_id', $student->id);
        })->with('schoolClass', 'teacher')->get();

        return view('student.courses.index', compact('courses'));
    }

    public function showCourse(Course $course)
    {
        $student = auth()->user();

        // Check if student has access to this course
        $hasAccess = $course->schoolClass->students()->where('student_id', $student->id)->exists();

        if (!$hasAccess) {
            abort(403, 'You do not have access to this course.');
        }

        $assignments = $course->assignments()->with('submissions')->get();

        return view('student.course-show', compact('course', 'assignments'));
    }

    public function exams()
    {
        $student = auth()->user();
        $exams = \App\Models\Exam::whereHas('course.schoolClass.students', function ($query) use ($student) {
            $query->where('student_id', $student->id);
        })->with('course')->get();

        return view('student.exams', compact('exams'));
    }

    public function showExam(\App\Models\Exam $exam)
    {
        $student = auth()->user();

        // Check if student has access to this exam
        $hasAccess = $exam->course->schoolClass->students()->where('student_id', $student->id)->exists();

        if (!$hasAccess) {
            abort(403, 'You do not have access to this exam.');
        }

        return view('student.exam-show', compact('exam'));
    }

    public function submitExam(Request $request, \App\Models\Exam $exam)
    {
        $student = auth()->user();

        // Check if student has access to this exam
        $hasAccess = $exam->course->schoolClass->students()->where('student_id', $student->id)->exists();

        if (!$hasAccess) {
            abort(403, 'You do not have access to this exam.');
        }

        $request->validate([
            'marks_obtained' => 'nullable|numeric|min:0|max:' . $exam->total_marks,
            'remarks' => 'nullable|string|max:500',
        ]);

        // Create or update exam result
        $examResult = \App\Models\ExamResult::updateOrCreate(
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
        if ($marks === null || $total == 0) return null;
        $percentage = ($marks / $total) * 100;
        if ($percentage >= 90) return 'A';
        if ($percentage >= 80) return 'B';
        if ($percentage >= 70) return 'C';
        if ($percentage >= 60) return 'D';
        return 'F';
    }

    public function library()
    {
        $resources = \App\Models\LibraryResource::all();
        return view('student.library', compact('resources'));
    }

    public function showResource(\App\Models\LibraryResource $resource)
    {
        return view('student.resource-show', compact('resource'));
    }

    public function borrowResource(\App\Models\LibraryResource $resource)
    {
        $student = auth()->user();

        // Check if resource is available
        if ($resource->status === 'borrowed') {
            return redirect()->back()->with('error', 'This resource is currently borrowed by another student.');
        }

        // Borrow the resource
        $resource->update([
            'borrowed_by' => $student->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14), // 2 weeks due date
            'status' => 'borrowed',
        ]);

        return redirect()->back()->with('success', 'Resource borrowed successfully! Due date: ' . $resource->due_date->format('Y-m-d'));
    }

    public function fees()
    {
        $student = auth()->user();
        $invoices = \App\Models\Invoice::where('student_id', $student->id)->get();
        return view('student.fees', compact('invoices'));
    }

    public function showInvoice(\App\Models\Invoice $invoice)
    {
        $student = auth()->user();

        if ($invoice->student_id !== $student->id) {
            abort(403, 'You do not have access to this invoice.');
        }

        return view('student.invoice-show', compact('invoice'));
    }

    public function payInvoice(Request $request, \App\Models\Invoice $invoice)
    {
        $student = auth()->user();

        if ($invoice->student_id !== $student->id) {
            abort(403, 'You do not have access to this invoice.');
        }

        if ($invoice->status === 'paid') {
            return redirect()->back()->with('error', 'This invoice is already paid.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $invoice->amount,
            'payment_method' => 'required|string|in:card,bank_transfer,cash',
        ]);

        // Create payment record
        $payment = \App\Models\Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => 'TXN_' . time() . '_' . rand(1000, 9999), // Generate simple transaction ID
            'status' => 'completed',
        ]);

        // Check if invoice is fully paid
        $totalPaid = $invoice->payments()->sum('amount');
        if ($totalPaid >= $invoice->amount) {
            $invoice->update(['status' => 'paid']);
        }

        return redirect()->back()->with('success', 'Payment processed successfully!');
    }

    public function achievements()
    {
        $student = auth()->user();
        $achievements = \App\Models\Achievement::where('student_id', $student->id)->get();
        return view('student.achievements', compact('achievements'));
    }
}
