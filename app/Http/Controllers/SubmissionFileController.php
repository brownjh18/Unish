<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Services\OfficeToPdfConverter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubmissionFileController extends Controller
{
    public function download(AssignmentSubmission $submission)
    {
        $this->authorizeAccess($submission);
        $file = $this->pickSubmissionFile($submission);
        abort_unless($file && Storage::disk('public')->exists($file['path']), 404, 'File not found.');
        return Storage::disk('public')->download($file['path'], $file['original_name'] ?: basename($file['path']));
    }

    public function view(AssignmentSubmission $submission)
    {
        $this->authorizeAccess($submission);
        $file = $this->pickSubmissionFile($submission);
        abort_unless($file && Storage::disk('public')->exists($file['path']), 404, 'File not found.');

        return $this->serveInline($file, 'submission-'.$submission->id);
    }

    public function downloadAssignment(Assignment $assignment)
    {
        $this->authorizeAssignmentAccess($assignment);
        $file = $this->pickAssignmentFile($assignment);
        abort_unless($file && Storage::disk('public')->exists($file['path']), 404, 'File not found.');
        return Storage::disk('public')->download($file['path'], $file['original_name'] ?: basename($file['path']));
    }

    public function viewAssignment(Assignment $assignment)
    {
        $this->authorizeAssignmentAccess($assignment);
        $file = $this->pickAssignmentFile($assignment);
        abort_unless($file && Storage::disk('public')->exists($file['path']), 404, 'File not found.');

        return $this->serveInline($file, 'assignment-'.$assignment->id);
    }

    /**
     * Serve a stored file inline. Office documents are converted to PDF first so
     * they render with the same in-app viewer used for PDF files.
     */
    private function serveInline(array $file, string $cacheKey)
    {
        $disk = Storage::disk('public');
        $name = $file['original_name'] ?: basename($file['path']);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION) ?: pathinfo($file['path'], PATHINFO_EXTENSION));

        if (in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'], true)) {
            @set_time_limit(180);

            $source = $disk->path($file['path']);
            $cacheDir = storage_path('app/office-cache');
            $hash = sha1($file['path'].'|'.(@filemtime($source) ?: 0).'|'.(@filesize($source) ?: 0));
            $cached = $cacheDir.DIRECTORY_SEPARATOR.$cacheKey.'-'.$hash.'.pdf';

            if (! is_file($cached) || filesize($cached) === 0) {
                abort_unless(
                    OfficeToPdfConverter::convert($source, $cached),
                    500,
                    'This document could not be prepared for preview.'
                );
            }

            return response()->file($cached, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.addslashes(pathinfo($name, PATHINFO_FILENAME)).'.pdf"',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        $mime = $disk->mimeType($file['path']) ?: 'application/octet-stream';

        return $disk->response($file['path'], $name, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.addslashes($name).'"',
        ]);
    }

    private function pickSubmissionFile(AssignmentSubmission $submission): ?array
    {
        $files = $submission->fileRecords();
        $i = request()->query('i');
        if ($i !== null && isset($files[(int) $i])) return $files[(int) $i];
        return $files[0] ?? null;
    }

    private function pickAssignmentFile(Assignment $assignment): ?array
    {
        $files = $assignment->fileRecords();
        $i = request()->query('i');
        if ($i !== null && isset($files[(int) $i])) return $files[(int) $i];
        return $files[0] ?? null;
    }

    private function authorizeAccess(AssignmentSubmission $submission): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        $submission->loadMissing('assignment.course', 'student');
        if ($user->role === 'superadmin') return;
        if ($user->role === 'admin' && $submission->student && $submission->student->tenant_id === $user->tenant_id) return;
        if ($user->role === 'teacher' && $submission->assignment?->course?->hasTeacher($user->id)) return;
        if ($user->role === 'student' && $submission->student_id === $user->id) return;
        abort(403);
    }

    private function authorizeAssignmentAccess(Assignment $assignment): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        $assignment->loadMissing('course.schoolClass');
        if ($user->role === 'superadmin') return;
        if ($user->role === 'admin' && $assignment->course?->tenant_id === $user->tenant_id) return;
        if ($user->role === 'teacher' && $assignment->course?->hasTeacher($user->id)) return;
        if ($user->role === 'student') {
            $inClass = $assignment->course?->schoolClass?->students()->where('student_id', $user->id)->exists();
            $enrolled = $assignment->course?->students()->where('student_id', $user->id)->exists();
            $isCompulsory = (bool) $assignment->course?->is_compulsory;
            if ($enrolled || ($isCompulsory && $inClass)) return;
        }
        abort(403);
    }
}
