<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $timetables = collect();

        if ($user->role === 'student') {
            // Get student's class timetable
            $studentClasses = $user->studentClasses;
            $timetables = Timetable::whereIn('class_id', $studentClasses->pluck('id'))->get();
        } elseif ($user->role === 'teacher') {
            // Get teacher's class timetable
            $teacherClasses = $user->teacherClasses;
            $timetables = Timetable::whereIn('class_id', $teacherClasses->pluck('id'))->get();
        } elseif ($user->role === 'admin') {
            // Get all timetables for the school
            $timetables = Timetable::all();
        }

        return view('timetable.index', compact('timetables'));
    }
}
