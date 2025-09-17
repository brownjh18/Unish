<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\SchoolClass;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherTimetableController extends Controller
{
    public function index()
    {
        $teacherId = Auth::id();

        // Get teacher's classes
        $classes = SchoolClass::where('teacher_id', $teacherId)->with('courses')->get();

        // Get timetable entries for teacher's classes
        $timetable = Timetable::whereHas('schoolClass', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->with(['schoolClass', 'course'])->orderBy('day_of_week')->orderBy('start_time')->get();

        // Group by day for easier display
        $timetableByDay = $timetable->groupBy('day_of_week');

        return view('teacher.timetable.index', compact('classes', 'timetable', 'timetableByDay'));
    }

    public function create()
    {
        $teacherId = Auth::id();

        // Get teacher's classes and courses
        $classes = SchoolClass::where('teacher_id', $teacherId)->get();
        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.timetable.create', compact('classes', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'course_id' => 'required|exists:courses,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        $teacherId = Auth::id();

        // Verify the teacher owns this class and course
        $class = SchoolClass::where('id', $request->class_id)
                           ->where('teacher_id', $teacherId)
                           ->firstOrFail();

        $course = Course::where('id', $request->course_id)
                       ->where('teacher_id', $teacherId)
                       ->firstOrFail();

        // Check for scheduling conflicts
        $conflict = Timetable::where('day_of_week', $request->day_of_week)
                           ->where('class_id', $request->class_id)
                           ->where(function ($query) use ($request) {
                               $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                                     ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                                     ->orWhere(function ($q) use ($request) {
                                         $q->where('start_time', '<=', $request->start_time)
                                           ->where('end_time', '>=', $request->end_time);
                                     });
                           })->exists();

        if ($conflict) {
            return back()->withErrors(['conflict' => 'There is a scheduling conflict for this time slot.']);
        }

        Timetable::create($request->all());

        return redirect()->route('teacher.timetable.index')->with('success', 'Timetable entry created successfully.');
    }

    public function edit(Timetable $timetable)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($timetable->schoolClass->teacher_id !== $teacherId) {
            abort(403);
        }

        $classes = SchoolClass::where('teacher_id', $teacherId)->get();
        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.timetable.edit', compact('timetable', 'classes', 'courses'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($timetable->schoolClass->teacher_id !== $teacherId) {
            abort(403);
        }

        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'course_id' => 'required|exists:courses,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        // Check for scheduling conflicts (excluding current entry)
        $conflict = Timetable::where('day_of_week', $request->day_of_week)
                           ->where('class_id', $request->class_id)
                           ->where('id', '!=', $timetable->id)
                           ->where(function ($query) use ($request) {
                               $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                                     ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                                     ->orWhere(function ($q) use ($request) {
                                         $q->where('start_time', '<=', $request->start_time)
                                           ->where('end_time', '>=', $request->end_time);
                                     });
                           })->exists();

        if ($conflict) {
            return back()->withErrors(['conflict' => 'There is a scheduling conflict for this time slot.']);
        }

        $timetable->update($request->all());

        return redirect()->route('teacher.timetable.index')->with('success', 'Timetable entry updated successfully.');
    }

    public function destroy(Timetable $timetable)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($timetable->schoolClass->teacher_id !== $teacherId) {
            abort(403);
        }

        $timetable->delete();

        return redirect()->route('teacher.timetable.index')->with('success', 'Timetable entry deleted successfully.');
    }
}
