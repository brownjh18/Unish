<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Course;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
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
