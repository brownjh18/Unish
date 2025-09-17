<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Exam;
use App\Models\LibraryResource;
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

    public function assignments()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();
        $assignments = Assignment::whereHas('course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->with('course')->get();

        return view('teacher.assignments.index', compact('assignments'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();
        $courses = Course::where('teacher_id', $teacher->id)->get();

        return view('teacher.assignments.create', compact('courses'));
    }

    public function edit(Assignment $assignment)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this assignment.');
        }

        $teacher = auth()->user();
        $courses = Course::where('teacher_id', $teacher->id)->get();

        return view('teacher.assignments.edit', compact('assignment', 'courses'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'due_date' => 'required|date|after:today',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        // Check if teacher owns the course
        $course = Course::find($request->course_id);
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have access to this course.');
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments', $fileName, 'public');
        }

        // Get current tenant ID from authenticated user
        $tenantId = auth()->check() ? auth()->user()->tenant_id : null;

        Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'due_date' => $request->due_date,
            'file_path' => $filePath,
            'tenant_id' => $tenantId,
        ]);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment created successfully!');
    }

    public function update(Request $request, Assignment $assignment)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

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

    public function assignmentSubmissions(Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this assignment.');
        }

        $submissions = $assignment->submissions()->with('student')->get();

        return view('teacher.assignments.submissions', compact('assignment', 'submissions'));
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
        \App\Http\Controllers\NotificationController::notifyGradeUpdated($submission, $assignment);

        return redirect()->back()->with('success', 'Submission graded successfully!');
    }

    public function courses()
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where('teacher_id', $teacher->id)->with('schoolClass')->get();
        return view('teacher.courses', compact('courses'));
    }

    public function classes()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();
        $classes = SchoolClass::where('teacher_id', $teacher->id)->with('courses')->get();

        return view('teacher.classes.index', compact('classes'));
    }

    public function showClass(SchoolClass $class)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher owns this class
        if ($class->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this class.');
        }

        $class->load(['courses', 'students']);

        return view('teacher.classes.show', compact('class'));
    }

    public function createAssignment()
    {
        $teacher = auth()->user();
        $courses = \App\Models\Course::where('teacher_id', $teacher->id)->get();
        return view('teacher.assignments.create', compact('courses'));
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

        // Get current tenant ID from authenticated user
        $tenantId = auth()->check() ? auth()->user()->tenant_id : null;

        $assignment = \App\Models\Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'due_date' => $request->due_date,
            'file_path' => $filePath,
            'tenant_id' => $tenantId,
        ]);

        // Create notifications for students
        \App\Http\Controllers\NotificationController::notifyAssignmentCreated($assignment, $course);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment created successfully!');
    }

    public function editAssignment(\App\Models\Assignment $assignment)
    {
        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this assignment.');
        }

        $teacher = auth()->user();
        $courses = \App\Models\Course::where('teacher_id', $teacher->id)->get();

        return view('teacher.assignments.edit', compact('assignment', 'courses'));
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
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();
        $exams = \App\Models\Exam::whereHas('course', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->with('course')->get();

        return view('teacher.exams.index', compact('exams'));
    }

    public function createExam()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();
        $courses = \App\Models\Course::where('teacher_id', $teacher->id)->get();
        return view('teacher.exams.create', compact('courses'));
    }

    public function storeExam(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'exam_date' => 'required|date|after:today',
            'duration' => 'required|integer|min:30|max:480',
            'total_marks' => 'required|integer|min:1|max:1000',
        ]);

        // Check if teacher owns the course
        $course = \App\Models\Course::find($request->course_id);
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have access to this course.');
        }

        // Get current tenant ID from authenticated user
        $tenantId = auth()->check() ? auth()->user()->tenant_id : null;

        $exam = \App\Models\Exam::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'exam_date' => $request->exam_date,
            'duration' => $request->duration,
            'total_marks' => $request->total_marks,
            'tenant_id' => $tenantId,
        ]);

        // Create notifications for students
        \App\Http\Controllers\NotificationController::notifyExamCreated($exam, $course);

        return redirect()->route('teacher.exams.index')->with('success', 'Exam created successfully!');
    }

    public function editExam(\App\Models\Exam $exam)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this exam.');
        }

        $teacher = auth()->user();
        $courses = \App\Models\Course::where('teacher_id', $teacher->id)->get();

        return view('teacher.exams.edit', compact('exam', 'courses'));
    }

    public function updateExam(Request $request, \App\Models\Exam $exam)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this exam.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'exam_date' => 'required|date',
            'duration' => 'required|integer|min:30|max:480',
            'total_marks' => 'required|integer|min:1|max:1000',
        ]);

        // Check if teacher owns the new course (if changed)
        $course = \App\Models\Course::find($request->course_id);
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'You do not have access to this course.');
        }

        $exam->update($request->only(['title', 'description', 'course_id', 'exam_date', 'duration', 'total_marks']));

        return redirect()->route('teacher.exams.index')->with('success', 'Exam updated successfully!');
    }

    public function deleteExam(\App\Models\Exam $exam)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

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
        return view('teacher.exams.results', compact('exam', 'results'));
    }

    public function resources()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();
        $resources = LibraryResource::where('uploaded_by', $teacher->id)->get();
        return view('teacher.resources.index', compact('resources'));
    }

    public function createResource()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        return view('teacher.resources.create');
    }

    public function storeResource(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        $teacher = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png,gif,mp4,avi,mov|max:51200',
            'category' => 'required|string',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('library', $fileName, 'public');

        // Get current tenant ID from authenticated user
        $tenantId = auth()->check() ? auth()->user()->tenant_id : null;

        LibraryResource::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'type' => $file->getMimeType(),
            'category' => $request->category,
            'uploaded_by' => $teacher->id,
            'tenant_id' => $tenantId,
        ]);

        return redirect()->route('teacher.resources.index')->with('success', 'Resource uploaded successfully!');
    }

    public function editResource(LibraryResource $resource)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher owns this resource
        if ($resource->uploaded_by !== auth()->id()) {
            abort(403, 'You do not have access to this resource.');
        }

        return view('teacher.resources.edit', compact('resource'));
    }

    public function updateResource(Request $request, LibraryResource $resource)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher owns this resource
        if ($resource->uploaded_by !== auth()->id()) {
            abort(403, 'You do not have access to this resource.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,gif,mp4,avi,mov|max:51200',
        ]);

        $filePath = $resource->file_path;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('library', $fileName, 'public');
        }

        $resource->update([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'file_path' => $filePath,
        ]);

        return redirect()->route('teacher.resources.index')->with('success', 'Resource updated successfully!');
    }

    public function deleteResource(LibraryResource $resource)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403);
        }

        // Check if teacher owns this resource
        if ($resource->uploaded_by !== auth()->id()) {
            abort(403, 'You do not have access to this resource.');
        }

        $resource->delete();
        return redirect()->route('teacher.resources.index')->with('success', 'Resource deleted successfully!');
    }

    public function settings()
    {
        $teacher = auth()->user();
        return view('teacher.settings.index', compact('teacher'));
    }

    public function updateSettings(Request $request)
    {
        $teacher = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teacher->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $teacher->update($request->only([
            'name', 'email', 'phone_number', 'address', 'gender'
        ]));

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $teacher = auth()->user();

        if (!\Hash::check($request->current_password, $teacher->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $teacher->update([
            'password' => \Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Password updated successfully!');
    }

    public function uploadProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $teacher = auth()->user();

        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($teacher->profile_picture && \Storage::disk('public')->exists('profile-pictures/' . $teacher->profile_picture)) {
                \Storage::disk('public')->delete('profile-pictures/' . $teacher->profile_picture);
            }

            $file = $request->file('profile_picture');
            $fileName = time() . '_' . $teacher->id . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profile-pictures', $fileName, 'public');

            $teacher->update(['profile_picture' => $filePath]);
        }

        return redirect()->back()->with('success', 'Profile picture updated successfully!');
    }

    public function deleteProfilePicture()
    {
        $teacher = auth()->user();

        if ($teacher->profile_picture && \Storage::disk('public')->exists('profile-pictures/' . $teacher->profile_picture)) {
            \Storage::disk('public')->delete('profile-pictures/' . $teacher->profile_picture);
            $teacher->update(['profile_picture' => null]);
        }

        return redirect()->back()->with('success', 'Profile picture removed successfully!');
    }

    public function updatePreferences(Request $request)
    {
        $teacher = auth()->user();

        $request->validate([
            'email_notifications' => 'nullable|boolean',
            'profile_visibility' => 'nullable|boolean',
            'timezone' => 'nullable|string|in:UTC,America/New_York,America/Chicago,America/Denver,America/Los_Angeles,Europe/London,Europe/Paris,Asia/Tokyo,Australia/Sydney,Africa/Kampala',
        ]);

        $preferences = [
            'email_notifications' => $request->has('email_notifications') ? true : false,
            'profile_visibility' => $request->has('profile_visibility') ? true : false,
            'timezone' => $request->input('timezone', 'Africa/Kampala'),
        ];

        $teacher->update($preferences);

        return redirect()->back()->with('success', 'Preferences updated successfully!');
    }
}
