<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Course;
use App\Models\User;
use App\Models\Department;
use App\Models\Program;
use App\Models\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $tenantId = auth()->user()->tenant_id;

        // Basic counts for this tenant
        $totalStudents = User::where('role', 'student')
            ->where('tenant_id', $tenantId)
            ->count();
        $totalTeachers = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->count();
        $totalClasses = SchoolClass::where('tenant_id', $tenantId)->count();
        $totalCourses = Course::where('tenant_id', $tenantId)->count();

        // Teachers with course assignments
        $teachersWithCourses = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->whereHas('courses')
            ->count();

        // Students enrolled in courses (students who are in classes that have courses)
        $studentsWithCourses = User::where('role', 'student')
            ->where('tenant_id', $tenantId)
            ->whereHas('classes.courses')
            ->count();

        // Classes with students
        $classesWithStudents = SchoolClass::where('tenant_id', $tenantId)
            ->whereHas('students')
            ->count();

        // Courses with enrollments (courses that belong to classes with students)
        $coursesWithStudents = Course::where('tenant_id', $tenantId)
            ->whereHas('class.students')
            ->count();

        // Recent activity (tenant-specific)
        $recentAssignments = \App\Models\Assignment::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->with('course')->latest()->take(5)->get();

        $recentExams = \App\Models\Exam::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->with('course')->latest()->take(5)->get();

        // Pending assignments and exams (tenant-specific)
        $pendingAssignments = \App\Models\Assignment::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->where('due_date', '>', now())->count();

        $overdueAssignments = \App\Models\Assignment::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->where('due_date', '<', now())->count();

        // Payment statistics (tenant-specific)
        $totalRevenue = \App\Models\Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->sum('amount');
        $pendingPayments = \App\Models\Invoice::where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->sum('amount');

        // Student performance overview (tenant-specific)
        $topPerformingStudents = \App\Models\AssignmentSubmission::whereHas('assignment.course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->selectRaw('student_id, AVG(grade) as avg_grade')
            ->whereNotNull('grade')
            ->groupBy('student_id')
            ->orderBy('avg_grade', 'desc')
            ->take(5)
            ->with('student')
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalCourses',
            'teachersWithCourses',
            'studentsWithCourses',
            'classesWithStudents',
            'coursesWithStudents',
            'recentAssignments',
            'recentExams',
            'pendingAssignments',
            'overdueAssignments',
            'totalRevenue',
            'pendingPayments',
            'topPerformingStudents'
        ));
    }

    // User Management
    public function users(Request $request)
    {
        $tenantId = auth()->user()->tenant_id;
        $query = User::where('tenant_id', $tenantId);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSortFields = ['name', 'email', 'created_at'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $users = $query->get();

        // User Analysis Data
        $userAnalysis = [
            'total_users' => $users->count(),
            'students' => $users->where('role', 'student')->count(),
            'teachers' => $users->where('role', 'teacher')->count(),
            'admins' => $users->where('role', 'admin')->count(),
            'active_users' => $users->where('email_verified_at', '!=', null)->count(),
            'inactive_users' => $users->where('email_verified_at', null)->count(),
            'recent_users' => $users->where('created_at', '>=', now()->subDays(30))->count(),
            'teachers_with_classes' => User::where('role', 'teacher')
                ->where('tenant_id', $tenantId)
                ->whereHas('classes')
                ->count(),
            'students_with_assignments' => User::where('role', 'student')
                ->where('tenant_id', $tenantId)
                ->whereHas('assignmentSubmissions')
                ->count(),
        ];

        // User distribution by role
        $userDistribution = [
            [
                'role' => 'Students',
                'count' => $userAnalysis['students'],
                'percentage' => $userAnalysis['total_users'] > 0 ? round(($userAnalysis['students'] / $userAnalysis['total_users']) * 100, 1) : 0,
                'color' => 'blue',
                'icon' => 'fas fa-user-graduate'
            ],
            [
                'role' => 'Teachers',
                'count' => $userAnalysis['teachers'],
                'percentage' => $userAnalysis['total_users'] > 0 ? round(($userAnalysis['teachers'] / $userAnalysis['total_users']) * 100, 1) : 0,
                'color' => 'green',
                'icon' => 'fas fa-chalkboard-teacher'
            ],
            [
                'role' => 'Admins',
                'count' => $userAnalysis['admins'],
                'percentage' => $userAnalysis['total_users'] > 0 ? round(($userAnalysis['admins'] / $userAnalysis['total_users']) * 100, 1) : 0,
                'color' => 'purple',
                'icon' => 'fas fa-user-shield'
            ]
        ];

        // Recent user registrations (last 7 days)
        $recentRegistrations = User::where('tenant_id', $tenantId)
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.users.index', compact('users', 'userAnalysis', 'userDistribution', 'recentRegistrations'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:admin,teacher,student',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'tenant_id' => auth()->user()->tenant_id,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|string|in:admin,teacher,student',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }


    // Class Management
    public function classes()
    {
        $tenantId = auth()->user()->tenant_id;
        $classes = SchoolClass::where('tenant_id', $tenantId)
            ->with(['teacher', 'students'])
            ->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function createClass()
    {
        $tenantId = auth()->user()->tenant_id;
        $teachers = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->get();
        return view('admin.classes.create', compact('teachers'));
    }

    public function storeClass(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:users,id',
        ]);

        $request->merge(['tenant_id' => auth()->user()->tenant_id]);

        SchoolClass::create($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully.');
    }

    public function editClass(SchoolClass $class)
    {
        // Check if class belongs to current tenant
        if ($class->tenant_id !== auth()->user()->tenant_id) {
            abort(403, 'You do not have access to this class.');
        }

        $tenantId = auth()->user()->tenant_id;
        $teachers = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->get();
        return view('admin.classes.edit', compact('class', 'teachers'));
    }

    public function updateClass(Request $request, SchoolClass $class)
    {
        // Check if class belongs to current tenant
        if ($class->tenant_id !== auth()->user()->tenant_id) {
            abort(403, 'You do not have access to this class.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:users,id',
        ]);

        $class->update($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully.');
    }

    public function deleteClass(SchoolClass $class)
    {
        // Check if class belongs to current tenant
        if ($class->tenant_id !== auth()->user()->tenant_id) {
            abort(403, 'You do not have access to this class.');
        }

        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully.');
    }

    // Course Management
    public function courses()
    {
        $tenantId = auth()->user()->tenant_id;
        $courses = Course::where('tenant_id', $tenantId)
            ->with(['class', 'teacher'])
            ->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function createCourse()
    {
        $tenantId = auth()->user()->tenant_id;
        $classes = SchoolClass::where('tenant_id', $tenantId)->get();
        $teachers = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->get();
        return view('admin.courses.create', compact('classes', 'teachers'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'required|exists:users,id',
        ]);

        $request->merge(['tenant_id' => auth()->user()->tenant_id]);

        Course::create($request->all());

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    public function editCourse(Course $course)
    {
        // Check if course belongs to current tenant
        if ($course->tenant_id !== auth()->user()->tenant_id) {
            abort(403, 'You do not have access to this course.');
        }

        $tenantId = auth()->user()->tenant_id;
        $classes = SchoolClass::where('tenant_id', $tenantId)->get();
        $teachers = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->get();
        return view('admin.courses.edit', compact('course', 'classes', 'teachers'));
    }

    public function updateCourse(Request $request, Course $course)
    {
        // Check if course belongs to current tenant
        if ($course->tenant_id !== auth()->user()->tenant_id) {
            abort(403, 'You do not have access to this course.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'required|exists:users,id',
        ]);

        $course->update($request->all());

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }

    public function deleteCourse(Course $course)
    {
        // Check if course belongs to current tenant
        if ($course->tenant_id !== auth()->user()->tenant_id) {
            abort(403, 'You do not have access to this course.');
        }

        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully.');
    }

    // Department Management (Tertiary Schools Only)
    public function departments()
    {
        $tenantId = auth()->user()->tenant_id;
        $tenant = \App\Models\Tenant::find($tenantId);

        // Only allow tertiary schools to manage departments
        if ($tenant && $tenant->school_level !== 'tertiary') {
            abort(403, 'Departments are only available for tertiary schools.');
        }

        $departments = Department::where('tenant_id', $tenantId)->get();
        return view('admin.departments.index', compact('departments'));
    }

    public function createDepartment()
    {
        $tenantId = auth()->user()->tenant_id;
        $tenant = \App\Models\Tenant::find($tenantId);

        if ($tenant && $tenant->school_level !== 'tertiary') {
            abort(403, 'Departments are only available for tertiary schools.');
        }

        return view('admin.departments.create');
    }

    public function storeDepartment(Request $request)
    {
        $tenantId = auth()->user()->tenant_id;
        $tenant = \App\Models\Tenant::find($tenantId);

        if ($tenant && $tenant->school_level !== 'tertiary') {
            abort(403, 'Departments are only available for tertiary schools.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'head_of_department' => 'nullable|string|max:255',
        ]);

        $request->merge([
            'tenant_id' => $tenantId,
            'school_level' => 'tertiary'
        ]);

        Department::create($request->all());

        return redirect()->route('admin.departments.index')->with('success', 'Department created successfully.');
    }

    // Program Management (Tertiary Schools Only)
    public function programs()
    {
        $tenantId = auth()->user()->tenant_id;
        $tenant = \App\Models\Tenant::find($tenantId);

        if ($tenant && $tenant->school_level !== 'tertiary') {
            abort(403, 'Programs are only available for tertiary schools.');
        }

        $programs = Program::where('tenant_id', $tenantId)
            ->with('department')
            ->get();
        return view('admin.programs.index', compact('programs'));
    }

    public function createProgram()
    {
        $tenantId = auth()->user()->tenant_id;
        $tenant = \App\Models\Tenant::find($tenantId);

        if ($tenant && $tenant->school_level !== 'tertiary') {
            abort(403, 'Programs are only available for tertiary schools.');
        }

        $departments = Department::where('tenant_id', $tenantId)->get();
        return view('admin.programs.create', compact('departments'));
    }

    public function storeProgram(Request $request)
    {
        $tenantId = auth()->user()->tenant_id;
        $tenant = \App\Models\Tenant::find($tenantId);

        if ($tenant && $tenant->school_level !== 'tertiary') {
            abort(403, 'Programs are only available for tertiary schools.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'duration_years' => 'required|integer|min:1|max:10',
            'duration_unit' => 'required|in:years,months',
            'tuition_fee' => 'nullable|numeric|min:0',
        ]);

        $request->merge(['tenant_id' => $tenantId]);

        Program::create($request->all());

        return redirect()->route('admin.programs.index')->with('success', 'Program created successfully.');
    }

    // Grading Scales
    public function gradingScales()
    {
        // For now, return a simple view
        return view('admin.grading-scales.index');
    }

    public function createGradingScale()
    {
        return view('admin.grading-scales.create');
    }

    public function storeGradingScale(Request $request)
    {
        // Implementation for grading scales
        return redirect()->route('admin.grading-scales.index')->with('success', 'Grading scale created successfully.');
    }

    // Analytics
    public function analytics()
    {
        $tenantId = auth()->user()->tenant_id;

        // User Analytics
        $totalStudents = User::where('role', 'student')
            ->where('tenant_id', $tenantId)
            ->count();
        $totalTeachers = User::where('role', 'teacher')
            ->where('tenant_id', $tenantId)
            ->count();
        $totalAdmins = User::where('role', 'admin')
            ->where('tenant_id', $tenantId)
            ->count();

        // Academic Analytics
        $totalClasses = SchoolClass::where('tenant_id', $tenantId)->count();
        $totalCourses = Course::where('tenant_id', $tenantId)->count();
        $totalAssignments = \App\Models\Assignment::whereHas('course', function($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId);
        })->count();
        $totalExams = \App\Models\Exam::whereHas('course', function($query) use ($tenantId) {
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
        $totalRevenue = \App\Models\Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->sum('amount');
        $monthlyRevenue = \App\Models\Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        $pendingPayments = \App\Models\Invoice::where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->sum('amount');

        // Library Analytics
        $totalResources = \App\Models\LibraryResource::where('tenant_id', $tenantId)->count();
        $totalBorrows = 0; // Would need a borrow tracking system

        // Performance Analytics
        $topCourses = \App\Models\Course::where('tenant_id', $tenantId)
            ->withCount(['assignments' => function($query) use ($tenantId) {
                $query->whereHas('course', function($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                });
            }])
            ->orderBy('assignments_count', 'desc')
            ->take(5)
            ->get();

        $classPerformance = \App\Models\SchoolClass::where('tenant_id', $tenantId)
            ->with(['students' => function($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId);
            }])->get()->map(function($class) {
                return [
                    'class' => $class,
                    'average_grade' => 0, // Simplified for now
                    'student_count' => $class->students->count(),
                ];
            });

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
                'revenue' => \App\Models\Payment::where('tenant_id', $tenantId)
                    ->where('status', 'completed')
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->sum('amount'),
            ];
        }

        return view('admin.analytics', compact(
            'totalStudents',
            'totalTeachers',
            'totalAdmins',
            'totalClasses',
            'totalCourses',
            'totalAssignments',
            'totalExams',
            'submittedAssignments',
            'gradedAssignments',
            'averageGrade',
            'totalRevenue',
            'monthlyRevenue',
            'pendingPayments',
            'totalResources',
            'topCourses',
            'classPerformance',
            'monthlyData'
        ));
    }

    public function settings()
    {
        $admin = auth()->user();
        return view('admin.settings.index', compact('admin'));
    }

    public function updateSettings(Request $request)
    {
        $admin = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $admin->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $admin->update($request->only([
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

        $admin = auth()->user();

        if (!\Hash::check($request->current_password, $admin->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $admin->update([
            'password' => \Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Password updated successfully!');
    }

    public function uploadProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $admin = auth()->user();

        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($admin->profile_picture && \Storage::disk('public')->exists('profile-pictures/' . $admin->profile_picture)) {
                \Storage::disk('public')->delete('profile-pictures/' . $admin->profile_picture);
            }

            $file = $request->file('profile_picture');
            $fileName = time() . '_' . $admin->id . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profile-pictures', $fileName, 'public');

            $admin->update(['profile_picture' => $filePath]);
        }

        return redirect()->back()->with('success', 'Profile picture updated successfully!');
    }

    public function deleteProfilePicture()
    {
        $admin = auth()->user();

        if ($admin->profile_picture && \Storage::disk('public')->exists('profile-pictures/' . $admin->profile_picture)) {
            \Storage::disk('public')->delete('profile-pictures/' . $admin->profile_picture);
            $admin->update(['profile_picture' => null]);
        }

        return redirect()->back()->with('success', 'Profile picture removed successfully!');
    }

    public function updatePreferences(Request $request)
    {
        $admin = auth()->user();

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

        $admin->update($preferences);

        return redirect()->back()->with('success', 'Preferences updated successfully!');
    }
}
