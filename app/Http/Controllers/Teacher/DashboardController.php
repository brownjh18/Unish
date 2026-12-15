<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Exam;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->check() && auth()->user()->role === 'teacher', 403);

            return $next($request);
        });
    }

    public function index()
    {
        $teacherId = Auth::id();

        // Get teacher's classes
        $classes = SchoolClass::where('teacher_id', $teacherId)->with('students')->get();

        // Get teacher's courses
        $courses = Course::where('teacher_id', $teacherId)->get();

        // Calculate total students
        $totalStudents = $classes->sum(function ($class) {
            return $class->students->count();
        });

        // Get pending grades (assignments without grades)
        $pendingGrades = Assignment::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->whereDoesntHave('submissions', function ($query) {
            $query->whereNotNull('grade');
        })->count();

        // Get total assignments
        $totalAssignments = Assignment::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->count();

        // Get total exams
        $totalExams = Exam::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->count();

        // Get recent submissions
        $recentSubmissions = Assignment::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->with(['submissions' => function ($query) {
            $query->latest()->take(5);
        }])->get()->pluck('submissions')->flatten()->sortByDesc('created_at')->take(5);

        // Get upcoming exams
        $upcomingExams = Exam::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->where('exam_date', '>', now())->orderBy('exam_date')->take(5)->get();

        // Get class performance data
        $classPerformance = $classes->map(function ($class) {
            $averageGrade = $class->assignments()
                ->with('submissions')
                ->get()
                ->pluck('submissions')
                ->flatten()
                ->whereNotNull('grade')
                ->avg('grade') ?? 0;

            return [
                'class' => $class,
                'student_count' => $class->students->count(),
                'average_grade' => $averageGrade,
            ];
        });

        return view('teacher.dashboard-purity', compact(
            'classes',
            'courses',
            'totalStudents',
            'pendingGrades',
            'totalAssignments',
            'totalExams',
            'recentSubmissions',
            'upcomingExams',
            'classPerformance'
        ));
    }
}
