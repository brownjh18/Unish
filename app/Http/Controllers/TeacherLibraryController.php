<?php

namespace App\Http\Controllers;

use App\Models\LibraryResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherLibraryController extends Controller
{
    public function index()
    {
        $teacherId = Auth::id();

        $resources = LibraryResource::where('uploaded_by', $teacherId)
                                   ->orWhereHas('course', function ($query) use ($teacherId) {
                                       $query->where('teacher_id', $teacherId);
                                   })
                                   ->with('course')
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        return view('teacher.library.index', compact('resources'));
    }

    public function create()
    {
        $teacherId = Auth::id();
        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.library.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'nullable|exists:courses,id',
            'category' => 'required|in:lecture_notes,presentation,video,audio,document,other',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,mp4,mp3,avi,mov|max:51200', // 50MB max
            'is_public' => 'boolean',
        ]);

        $teacherId = Auth::id();

        // Verify course ownership if specified
        if ($request->course_id) {
            $course = Course::where('id', $request->course_id)
                           ->where('teacher_id', $teacherId)
                           ->firstOrFail();
        }

        $filePath = $request->file('file')->store('library', 'public');
        $fileSize = $request->file('file')->getSize();
        $mimeType = $request->file('file')->getMimeType();

        // Get current tenant ID from authenticated user
        $tenantId = auth()->check() ? auth()->user()->tenant_id : null;

        LibraryResource::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'category' => $request->category,
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'uploaded_by' => $teacherId,
            'is_public' => $request->boolean('is_public', false),
            'tenant_id' => $tenantId,
        ]);

        return redirect()->route('teacher.library.index')->with('success', 'Resource uploaded successfully.');
    }

    public function show(LibraryResource $resource)
    {
        $teacherId = Auth::id();

        // Check if teacher owns this resource or it's from their course
        if ($resource->uploaded_by !== $teacherId &&
            (!$resource->course || $resource->course->teacher_id !== $teacherId)) {
            abort(403);
        }

        return view('teacher.library.show', compact('resource'));
    }

    public function edit(LibraryResource $resource)
    {
        $teacherId = Auth::id();

        // Check ownership
        if ($resource->uploaded_by !== $teacherId) {
            abort(403);
        }

        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.library.edit', compact('resource', 'courses'));
    }

    public function update(Request $request, LibraryResource $resource)
    {
        $teacherId = Auth::id();

        // Check ownership
        if ($resource->uploaded_by !== $teacherId) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'nullable|exists:courses,id',
            'category' => 'required|in:lecture_notes,presentation,video,audio,document,other',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,mp4,mp3,avi,mov|max:51200',
            'is_public' => 'boolean',
        ]);

        // Verify course ownership if specified
        if ($request->course_id) {
            $course = Course::where('id', $request->course_id)
                           ->where('teacher_id', $teacherId)
                           ->firstOrFail();
        }

        $updateData = [
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'category' => $request->category,
            'is_public' => $request->boolean('is_public', false),
        ];

        if ($request->hasFile('file')) {
            // Delete old file
            Storage::disk('public')->delete($resource->file_path);

            $filePath = $request->file('file')->store('library', 'public');
            $updateData['file_path'] = $filePath;
            $updateData['file_size'] = $request->file('file')->getSize();
            $updateData['mime_type'] = $request->file('file')->getMimeType();
        }

        $resource->update($updateData);

        return redirect()->route('teacher.library.index')->with('success', 'Resource updated successfully.');
    }

    public function destroy(LibraryResource $resource)
    {
        $teacherId = Auth::id();

        // Check ownership
        if ($resource->uploaded_by !== $teacherId) {
            abort(403);
        }

        // Delete file from storage
        Storage::disk('public')->delete($resource->file_path);

        $resource->delete();

        return redirect()->route('teacher.library.index')->with('success', 'Resource deleted successfully.');
    }

    public function download(LibraryResource $resource)
    {
        $teacherId = Auth::id();

        // Check if teacher owns this resource or it's from their course
        if ($resource->uploaded_by !== $teacherId &&
            (!$resource->course || $resource->course->teacher_id !== $teacherId)) {
            abort(403);
        }

        return Storage::disk('public')->download($resource->file_path, $resource->title . '.' . pathinfo($resource->file_path, PATHINFO_EXTENSION));
    }
}
