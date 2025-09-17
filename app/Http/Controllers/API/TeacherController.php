<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\LibraryResource;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    /**
     * Get teacher dashboard data
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Get teacher's classes
        $classes = SchoolClass::where('teacher_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->with('students')
            ->get();

        // Get teacher's courses
        $courses = Course::where('teacher_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->get();

        // Get assignments created by teacher
        $assignments = Assignment::whereHas('course', function ($query) use ($user) {
            $query->where('teacher_id', $user->id);
        })
        ->where('tenant_id', $tenantId)
        ->get();

        // Get exams created by teacher
        $exams = Exam::whereHas('course', function ($query) use ($user) {
            $query->where('teacher_id', $user->id);
        })
        ->where('tenant_id', $tenantId)
        ->get();

        // Analytics
        $totalStudents = 0;
        foreach ($classes as $class) {
            $totalStudents += $class->students()->count();
        }

        $totalAssignments = $assignments->count();
        $totalExams = $exams->count();

        // Recent submissions
        $recentSubmissions = AssignmentSubmission::whereHas('assignment.course', function ($query) use ($user) {
            $query->where('teacher_id', $user->id);
        })
        ->with(['assignment.course', 'student'])
        ->where('tenant_id', $tenantId)
        ->latest()
        ->take(10)
        ->get();

        // Pending grades
        $pendingGrades = AssignmentSubmission::whereHas('assignment.course', function ($query) use ($user) {
            $query->where('teacher_id', $user->id);
        })
        ->whereNull('grade')
        ->where('tenant_id', $tenantId)
        ->count();

        // Upcoming exams
        $upcomingExams = Exam::whereHas('course', function ($query) use ($user) {
            $query->where('teacher_id', $user->id);
        })
        ->where('exam_date', '>', now())
        ->where('exam_date', '<=', now()->addDays(7))
        ->where('tenant_id', $tenantId)
        ->orderBy('exam_date')
        ->get();

        // Class performance overview
        $classPerformance = [];
        foreach ($classes as $class) {
            $avgGrade = AssignmentSubmission::whereHas('assignment.course.schoolClass', function ($query) use ($class) {
                $query->where('id', $class->id);
            })
            ->whereNotNull('grade')
            ->where('tenant_id', $tenantId)
            ->avg('grade');

            $classPerformance[] = [
                'class' => $class,
                'average_grade' => $avgGrade,
                'student_count' => $class->students()->count(),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'classes' => $classes,
                'courses' => $courses,
                'assignments' => $assignments,
                'exams' => $exams,
                'totalStudents' => $totalStudents,
                'totalAssignments' => $totalAssignments,
                'totalExams' => $totalExams,
                'recentSubmissions' => $recentSubmissions,
                'pendingGrades' => $pendingGrades,
                'upcomingExams' => $upcomingExams,
                'classPerformance' => $classPerformance,
            ]
        ]);
    }

    /**
     * Get teacher's assignments
     */
    public function assignments(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $assignments = Assignment::whereHas('course', function ($query) use ($user) {
            $query->where('teacher_id', $user->id);
        })
        ->with(['course.schoolClass', 'submissions.student'])
        ->where('tenant_id', $tenantId)
        ->orderBy('due_date', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }

    /**
     * Create new assignment
     */
    public function createAssignment(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'due_date' => 'required|date|after:today',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        // Check if teacher owns the course
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this course.'
            ], 403);
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments', $fileName, 'public');
        }

        $assignment = Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'due_date' => $request->due_date,
            'file_path' => $filePath,
            'tenant_id' => $tenantId,
        ]);

        // Create notifications for students
        $this->notifyAssignmentCreated($assignment, $course);

        return response()->json([
            'success' => true,
            'data' => $assignment,
            'message' => 'Assignment created successfully!'
        ], 201);
    }

    /**
     * Update assignment
     */
    public function updateAssignment(Request $request, Assignment $assignment)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== $user->id || $assignment->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this assignment.'
            ], 403);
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
            $fileName = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments', $fileName, 'public');
        }

        $assignment->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'file_path' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'data' => $assignment,
            'message' => 'Assignment updated successfully!'
        ]);
    }

    /**
     * Delete assignment
     */
    public function deleteAssignment(Request $request, Assignment $assignment)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== $user->id || $assignment->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this assignment.'
            ], 403);
        }

        $assignment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Assignment deleted successfully!'
        ]);
    }

    /**
     * Get assignment submissions
     */
    public function assignmentSubmissions(Request $request, Assignment $assignment)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== $user->id || $assignment->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this assignment.'
            ], 403);
        }

        $submissions = $assignment->submissions()->with('student')->get();

        return response()->json([
            'success' => true,
            'data' => $submissions
        ]);
    }

    /**
     * Grade assignment submission
     */
    public function gradeSubmission(Request $request, Assignment $assignment, AssignmentSubmission $submission)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this assignment
        if ($assignment->course->teacher_id !== $user->id || $assignment->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this assignment.'
            ], 403);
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
        $this->notifyGradeUpdated($submission, $assignment);

        return response()->json([
            'success' => true,
            'data' => $submission,
            'message' => 'Submission graded successfully!'
        ]);
    }

    /**
     * Get teacher's courses
     */
    public function courses(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $courses = Course::where('teacher_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->with('schoolClass')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    /**
     * Get teacher's classes
     */
    public function classes(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $classes = SchoolClass::where('teacher_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->with(['courses', 'students'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $classes
        ]);
    }

    /**
     * Get class details
     */
    public function showClass(Request $request, SchoolClass $class)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this class
        if ($class->teacher_id !== $user->id || $class->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this class.'
            ], 403);
        }

        $class->load(['courses.assignments', 'students']);

        return response()->json([
            'success' => true,
            'data' => $class
        ]);
    }

    /**
     * Get teacher's exams
     */
    public function exams(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $exams = Exam::whereHas('course', function ($query) use ($user) {
            $query->where('teacher_id', $user->id);
        })
        ->with(['course.schoolClass', 'results.student'])
        ->where('tenant_id', $tenantId)
        ->orderBy('exam_date', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $exams
        ]);
    }

    /**
     * Create new exam
     */
    public function createExam(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'exam_date' => 'required|date|after:today',
            'duration' => 'required|integer|min:30|max:480',
            'total_marks' => 'required|integer|min:1|max:1000',
        ]);

        // Check if teacher owns the course
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this course.'
            ], 403);
        }

        $exam = Exam::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'exam_date' => $request->exam_date,
            'duration' => $request->duration,
            'total_marks' => $request->total_marks,
            'tenant_id' => $tenantId,
        ]);

        // Create notifications for students
        $this->notifyExamCreated($exam, $course);

        return response()->json([
            'success' => true,
            'data' => $exam,
            'message' => 'Exam created successfully!'
        ], 201);
    }

    /**
     * Update exam
     */
    public function updateExam(Request $request, Exam $exam)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== $user->id || $exam->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this exam.'
            ], 403);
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
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this course.'
            ], 403);
        }

        $exam->update($request->only([
            'title', 'description', 'course_id', 'exam_date', 'duration', 'total_marks'
        ]));

        return response()->json([
            'success' => true,
            'data' => $exam,
            'message' => 'Exam updated successfully!'
        ]);
    }

    /**
     * Delete exam
     */
    public function deleteExam(Request $request, Exam $exam)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== $user->id || $exam->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this exam.'
            ], 403);
        }

        $exam->delete();

        return response()->json([
            'success' => true,
            'message' => 'Exam deleted successfully!'
        ]);
    }

    /**
     * Get exam results
     */
    public function examResults(Request $request, Exam $exam)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this exam
        if ($exam->course->teacher_id !== $user->id || $exam->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this exam.'
            ], 403);
        }

        $results = $exam->results()->with('student')->get();

        return response()->json([
            'success' => true,
            'data' => $results
        ]);
    }

    /**
     * Get teacher's library resources
     */
    public function resources(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $resources = LibraryResource::where('uploaded_by', $user->id)
            ->where('tenant_id', $tenantId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $resources
        ]);
    }

    /**
     * Create library resource
     */
    public function createResource(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png,gif,mp4,avi,mov|max:51200',
            'category' => 'required|string',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('library', $fileName, 'public');

        $resource = LibraryResource::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'type' => $file->getMimeType(),
            'category' => $request->category,
            'uploaded_by' => $user->id,
            'tenant_id' => $tenantId,
        ]);

        return response()->json([
            'success' => true,
            'data' => $resource,
            'message' => 'Resource uploaded successfully!'
        ], 201);
    }

    /**
     * Update library resource
     */
    public function updateResource(Request $request, LibraryResource $resource)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this resource
        if ($resource->uploaded_by !== $user->id || $resource->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this resource.'
            ], 403);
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
            $fileName = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('library', $fileName, 'public');
        }

        $resource->update([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'file_path' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'data' => $resource,
            'message' => 'Resource updated successfully!'
        ]);
    }

    /**
     * Delete library resource
     */
    public function deleteResource(Request $request, LibraryResource $resource)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if teacher owns this resource
        if ($resource->uploaded_by !== $user->id || $resource->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this resource.'
            ], 403);
        }

        $resource->delete();

        return response()->json([
            'success' => true,
            'message' => 'Resource deleted successfully!'
        ]);
    }

    /**
     * Get teacher settings
     */
    public function settings(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * Update teacher settings
     */
    public function updateSettings(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $user->update($request->only([
            'name', 'email', 'phone_number', 'address', 'gender'
        ]));

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Profile updated successfully!'
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!\Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.'
            ], 400);
        }

        $user->update([
            'password' => \Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully!'
        ]);
    }

    /**
     * Upload profile picture
     */
    public function uploadProfilePicture(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && \Storage::disk('public')->exists($user->profile_picture)) {
                \Storage::disk('public')->delete($user->profile_picture);
            }

            $file = $request->file('profile_picture');
            $fileName = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profile-pictures', $fileName, 'public');

            $user->update(['profile_picture' => $filePath]);

            return response()->json([
                'success' => true,
                'data' => [
                    'profile_picture' => $filePath
                ],
                'message' => 'Profile picture updated successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No file uploaded'
        ], 400);
    }

    /**
     * Delete profile picture
     */
    public function deleteProfilePicture(Request $request)
    {
        $user = $request->user();

        if ($user->profile_picture && \Storage::disk('public')->exists($user->profile_picture)) {
            \Storage::disk('public')->delete($user->profile_picture);
            $user->update(['profile_picture' => null]);

            return response()->json([
                'success' => true,
                'message' => 'Profile picture removed successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No profile picture to remove'
        ], 400);
    }

    /**
     * Update preferences
     */
    public function updatePreferences(Request $request)
    {
        $user = $request->user();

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

        $user->update($preferences);

        return response()->json([
            'success' => true,
            'message' => 'Preferences updated successfully!'
        ]);
    }

    /**
     * Helper method to notify assignment creation
     */
    private function notifyAssignmentCreated(Assignment $assignment, Course $course)
    {
        $students = $course->schoolClass->students;

        foreach ($students as $student) {
            \App\Models\Notification::create([
                'user_id' => $student->id,
                'title' => 'New Assignment',
                'message' => "New assignment '{$assignment->title}' has been posted for {$course->name}. Due date: " . $assignment->due_date->format('M d, Y'),
                'type' => 'assignment',
                'tenant_id' => $assignment->tenant_id,
            ]);
        }
    }

    /**
     * Helper method to notify grade updates
     */
    private function notifyGradeUpdated(AssignmentSubmission $submission, Assignment $assignment)
    {
        \App\Models\Notification::create([
            'user_id' => $submission->student_id,
            'title' => 'Grade Updated',
            'message' => "Your grade for '{$assignment->title}' has been updated: {$submission->grade}%",
            'type' => 'grade',
            'tenant_id' => $assignment->tenant_id,
        ]);
    }

    /**
     * Helper method to notify exam creation
     */
    private function notifyExamCreated(Exam $exam, Course $course)
    {
        $students = $course->schoolClass->students;

        foreach ($students as $student) {
            \App\Models\Notification::create([
                'user_id' => $student->id,
                'title' => 'New Exam',
                'message' => "New exam '{$exam->title}' has been scheduled for {$course->name} on " . $exam->exam_date->format('M d, Y'),
                'type' => 'exam',
                'tenant_id' => $exam->tenant_id,
            ]);
        }
    }
}