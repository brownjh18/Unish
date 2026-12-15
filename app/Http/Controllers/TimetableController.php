<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\SchoolClass;
use App\Models\Timetable;
use Illuminate\Http\Request;

class TimetableController extends Controller
{

    public function index()
    {
        $user = auth()->user();
        $query = Timetable::with(['class', 'course'])->orderBy('day_of_week')->orderBy('start_time');

        if ($user->role === 'student') {
            $classIds = $user->classes()->pluck('school_classes.id');
            $query->whereIn('class_id', $classIds);
        } elseif ($user->role === 'teacher') {
            $homeroom = \App\Models\SchoolClass::where('teacher_id', $user->id)->pluck('id');
            $courseClasses = \App\Models\Course::where(function($q) use ($user){
                $q->where('teacher_id', $user->id)->orWhere('co_teacher_id', $user->id);
            })->whereNotNull('class_id')->pluck('class_id');
            $classIds = $homeroom->merge($courseClasses)->unique()->values();
            $query->whereIn('class_id', $classIds);
        } elseif ($user->role === 'admin') {
            // tenant scope applies; show all school timetables
        }
        // superadmin: all

        $timetables = $query->get();

        return view('timetable.index', compact('timetables'));
    }

    public function create()
    {
        $this->authorizeRole();
        $classes = SchoolClass::all();
        $courses = Course::all();

        return view('timetable.create', compact('classes', 'courses'));
    }

    public function store(Request $request)
    {
        $this->authorizeRole();
        $data = $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'course_id' => 'nullable|exists:courses,id',
            'day_of_week' => 'required|string|max:20',
            'start_time' => 'required',
            'end_time' => 'required',
            'room' => 'nullable|string|max:50',
        ]);
        $data['teacher_id'] = auth()->id();
        Timetable::create($data);

        return redirect()->route('timetable.index')->with('success', 'Timetable entry created.');
    }

    public function edit(Timetable $timetable)
    {
        $this->authorizeRole();
        $classes = SchoolClass::all();
        $courses = Course::all();

        return view('timetable.edit', compact('timetable', 'classes', 'courses'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $this->authorizeRole();
        $data = $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'course_id' => 'nullable|exists:courses,id',
            'day_of_week' => 'required|string|max:20',
            'start_time' => 'required',
            'end_time' => 'required',
            'room' => 'nullable|string|max:50',
        ]);
        $timetable->update($data);

        return redirect()->route('timetable.index')->with('success', 'Timetable entry updated.');
    }

    public function destroy(Timetable $timetable)
    {
        $this->authorizeRole();
        $timetable->delete();

        return redirect()->route('timetable.index')->with('success', 'Timetable entry deleted.');
    }

    private function authorizeRole(): void
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'superadmin']), 403);
    }
}
