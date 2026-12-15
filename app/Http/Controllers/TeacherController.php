<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Exam;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->check() && auth()->user()->role === 'teacher', 403);

            return $next($request);
        });
    }

    private function taughtCourseIds(int $teacherId)
    {
        return Course::where(function($q) use ($teacherId){ $q->where('teacher_id',$teacherId)->orWhere('co_teacher_id',$teacherId); })->pluck('id');
    }

    private function taughtClassIds(int $teacherId)
    {
        $homeroom = SchoolClass::where('teacher_id', $teacherId)->pluck('id');
        $courseClasses = Course::where(function($q) use ($teacherId){ $q->where('teacher_id',$teacherId)->orWhere('co_teacher_id',$teacherId); })->whereNotNull('class_id')->pluck('class_id');

        return $homeroom->merge($courseClasses)->unique()->values();
    }

    private function syncAssessmentQuestions($assessable, array $questions, ?string $tenantId): void
    {
        if ($assessable->assessmentAttempts()->exists()) {
            return; // Preserve student attempts/responses; do not mutate questions after attempts exist.
        }
        $assessable->assessmentQuestions()->each(function ($q) { $q->options()->delete(); $q->delete(); });
        $order = 0;
        foreach ($questions as $q) {
            $text = trim((string)($q['text'] ?? ''));
            if ($text === '') continue;
            $type = ($q['type'] ?? 'objective') === 'text' ? 'text' : 'objective';
            $question = $assessable->assessmentQuestions()->create([
                'tenant_id' => $tenantId,
                'question' => $text,
                'type' => $type,
                'points' => max(0.01, (float)($q['points'] ?? 1)),
                'sort_order' => $order++,
            ]);
            if ($type === 'text') {
                continue;
            }
            $options = $q['options'] ?? [];
            $correct = (string)($q['correct'] ?? '');
            $labels = ['A','B','C','D','E','F'];
            $i = 0;
            foreach ($options as $key => $opt) {
                $optText = trim((string)($opt['text'] ?? $opt ?? ''));
                if ($optText === '') continue;
                $label = $labels[$i] ?? chr(65+$i);
                $question->options()->create([
                    'label' => $label,
                    'option_text' => $optText,
                    'is_correct' => (string)$key === $correct || strtoupper((string)$key) === strtoupper($correct),
                ]);
                $i++;
            }
        }
    }

    private function taughtStudentsQuery(int $teacherId)
    {
        $courseIds = $this->taughtCourseIds($teacherId);
        $homeroomClassIds = SchoolClass::where('teacher_id', $teacherId)->pluck('id');

        $enrolledIds = \Illuminate\Support\Facades\DB::table('course_student')
            ->whereIn('course_id', $courseIds)
            ->pluck('student_id');

        $compulsoryClassIds = Course::where(function($q) use ($teacherId){ $q->where('teacher_id',$teacherId)->orWhere('co_teacher_id',$teacherId); })
            ->where('is_compulsory', true)
            ->whereNotNull('class_id')
            ->pluck('class_id');

        $optionalNoEnrollClassIds = Course::where(function($q) use ($teacherId){ $q->where('teacher_id',$teacherId)->orWhere('co_teacher_id',$teacherId); })
            ->where('is_compulsory', false)
            ->whereDoesntHave('students')
            ->whereNotNull('class_id')
            ->pluck('class_id');

        $classStudentIds = \Illuminate\Support\Facades\DB::table('class_student')
            ->whereIn('class_id', $compulsoryClassIds->merge($optionalNoEnrollClassIds)->merge($homeroomClassIds)->unique())
            ->pluck('student_id');

        $allIds = $enrolledIds->merge($classStudentIds)->unique()->values();

        return \App\Models\User::whereIn('id', $allIds)->where('role', 'student');
    }

    private function canAccessClass(SchoolClass $class, int $teacherId): bool
    {
        if ((int) $class->teacher_id === $teacherId) {
            return true;
        }

        return Course::where(function($q) use ($teacherId){ $q->where('teacher_id',$teacherId)->orWhere('co_teacher_id',$teacherId); })->where('class_id', $class->id)->exists();
    }

    public function dashboard()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();
        $classes = SchoolClass::whereIn('id', $this->taughtClassIds($teacher->id))->get();
        $courses = Course::where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); })->get();
        $assignments = Assignment::whereHas('course', function ($query) use ($teacher) {
            $query->where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); });
        })->get();

        $exams = Exam::whereHas('course', function ($query) use ($teacher) {
            $query->where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); });
        })->get();

        // Analytics
        $totalStudents = $this->taughtStudentsQuery($teacher->id)->count();

        $totalAssignments = $assignments->count();
        $totalExams = $exams->count();

        // Recent submissions
        $recentSubmissions = \App\Models\AssignmentSubmission::whereHas('assignment.course', function ($query) use ($teacher) {
            $query->where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); });
        })->with(['assignment', 'student'])->latest()->take(10)->get();

        // Pending grades
        $pendingGrades = \App\Models\AssignmentSubmission::whereHas('assignment.course', function ($query) use ($teacher) {
            $query->where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); });
        })->whereNull('grade')->count();

        // Upcoming exams
        $upcomingExams = Exam::whereHas('course', function ($query) use ($teacher) {
            $query->where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); });
        })->where('exam_date', '>', now())
            ->where('exam_date', '<=', now()->addDays(7))
            ->orderBy('exam_date')
            ->get();

        // Average class performance
        $classPerformance = [];
        foreach ($classes as $class) {
            $avgGrade = \App\Models\AssignmentSubmission::whereHas('assignment.course.schoolClass', function ($query) use ($class) {
                $query->where('id', $class->id);
            })->whereNotNull('grade')->avg('grade');

            $classPerformance[] = [
                'class' => $class,
                'average_grade' => $avgGrade,
                'student_count' => $class->students()->count(),
            ];
        }

        return view('teacher.dashboard', compact(
            'classes',
            'courses',
            'assignments',
            'exams',
            'totalStudents',
            'totalAssignments',
            'totalExams',
            'recentSubmissions',
            'pendingGrades',
            'upcomingExams',
            'classPerformance'
        ));
    }

    public function assignments()
    {
        return $this->manageAssignments();
    }

    public function manageAssignments()
    {
        $teacher = auth()->user();
        $assignments = Assignment::whereHas('course', function ($query) use ($teacher) {
            $query->where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); });
        })
            ->with('course')
            ->withCount([
                'submissions',
                'submissions as graded_submissions_count' => fn ($q) => $q->whereNotNull('grade'),
            ])
            ->get();

        return view('teacher.assignments', compact('assignments'));
    }

    public function assignmentSubmissions(Assignment $assignment)
    {
        if (! $assignment->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this assignment.');
        }

        $assignment->load('course.schoolClass', 'assessmentQuestions.options');
        $submissions = $assignment->submissions()->with('student')->get()->keyBy('student_id');
        $attempts = \App\Models\AssessmentAttempt::where('assessable_type', \App\Models\Assignment::class)
            ->where('assessable_id', $assignment->id)->with('responses.question','responses.option')->get()->keyBy('user_id');

        $course = $assignment->course;
        if ($course->is_compulsory && $course->schoolClass) {
            $students = $course->schoolClass->students()->orderBy('name')->get();
        } elseif ($course->students()->exists()) {
            $students = $course->students()->orderBy('name')->get();
        } elseif ($course->schoolClass) {
            $students = $course->schoolClass->students()->orderBy('name')->get();
        } else {
            $students = collect();
        }

        return view('teacher.assignment-submissions', compact('assignment', 'submissions', 'students', 'attempts'));
    }

    public function storeAssignmentGrade(Request $request, Assignment $assignment)
    {
        if (! $assignment->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this assignment.');
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
            'grade' => 'nullable|numeric|min:0|max:100',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $student = \App\Models\User::where('id', $validated['student_id'])
            ->where('tenant_id', auth()->user()->tenant_id)
            ->where('role', 'student')
            ->firstOrFail();

        $submission = \App\Models\AssignmentSubmission::firstOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            ['status' => 'submitted', 'submitted_at' => now()]
        );

        $submission->update([
            'grade' => $validated['grade'],
            'feedback' => $validated['feedback'] ?? null,
            'status' => $validated['grade'] !== null ? 'graded' : $submission->status,
        ]);

        return redirect()->back()->with('success', 'Grade saved for '.$student->name.'.');
    }

    public function gradeSubmission(Request $request, Assignment $assignment, AssignmentSubmission $submission)
    {
        // Check if teacher owns this assignment
        if (! $assignment->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this assignment.');
        }

        $request->validate([
            'grade' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'grade' => $request->grade,
            'feedback' => $request->feedback,
            'status' => 'graded',
        ]);

        $student = $submission->student;
        if ($student) {
            \App\Support\Notify::email($student, 'email_grades', 'Assignment Graded', "Your assignment '{$assignment->title}' was graded. Grade: {$request->grade}. {$request->feedback}");
        }

        return redirect()->back()->with('success', 'Submission graded successfully!');
    }

    public function courses()
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); })
            ->with('schoolClass')
            ->withCount('assignments')
            ->get();

        return view('teacher.courses', compact('courses'));
    }

    public function showCourse(Course $course)
    {
        $teacher = auth()->user();
        abort_unless($course->hasTeacher($teacher->id), 403);

        $course->load(['schoolClass', 'students', 'assignments']);

        $enrolledIds = $course->students->pluck('id');
        $availableStudents = \App\Models\User::where('tenant_id', $teacher->tenant_id)
            ->where('role', 'student')
            ->when($course->class_id, fn ($q) => $q->whereHas('classes', fn ($c) => $c->where('school_classes.id', $course->class_id)))
            ->whereNotIn('id', $enrolledIds)
            ->orderBy('name')
            ->get();

        $allSchoolStudents = \App\Models\User::where('tenant_id', $teacher->tenant_id)
            ->where('role', 'student')
            ->whereNotIn('id', $enrolledIds)
            ->orderBy('name')
            ->get();

        return view('teacher.courses.show', compact('course', 'availableStudents', 'allSchoolStudents'));
    }

    public function enrollStudent(Request $request, Course $course)
    {
        $teacher = auth()->user();
        abort_unless($course->hasTeacher($teacher->id), 403);

        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        $student = \App\Models\User::where('id', $validated['student_id'])
            ->where('tenant_id', $teacher->tenant_id)
            ->where('role', 'student')
            ->firstOrFail();

        $course->students()->syncWithoutDetaching([$student->id]);

        return redirect()->route('teacher.courses.show', $course)->with('success', $student->name.' enrolled successfully.');
    }

    public function unenrollStudent(Course $course, \App\Models\User $student)
    {
        $teacher = auth()->user();
        abort_unless($course->hasTeacher($teacher->id), 403);
        abort_unless($student->tenant_id === $teacher->tenant_id, 403);

        $course->students()->detach($student->id);

        return redirect()->route('teacher.courses.show', $course)->with('success', $student->name.' removed from course.');
    }

    public function classes()
    {
        $teacher = auth()->user();
        $classIds = $this->taughtClassIds($teacher->id);
        $classes = SchoolClass::whereIn('id', $classIds)
            ->with(['courses' => fn ($q) => $q->where(function($qq) use ($teacher){ $qq->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); }), 'streams'])
            ->withCount('students')
            ->get();

        return view('teacher.classes.index', compact('classes'));
    }

    public function showClass(SchoolClass $class)
    {
        $teacher = auth()->user();
        abort_unless($this->canAccessClass($class, $teacher->id), 403);

        $class->load(['students', 'courses' => fn ($q) => $q->where('teacher_id', $teacher->id)->orWhere('class_id', $class->id), 'streams', 'teacher']);

        return view('teacher.classes.show', compact('class'));
    }

    public function students()
    {
        $teacher = auth()->user();

        $students = $this->taughtStudentsQuery($teacher->id)
            ->with(['classes'])
            ->withCount('assignmentSubmissions')
            ->orderBy('name')
            ->get();

        $taughtCourses = Course::where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); })->with('schoolClass')->get();
        $students->each(function ($student) use ($taughtCourses) {
            $student->taught_subjects = $taughtCourses->filter(function ($course) use ($student) {
                $inClass = $student->classes->contains('id', $course->class_id);
                $enrolled = $course->students()->where('student_id', $student->id)->exists();
                if ($course->is_compulsory) {
                    return $inClass || $enrolled;
                }

                return $enrolled;
            })->pluck('name')->unique()->values();
        });

        $classes = SchoolClass::whereIn('id', $this->taughtClassIds($teacher->id))->withCount('students')->get();

        return view('teacher.students.index', compact('students', 'classes'));
    }

    public function gradebook(Request $request)
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); })->with('schoolClass')->get();
        $course = $courses->firstWhere('id', (int) $request->get('course_id')) ?? $courses->first();

        $assignments = $course ? $course->assignments()->orderBy('due_date')->get() : collect();
        $students = collect();
        if ($course) {
            if ($course->is_compulsory && $course->schoolClass) {
                $students = $course->schoolClass->students()->orderBy('name')->get();
            } elseif ($course->students()->exists()) {
                $students = $course->students()->orderBy('name')->get();
            } elseif ($course->schoolClass) {
                $students = $course->schoolClass->students()->orderBy('name')->get();
            }
        }

        $submissions = \App\Models\AssignmentSubmission::whereIn('assignment_id', $assignments->pluck('id'))
            ->get()
            ->keyBy(fn ($submission) => $submission->student_id.'-'.$submission->assignment_id);

        $exams = $course ? $course->exams()->orderBy('exam_date')->get() : collect();
        $examResults = \App\Models\ExamResult::whereIn('exam_id', $exams->pluck('id'))
            ->get()
            ->keyBy(fn ($r) => $r->student_id.'-'.$r->exam_id);

        return view('teacher.gradebook', compact('courses', 'course', 'assignments', 'students', 'submissions', 'exams', 'examResults'));
    }

    public function createAssignment()
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); })->get();

        return view('teacher.assignment-create', compact('courses'));
    }

    public function storeAssignment(Request $request)
    {
        $teacher = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'due_date' => 'required|date|after:today',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,zip|max:10240',
            'files' => 'nullable|array|max:10',
            'files.*' => 'file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,zip|max:10240',
        ]);

        // Check if teacher owns the course
        $course = \App\Models\Course::find($request->course_id);
        if (! $course->hasTeacher($teacher->id)) {
            abort(403, 'You do not have access to this course.');
        }

        $records = [];
        $incoming = $request->hasFile('files') ? $request->file('files') : ($request->hasFile('file') ? [$request->file('file')] : []);
        foreach ($incoming as $file) {
            $original = $file->getClientOriginalName();
            $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $original);
            $path = $file->storeAs('assignments/instructions/'.$request->course_id, time().'_'.$safe, 'public');
            $records[] = ['path' => $path, 'original_name' => $original];
        }

        $assignment = \App\Models\Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'due_date' => $request->due_date,
            'file_path' => $records[0]['path'] ?? null,
            'files' => $records,
        ]);

        $this->syncAssessmentQuestions($assignment, $request->input('questions', []), $teacher->tenant_id);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment created successfully!');
    }

    public function editAssignment(\App\Models\Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if (! $assignment->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this assignment.');
        }

        $assignment->load('assessmentQuestions.options');

        return view('teacher.assignment-edit', compact('assignment'));
    }

    public function updateAssignment(Request $request, \App\Models\Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if (! $assignment->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this assignment.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,zip|max:10240',
            'files' => 'nullable|array|max:10',
            'files.*' => 'file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,zip|max:10240',
            'remove_file' => 'nullable|boolean',
            'remove_files' => 'nullable|array',
            'remove_files.*' => 'string',
        ]);

        $records = $assignment->fileRecords();
        $removePaths = $request->input('remove_files', []);
        if ($request->boolean('remove_file')) {
            $removePaths = array_merge($removePaths, array_column($records, 'path'));
        }
        if (!empty($removePaths)) {
            $records = array_values(array_filter($records, function ($r) use ($removePaths) {
                $remove = in_array($r['path'], $removePaths, true);
                if ($remove && !empty($r['path'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($r['path']);
                }
                return ! $remove;
            }));
        }

        $incoming = $request->hasFile('files') ? $request->file('files') : ($request->hasFile('file') ? [$request->file('file')] : []);
        foreach ($incoming as $file) {
            $original = $file->getClientOriginalName();
            $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $original);
            $path = $file->storeAs('assignments/instructions/'.$assignment->course_id, time().'_'.$safe, 'public');
            $records[] = ['path' => $path, 'original_name' => $original];
        }

        $assignment->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'file_path' => $records[0]['path'] ?? null,
            'files' => array_values($records),
        ]);

        $this->syncAssessmentQuestions($assignment, $request->input('questions', []), auth()->user()->tenant_id);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment updated successfully!');
    }

    public function deleteAssignment(\App\Models\Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if (! $assignment->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this assignment.');
        }

        $assignment->delete();

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment deleted successfully!');
    }

    public function toggleAssignmentSubmissions(\App\Models\Assignment $assignment)
    {
        if (! $assignment->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this assignment.');
        }

        $assignment->update(['submissions_closed' => ! $assignment->submissions_closed]);

        $status = $assignment->submissions_closed ? 'closed' : 'reopened';

        return redirect()->back()->with('success', "Assignment submissions {$status}.");
    }

    public function exams()
    {
        $teacher = auth()->user();
        $exams = \App\Models\Exam::whereHas('course', function ($query) use ($teacher) {
            $query->where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); });
        })->with('course')->withCount('results')->get();

        return view('teacher.exams', compact('exams'));
    }

    public function createExam()
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where(function($q) use ($teacher){ $q->where('teacher_id',$teacher->id)->orWhere('co_teacher_id',$teacher->id); })->get();

        return view('teacher.exam-create', compact('courses'));
    }

    public function storeExam(Request $request)
    {
        $teacher = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'exam_date' => 'required|date|after:today',
            'duration' => 'required|integer|min:30|max:480',
        ]);

        // Check if teacher owns the course
        $course = \App\Models\Course::find($request->course_id);
        if (! $course->hasTeacher($teacher->id)) {
            abort(403, 'You do not have access to this course.');
        }

        $exam = \App\Models\Exam::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'exam_date' => $request->exam_date,
            'duration' => $request->duration,
        ]);

        $this->syncAssessmentQuestions($exam, $request->input('questions', []), $teacher->tenant_id);

        return redirect()->route('teacher.exams.index')->with('success', 'Exam created successfully!');
    }

    public function editExam(\App\Models\Exam $exam)
    {
        // Check if teacher owns this exam
        if (! $exam->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this exam.');
        }

        $exam->load('assessmentQuestions.options');

        return view('teacher.exam-edit', compact('exam'));
    }

    public function updateExam(Request $request, \App\Models\Exam $exam)
    {
        // Check if teacher owns this exam
        if (! $exam->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this exam.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'exam_date' => 'required|date',
            'duration' => 'required|integer|min:30|max:480',
        ]);

        $exam->update($request->only(['title', 'description', 'exam_date', 'duration']));
        $this->syncAssessmentQuestions($exam, $request->input('questions', []), auth()->user()->tenant_id);

        return redirect()->route('teacher.exams.index')->with('success', 'Exam updated successfully!');
    }

    public function deleteExam(\App\Models\Exam $exam)
    {
        // Check if teacher owns this exam
        if (! $exam->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this exam.');
        }

        $exam->delete();

        return redirect()->route('teacher.exams.index')->with('success', 'Exam deleted successfully!');
    }

    public function toggleExamStatus(\App\Models\Exam $exam)
    {
        if (! $exam->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this exam.');
        }

        $exam->update(['status' => ($exam->status === 'closed') ? 'published' : 'closed']);

        $status = $exam->status === 'closed' ? 'closed' : 'reopened';

        return redirect()->back()->with('success', "Exam {$status}.");
    }

    public function examResults(\App\Models\Exam $exam)
    {
        if (! $exam->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this exam.');
        }

        $exam->load('course.schoolClass', 'assessmentQuestions.options');
        $results = $exam->results()->with('student')->get()->keyBy('student_id');
        $attempts = \App\Models\AssessmentAttempt::where('assessable_type', \App\Models\Exam::class)
            ->where('assessable_id', $exam->id)->with('responses.question','responses.option')->get()->keyBy('user_id');

        $course = $exam->course;
        if ($course->is_compulsory && $course->schoolClass) {
            $students = $course->schoolClass->students()->orderBy('name')->get();
        } elseif ($course->students()->exists()) {
            $students = $course->students()->orderBy('name')->get();
        } elseif ($course->schoolClass) {
            $students = $course->schoolClass->students()->orderBy('name')->get();
        } else {
            $students = collect();
        }

        return view('teacher.exam-results', compact('exam', 'results', 'students', 'attempts'));
    }

    public function storeExamResult(Request $request, \App\Models\Exam $exam)
    {
        if (! $exam->course->hasTeacher(auth()->id())) {
            abort(403, 'You do not have access to this exam.');
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
            'marks_obtained' => 'nullable|numeric|min:0|max:'.($exam->total_marks ?? 100),
            'grade' => 'nullable|string|max:10',
            'remarks' => 'nullable|string|max:500',
        ]);

        $student = \App\Models\User::where('id', $validated['student_id'])
            ->where('tenant_id', auth()->user()->tenant_id)
            ->where('role', 'student')
            ->firstOrFail();

        $marks = $validated['marks_obtained'] ?? null;
        $grade = $validated['grade'] ?? $this->calculateExamGrade($marks, $exam->total_marks ?? 100);

        \App\Models\ExamResult::updateOrCreate(
            ['exam_id' => $exam->id, 'student_id' => $student->id],
            [
                'tenant_id' => auth()->user()->tenant_id,
                'marks_obtained' => $marks,
                'grade' => $grade,
                'remarks' => $validated['remarks'] ?? null,
            ]
        );

        return redirect()->back()->with('success', 'Exam result saved for '.$student->name.'.');
    }

    private function calculateExamGrade($marks, $total)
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

    public function resources()
    {
        $teacher = auth()->user();
        $resources = \App\Http\Controllers\LibraryController::accessibleQuery($teacher)
            ->with('uploader')
            ->latest()->get();

        return view('teacher.resources', compact('resources'));
    }

    public function showResource(\App\Models\LibraryResource $resource)
    {
        $this->authorize('view', $resource);
        $resource->load('uploader');
        return view('teacher.resource-show', compact('resource'));
    }

    public function createResource()
    {
        return view('teacher.resource-create');
    }

    public function storeResource(Request $request)
    {
        $teacher = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,mp4,webm,mov,avi,mkv,mp3,wav,jpg,jpeg,png,gif,webp|max:51200',
            'category' => 'required|string',
        ]);

        $file = $request->file('file');
        $fileName = time().'_'.$file->getClientOriginalName();
        $filePath = $file->storeAs('library', $fileName, 'public');

        \App\Models\LibraryResource::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'category' => $request->category,
            'uploaded_by' => $teacher->id,
            'tenant_id' => $teacher->tenant_id,
            'is_global' => false,
            'is_public' => true,
        ]);

        return redirect()->route('teacher.resources.index')->with('success', 'Resource uploaded successfully!');
    }

    public function editResource(\App\Models\LibraryResource $resource)
    {
        // Check if teacher owns this resource
        if ($resource->uploaded_by !== auth()->id()) {
            abort(403, 'You do not have access to this resource.');
        }

        return view('teacher.resource-edit', compact('resource'));
    }

    public function updateResource(Request $request, \App\Models\LibraryResource $resource)
    {
        // Check if teacher owns this resource
        if ($resource->uploaded_by !== auth()->id()) {
            abort(403, 'You do not have access to this resource.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
        ]);

        $resource->update($request->only(['title', 'description', 'category']));

        return redirect()->route('teacher.resources.index')->with('success', 'Resource updated successfully!');
    }

    public function deleteResource(\App\Models\LibraryResource $resource)
    {
        // Check if teacher owns this resource
        if ($resource->uploaded_by !== auth()->id()) {
            abort(403, 'You do not have access to this resource.');
        }

        $resource->delete();

        return redirect()->route('teacher.resources.index')->with('success', 'Resource deleted successfully!');
    }
}
