<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->check() && auth()->user()->role === 'student', 403);

            return $next($request);
        });
    }

    public function index()
    {
        $studentId = Auth::id();

        // Get student's classes
        $classes = SchoolClass::whereHas('students', function ($query) use ($studentId) {
            $query->where('student_id', $studentId);
        })->with('teacher')->get();

        // Get assignments for student's classes
        $assignments = Assignment::whereHas('course.class', function ($query) use ($studentId) {
            $query->whereHas('students', function ($subQuery) use ($studentId) {
                $subQuery->where('student_id', $studentId);
            });
        })->with(['course', 'submissions' => function ($query) use ($studentId) {
            $query->where('student_id', $studentId);
        }])->get();

        // Get pending assignments (due in future, not submitted)
        $pendingAssignments = $assignments->filter(function ($assignment) {
            return $assignment->due_date > now() &&
                   $assignment->submissions->isEmpty();
        });

        // Get submitted assignments
        $submittedAssignments = $assignments->filter(function ($assignment) {
            return ! $assignment->submissions->isEmpty();
        });

        // Get graded assignments
        $gradedAssignments = $submittedAssignments->filter(function ($assignment) {
            return $assignment->submissions->first()->grade !== null;
        });

        // Calculate average grade
        $averageGrade = $gradedAssignments->avg(function ($assignment) {
            return $assignment->submissions->first()->grade;
        }) ?? 0;

        // Get total assignments count
        $totalAssignments = $assignments->count();

        // Get upcoming exams
        $upcomingExams = Exam::whereHas('course.class', function ($query) use ($studentId) {
            $query->whereHas('students', function ($subQuery) use ($studentId) {
                $subQuery->where('student_id', $studentId);
            });
        })->where('exam_date', '>', now())->orderBy('exam_date')->take(5)->get();

        // Get recent grades
        $recentGrades = $gradedAssignments->sortByDesc(function ($assignment) {
            return $assignment->submissions->first()->graded_at ?? $assignment->submissions->first()->created_at;
        })->take(5);

        // Get assignment statistics
        $completedAssignments = $submittedAssignments->count();
        $overdueAssignments = $assignments->filter(function ($assignment) {
            return $assignment->due_date < now() &&
                   $assignment->submissions->isEmpty();
        })->count();

        return view('student.dashboard-purity', compact(
            'classes',
            'assignments',
            'pendingAssignments',
            'submittedAssignments',
            'gradedAssignments',
            'averageGrade',
            'totalAssignments',
            'upcomingExams',
            'recentGrades',
            'completedAssignments',
            'overdueAssignments'
        ));
    }
}
