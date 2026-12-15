<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherAssignmentController extends Controller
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

        $assignments = Assignment::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->with(['course', 'submissions'])->orderBy('due_date')->get();

        return view('teacher.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $teacherId = Auth::id();
        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.assignments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'due_date' => 'required|date|after:today',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        $teacherId = Auth::id();

        // Verify the teacher owns this course
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('assignments', 'public');
        }

        Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'due_date' => $request->due_date,
            'file_path' => $filePath,
        ]);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment created successfully.');
    }

    public function show(Assignment $assignment)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($assignment->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $assignment->load(['course', 'submissions.student']);

        return view('teacher.assignments.show', compact('assignment'));
    }

    public function edit(Assignment $assignment)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($assignment->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.assignments.edit', compact('assignment', 'courses'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($assignment->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'due_date' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        // Verify the teacher owns the new course
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $filePath = $assignment->file_path;
        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('file')->store('assignments', 'public');
        }

        $assignment->update([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'due_date' => $request->due_date,
            'file_path' => $filePath,
        ]);

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment updated successfully.');
    }

    public function destroy(Assignment $assignment)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($assignment->course->teacher_id !== $teacherId) {
            abort(403);
        }

        // Delete associated file if exists
        if ($assignment->file_path) {
            Storage::disk('public')->delete($assignment->file_path);
        }

        $assignment->delete();

        return redirect()->route('teacher.assignments.index')->with('success', 'Assignment deleted successfully.');
    }

    public function submissions(Assignment $assignment)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($assignment->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $submissions = $assignment->submissions()->with('student')->get();

        return view('teacher.assignments.submissions', compact('assignment', 'submissions'));
    }

    public function gradeSubmission(Request $request, AssignmentSubmission $submission)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($submission->assignment->course->teacher_id !== $teacherId) {
            abort(403);
        }

        $request->validate([
            'grade' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'grade' => $request->grade,
            'feedback' => $request->feedback,
            'graded_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Submission graded successfully.');
    }

    public function downloadSubmission(AssignmentSubmission $submission)
    {
        $teacherId = Auth::id();

        // Verify ownership
        if ($submission->assignment->course->teacher_id !== $teacherId) {
            abort(403);
        }

        if (! $submission->file_path || ! Storage::disk('public')->exists($submission->file_path)) {
            return redirect()->back()->with('error', 'No file attached to this submission.');
        }

        \App\Support\Audit::log('submission.downloaded', $submission);

        return Storage::disk('public')->download($submission->file_path);
    }
}
