<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherExamController extends Controller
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

        $exams = Exam::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->with(['course', 'results'])->orderBy('exam_date')->get();

        return view('teacher.exams.index', compact('exams'));
    }

    public function create()
    {
        $teacherId = Auth::id();
        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.exams.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'exam_date' => 'required|date|after:today',
            'duration' => 'required|integer|min:30|max:480', // 30 minutes to 8 hours
            'total_marks' => 'required|integer|min:10|max:100',
            'instructions' => 'nullable|string',
        ]);

        $teacherId = Auth::id();

        // Verify the teacher owns this course
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        Exam::create($request->all());

        return redirect()->route('teacher.exams.index')->with('success', 'Exam created successfully.');
    }

    public function show(Exam $exam)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($exam->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $exam->load(['course', 'results.student']);

        return view('teacher.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($exam->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.exams.edit', compact('exam', 'courses'));
    }

    public function update(Request $request, Exam $exam)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($exam->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'exam_date' => 'required|date',
            'duration' => 'required|integer|min:30|max:480',
            'total_marks' => 'required|integer|min:10|max:100',
            'instructions' => 'nullable|string',
        ]);

        // Verify the teacher owns the new course
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $exam->update($request->all());

        return redirect()->route('teacher.exams.index')->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($exam->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $exam->delete();

        return redirect()->route('teacher.exams.index')->with('success', 'Exam deleted successfully.');
    }

    public function results(Exam $exam)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($exam->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $results = $exam->results()->with('student')->get();

        return view('teacher.exams.results', compact('exam', 'results'));
    }

    public function gradeResult(Request $request, ExamResult $result)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($result->exam->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $request->validate([
            'marks_obtained' => 'required|numeric|min:0|max:'.$result->exam->total_marks,
            'remarks' => 'nullable|string',
        ]);

        $result->update([
            'marks_obtained' => $request->marks_obtained,
            'remarks' => $request->remarks,
            'graded_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Exam result graded successfully.');
    }

    public function publishResults(Exam $exam)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($exam->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $exam->update(['results_published' => true]);

        return redirect()->back()->with('success', 'Exam results published successfully.');
    }
}
