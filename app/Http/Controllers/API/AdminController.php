<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\LibraryResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Get admin dashboard data
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Basic counts for this tenant
        $totalStudents = User::where('role', 'student')
            ->where('tenant_id', $tenantId)
            ->count();
        $totalTeachers = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->count();
        $totalAdmins = User::where('role', 'admin')
            ->where('tenant_id', $tenantId)
            ->count();
        $totalClasses = SchoolClass::where('tenant_id', $tenantId)->count();
        $totalCourses = Course::where('tenant_id', $tenantId)->count();

        // Teachers with course assignments
        $teachersWithCourses = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->whereHas('courses')
            ->count();

        // Students enrolled in courses
        $studentsWithCourses = User::where('role', 'student')
            ->where('tenant_id', $tenantId)
            ->whereHas('classes.courses')
            ->count();

        // Classes with students
        $classesWithStudents = SchoolClass::where('tenant_id', $tenantId)
            ->whereHas('students')
            ->count();

        // Courses with enrollments
        $coursesWithStudents = Course::where('tenant_id', $tenantId)
            ->whereHas('schoolClass.students')
            ->count();

        // Recent activity
        $recentAssignments = Assignment::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->with('course')->latest()->take(5)->get();

        $recentExams = Exam::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->with('course')->latest()->take(5)->get();

        // Pending assignments and exams
        $pendingAssignments = Assignment::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->where('due_date', '>', now())->count();

        $overdueAssignments = Assignment::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->where('due_date', '<', now())->count();

        // Payment statistics
        $totalRevenue = Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->sum('amount');
        $pendingPayments = Invoice::where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->sum('amount');

        // Top performing students
        $topPerformingStudents = \App\Models\AssignmentSubmission::whereHas('assignment.course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->selectRaw('student_id, AVG(grade) as avg_grade')
            ->whereNotNull('grade')
            ->groupBy('student_id')
            ->orderBy('avg_grade', 'desc')
            ->take(5)
            ->with('student')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'totalStudents' => $totalStudents,
                'totalTeachers' => $totalTeachers,
                'totalAdmins' => $totalAdmins,
                'totalClasses' => $totalClasses,
                'totalCourses' => $totalCourses,
                'teachersWithCourses' => $teachersWithCourses,
                'studentsWithCourses' => $studentsWithCourses,
                'classesWithStudents' => $classesWithStudents,
                'coursesWithStudents' => $coursesWithStudents,
                'recentAssignments' => $recentAssignments,
                'recentExams' => $recentExams,
                'pendingAssignments' => $pendingAssignments,
                'overdueAssignments' => $overdueAssignments,
                'totalRevenue' => $totalRevenue,
                'pendingPayments' => $pendingPayments,
                'topPerformingStudents' => $topPerformingStudents,
            ]
        ]);
    }

    /**
     * Get users with filtering and pagination
     */
    public function users(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $query = User::where('tenant_id', $tenantId);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSortFields = ['name', 'email', 'created_at', 'role'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $users = $query->paginate(20);

        // User Analysis Data
        $userAnalysis = [
            'total_users' => User::where('tenant_id', $tenantId)->count(),
            'students' => User::where('tenant_id', $tenantId)->where('role', 'student')->count(),
            'teachers' => User::where('tenant_id', $tenantId)->where('role', 'teacher')->count(),
            'admins' => User::where('tenant_id', $tenantId)->where('role', 'admin')->count(),
            'active_users' => User::where('tenant_id', $tenantId)->where('email_verified_at', '!=', null)->count(),
            'inactive_users' => User::where('tenant_id', $tenantId)->where('email_verified_at', null)->count(),
            'recent_users' => User::where('tenant_id', $tenantId)->where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $users,
            'analysis' => $userAnalysis
        ]);
    }

    /**
     * Create new user
     */
    public function createUser(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,teacher,student',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'gender' => $request->gender,
            'tenant_id' => $tenantId,
            'email_verified_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $newUser,
            'message' => 'User created successfully!'
        ], 201);
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, User $targetUser)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if target user belongs to same tenant
        if ($targetUser->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this user.'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $targetUser->id,
            'role' => 'sometimes|required|in:admin,teacher,student',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $targetUser->update($request->only([
            'name', 'email', 'role', 'phone_number', 'address', 'gender'
        ]));

        return response()->json([
            'success' => true,
            'data' => $targetUser,
            'message' => 'User updated successfully!'
        ]);
    }

    /**
     * Delete user
     */
    public function deleteUser(Request $request, User $targetUser)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if target user belongs to same tenant
        if ($targetUser->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this user.'
            ], 403);
        }

        // Prevent deleting self
        if ($targetUser->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account.'
            ], 400);
        }

        $targetUser->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully!'
        ]);
    }

    /**
     * Get classes
     */
    public function classes(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $classes = SchoolClass::where('tenant_id', $tenantId)
            ->with(['teacher', 'students', 'courses'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $classes
        ]);
    }

    /**
     * Create new class
     */
    public function createClass(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:users,id',
        ]);

        // Verify teacher belongs to same tenant and has teacher role
        $teacher = User::where('id', $request->teacher_id)
            ->where('tenant_id', $tenantId)
            ->where('role', 'teacher')
            ->first();

        if (!$teacher) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid teacher selected.'
            ], 400);
        }

        $class = SchoolClass::create([
            'name' => $request->name,
            'description' => $request->description,
            'teacher_id' => $request->teacher_id,
            'tenant_id' => $tenantId,
        ]);

        return response()->json([
            'success' => true,
            'data' => $class,
            'message' => 'Class created successfully!'
        ], 201);
    }

    /**
     * Update class
     */
    public function updateClass(Request $request, SchoolClass $class)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if class belongs to same tenant
        if ($class->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this class.'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'sometimes|required|exists:users,id',
        ]);

        // Verify teacher belongs to same tenant and has teacher role
        if ($request->has('teacher_id')) {
            $teacher = User::where('id', $request->teacher_id)
                ->where('tenant_id', $tenantId)
                ->where('role', 'teacher')
                ->first();

            if (!$teacher) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid teacher selected.'
                ], 400);
            }
        }

        $class->update($request->only(['name', 'description', 'teacher_id']));

        return response()->json([
            'success' => true,
            'data' => $class,
            'message' => 'Class updated successfully!'
        ]);
    }

    /**
     * Delete class
     */
    public function deleteClass(Request $request, SchoolClass $class)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if class belongs to same tenant
        if ($class->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this class.'
            ], 403);
        }

        $class->delete();

        return response()->json([
            'success' => true,
            'message' => 'Class deleted successfully!'
        ]);
    }

    /**
     * Get courses
     */
    public function courses(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $courses = Course::where('tenant_id', $tenantId)
            ->with(['schoolClass', 'teacher'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    /**
     * Create new course
     */
    public function createCourse(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'required|exists:users,id',
        ]);

        // Verify class belongs to same tenant
        $class = SchoolClass::where('id', $request->class_id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$class) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid class selected.'
            ], 400);
        }

        // Verify teacher belongs to same tenant and has teacher role
        $teacher = User::where('id', $request->teacher_id)
            ->where('tenant_id', $tenantId)
            ->where('role', 'teacher')
            ->first();

        if (!$teacher) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid teacher selected.'
            ], 400);
        }

        $course = Course::create([
            'name' => $request->name,
            'description' => $request->description,
            'class_id' => $request->class_id,
            'teacher_id' => $request->teacher_id,
            'tenant_id' => $tenantId,
        ]);

        return response()->json([
            'success' => true,
            'data' => $course,
            'message' => 'Course created successfully!'
        ], 201);
    }

    /**
     * Update course
     */
    public function updateCourse(Request $request, Course $course)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if course belongs to same tenant
        if ($course->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this course.'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'sometimes|required|exists:school_classes,id',
            'teacher_id' => 'sometimes|required|exists:users,id',
        ]);

        // Verify class belongs to same tenant
        if ($request->has('class_id')) {
            $class = SchoolClass::where('id', $request->class_id)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$class) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid class selected.'
                ], 400);
            }
        }

        // Verify teacher belongs to same tenant and has teacher role
        if ($request->has('teacher_id')) {
            $teacher = User::where('id', $request->teacher_id)
                ->where('tenant_id', $tenantId)
                ->where('role', 'teacher')
                ->first();

            if (!$teacher) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid teacher selected.'
                ], 400);
            }
        }

        $course->update($request->only(['name', 'description', 'class_id', 'teacher_id']));

        return response()->json([
            'success' => true,
            'data' => $course,
            'message' => 'Course updated successfully!'
        ]);
    }

    /**
     * Delete course
     */
    public function deleteCourse(Request $request, Course $course)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if course belongs to same tenant
        if ($course->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this course.'
            ], 403);
        }

        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'Course deleted successfully!'
        ]);
    }

    /**
     * Get analytics data
     */
    public function analytics(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // User Analytics
        $totalStudents = User::where('role', 'student')->where('tenant_id', $tenantId)->count();
        $totalTeachers = User::where('role', 'teacher')->where('tenant_id', $tenantId)->count();
        $totalAdmins = User::where('role', 'admin')->where('tenant_id', $tenantId)->count();

        // Academic Analytics
        $totalClasses = SchoolClass::where('tenant_id', $tenantId)->count();
        $totalCourses = Course::where('tenant_id', $tenantId)->count();
        $totalAssignments = Assignment::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->count();
        $totalExams = Exam::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->count();

        // Assignment Analytics
        $submittedAssignments = \App\Models\AssignmentSubmission::whereHas('assignment.course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->where('status', 'submitted')->count();
        $gradedAssignments = \App\Models\AssignmentSubmission::whereHas('assignment.course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->whereNotNull('grade')->count();
        $averageGrade = \App\Models\AssignmentSubmission::whereHas('assignment.course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->whereNotNull('grade')->avg('grade');

        // Financial Analytics
        $totalRevenue = Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->sum('amount');
        $monthlyRevenue = Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        $pendingPayments = Invoice::where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->sum('amount');

        // Library Analytics
        $totalResources = LibraryResource::where('tenant_id', $tenantId)->count();

        // Performance Analytics
        $topCourses = Course::where('tenant_id', $tenantId)
            ->withCount(['assignments' => function($query) use ($tenantId) {
                $query->whereHas('course', function($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                });
            }])
            ->orderBy('assignments_count', 'desc')
            ->take(5)
            ->get();

        // Monthly trends (last 6 months)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyData[] = [
                'month' => $date->format('M Y'),
                'students' => User::where('role', 'student')
                    ->where('tenant_id', $tenantId)
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count(),
                'revenue' => Payment::where('tenant_id', $tenantId)
                    ->where('status', 'completed')
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->sum('amount'),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'totalStudents' => $totalStudents,
                'totalTeachers' => $totalTeachers,
                'totalAdmins' => $totalAdmins,
                'totalClasses' => $totalClasses,
                'totalCourses' => $totalCourses,
                'totalAssignments' => $totalAssignments,
                'totalExams' => $totalExams,
                'submittedAssignments' => $submittedAssignments,
                'gradedAssignments' => $gradedAssignments,
                'averageGrade' => $averageGrade,
                'totalRevenue' => $totalRevenue,
                'monthlyRevenue' => $monthlyRevenue,
                'pendingPayments' => $pendingPayments,
                'totalResources' => $totalResources,
                'topCourses' => $topCourses,
                'monthlyData' => $monthlyData,
            ]
        ]);
    }

    /**
     * Get admin settings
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
     * Update admin settings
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
}