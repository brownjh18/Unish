<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Exam;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();
        $classes = SchoolClass::where('teacher_id', $teacher->id)->get();
        $courses = Course::where('teacher_id', $teacher->id)->get();
        $assignments = Assignment::whereHas('course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->get();

        $exams = Exam::whereHas('course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->get();

        // Analytics
        $totalStudents = 0;
        foreach ($classes as $class) {
            $totalStudents += $class->students()->count();
        }

        $totalAssignments = $assignments->count();
        $totalExams = $exams->count();

        // Recent submissions
        $recentSubmissions = \App\Models\AssignmentSubmission::whereHas('assignment.course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->with(['assignment', 'student'])->latest()->take(10)->get();

        // Pending grades
        $pendingGrades = \App\Models\AssignmentSubmission::whereHas('assignment.course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->whereNull('grade')->count();

        // Upcoming exams
        $upcomingExams = Exam::whereHas('course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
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

    public function manageAssignments()
    {
        $teacher = auth()->user();
        $assignments = Assignment::whereHas('course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->with('course')->get();

        return view('teacher.assignments', compact('assignments'));
    }

    public function assignmentSubmissions(Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this assignment.');
        }

        $submissions = $assignment->submissions()->with('student')->get();

        return view('teacher.assignment-submissions', compact('assignment', 'submissions'));
    }

    public function gradeSubmission(Request $request, Assignment $assignment, AssignmentSubmission $submission)
    {
        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== auth()->id()) {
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

        // Create notification for student
        // This would be implemented in the notification system

        return redirect()->back()->with('success', 'Submission graded successfully!');
    }

    public function courses()
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where('teacher_id', $teacher->id)->with('schoolClass')->get();
        return view('teacher.courses', compact('courses'));
    }

    public function createAssignment()
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where('teacher_id', $teacher->id)->get();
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
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        // Check if teacher owns the course
        $course = \App\Models\Course::find($request->course_id);
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have access to this course.');
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments', $fileName, 'public');
        }

        \App\Models\Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'due_date' => $request->due_date,
            'file_path' => $filePath,
        ]);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment created successfully!');
    }

    public function editAssignment(\App\Models\Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this assignment.');
        }

        return view('teacher.assignment-edit', compact('assignment'));
    }

    public function updateAssignment(Request $request, \App\Models\Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this assignment.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $filePath = $assignment->file_path;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments', $fileName, 'public');
        }

        $assignment->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'file_path' => $filePath,
        ]);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment updated successfully!');
    }

    public function deleteAssignment(\App\Models\Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this assignment.');
        }

        $assignment->delete();
        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment deleted successfully!');
    }

    public function exams()
    {
        $teacher = auth()->user();
        $exams = \App\Models\Exam::whereHas('course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->with('course')->get();

        return view('teacher.exams', compact('exams'));
    }

    public function createExam()
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where('teacher_id', $teacher->id)->get();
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
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have access to this course.');
        }

        \App\Models\Exam::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'exam_date' => $request->exam_date,
            'duration' => $request->duration,
        ]);

        return redirect()->route('teacher.exams.index')->with('success', 'Exam created successfully!');
    }

    public function editExam(\App\Models\Exam $exam)
    {
        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this exam.');
        }

        return view('teacher.exam-edit', compact('exam'));
    }

    public function updateExam(Request $request, \App\Models\Exam $exam)
    {
        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this exam.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'exam_date' => 'required|date',
            'duration' => 'required|integer|min:30|max:480',
        ]);

        $exam->update($request->only(['title', 'description', 'exam_date', 'duration']));

        return redirect()->route('teacher.exams.index')->with('success', 'Exam updated successfully!');
    }

    public function deleteExam(\App\Models\Exam $exam)
    {
        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this exam.');
        }

        $exam->delete();
        return redirect()->route('teacher.exams.index')->with('success', 'Exam deleted successfully!');
    }

    public function examResults(\App\Models\Exam $exam)
    {
        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this exam.');
        }

        $results = $exam->results()->with('student')->get();
        return view('teacher.exam-results', compact('exam', 'results'));
    }

    public function resources()
    {
        $teacher = auth()->user();
        $resources = \App\Models\LibraryResource::where('uploaded_by', $teacher->id)->get();
        return view('teacher.resources', compact('resources'));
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
            'file' => 'required|file|mimes:pdf,doc,docx,mp4,avi,mov|max:51200',
            'category' => 'required|string',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('library', $fileName, 'public');

        \App\Models\LibraryResource::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'category' => $request->category,
            'uploaded_by' => $teacher->id,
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
