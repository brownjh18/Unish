<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Basic counts
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = SchoolClass::count();
        $totalCourses = Course::count();

        // Recent activity
        $recentAssignments = \App\Models\Assignment::with('course')->latest()->take(5)->get();
        $recentExams = \App\Models\Exam::with('course')->latest()->take(5)->get();

        // Pending assignments and exams
        $pendingAssignments = \App\Models\Assignment::where('due_date', '>', now())->count();
        $overdueAssignments = \App\Models\Assignment::where('due_date', '<', now())->count();

        // Payment statistics
        $totalRevenue = \App\Models\Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = \App\Models\Invoice::where('status', 'pending')->sum('amount');

        // Student performance overview
        $topPerformingStudents = \App\Models\AssignmentSubmission::selectRaw('student_id, AVG(grade) as avg_grade')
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
    public function users()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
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
            'role' => 'required|in:admin,teacher,student',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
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
            'role' => 'required|in:admin,teacher,student',
        ]);

        $user->update($request->only(['name', 'email', 'role']));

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
        $classes = SchoolClass::with('teacher')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function createClass()
    {
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.classes.create', compact('teachers'));
    }

    public function storeClass(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:users,id',
        ]);

        SchoolClass::create($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully.');
    }

    public function editClass(SchoolClass $class)
    {
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.classes.edit', compact('class', 'teachers'));
    }

    public function updateClass(Request $request, SchoolClass $class)
    {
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
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully.');
    }

    // Course Management
    public function courses()
    {
        $courses = Course::with('class', 'teacher')->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function createCourse()
    {
        $classes = SchoolClass::all();
        $teachers = User::where('role', 'teacher')->get();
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

        Course::create($request->all());

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    public function editCourse(Course $course)
    {
        $classes = SchoolClass::all();
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.courses.edit', compact('course', 'classes', 'teachers'));
    }

    public function updateCourse(Request $request, Course $course)
    {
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
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully.');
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
        // User Analytics
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalAdmins = User::where('role', 'admin')->count();

        // Academic Analytics
        $totalClasses = SchoolClass::count();
        $totalCourses = Course::count();
        $totalAssignments = \App\Models\Assignment::count();
        $totalExams = \App\Models\Exam::count();

        // Assignment Analytics
        $submittedAssignments = \App\Models\AssignmentSubmission::where('status', 'submitted')->count();
        $gradedAssignments = \App\Models\AssignmentSubmission::whereNotNull('grade')->count();
        $averageGrade = \App\Models\AssignmentSubmission::whereNotNull('grade')->avg('grade');

        // Financial Analytics
        $totalRevenue = \App\Models\Payment::where('status', 'completed')->sum('amount');
        $monthlyRevenue = \App\Models\Payment::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        $pendingPayments = \App\Models\Invoice::where('status', 'pending')->sum('amount');

        // Library Analytics
        $totalResources = \App\Models\LibraryResource::count();
        $totalBorrows = 0; // Would need a borrow tracking system

        // Performance Analytics
        $topCourses = \App\Models\Course::withCount('assignments')
            ->orderBy('assignments_count', 'desc')
            ->take(5)
            ->get();

        $classPerformance = \App\Models\SchoolClass::with(['students' => function($query) {
            $query->with(['assignmentSubmissions' => function($q) {
                $q->whereNotNull('grade');
            }]);
        }])->get()->map(function($class) {
            $avgGrade = $class->students->flatMap->assignmentSubmissions->avg('grade');
            return [
                'class' => $class,
                'average_grade' => $avgGrade,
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
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count(),
                'revenue' => \App\Models\Payment::where('status', 'completed')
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
}
