<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\SchoolClass;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);

            return $next($request);
        });
    }

    public function index()
    {
        // Get tenant-specific data
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = SchoolClass::count();
        $totalCourses = Course::count();

        return view('admin.dashboard-purity', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalCourses'
        ));
    }
}
