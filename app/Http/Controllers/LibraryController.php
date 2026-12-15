<?php

namespace App\Http\Controllers;

use App\Models\LibraryResource;
use App\Models\Tenant;
use App\Services\OfficeToPdfConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LibraryController extends Controller
{
    public function file(LibraryResource $resource)
    {
        $this->authorizeAccess($resource);
        abort_unless($resource->file_path && Storage::disk('public')->exists($resource->file_path), 404);

        $path = Storage::disk('public')->path($resource->file_path);
        $mime = $resource->file_type ?: mime_content_type($path) ?: 'application/octet-stream';
        $name = ($resource->title ?: 'resource') . '.' . pathinfo($resource->file_path, PATHINFO_EXTENSION);

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.addslashes($name).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function view(LibraryResource $resource)
    {
        $this->authorizeAccess($resource);
        abort_unless($resource->file_path && Storage::disk('public')->exists($resource->file_path), 404);
        $resource->load('uploader');
        return view('library.full-view', compact('resource'));
    }

    /**
     * Serve an office document (Word, Excel, PowerPoint) as an inline PDF so it
     * can be displayed with the same in-app viewer used for PDF files.
     */
    public function pdf(LibraryResource $resource)
    {
        $this->authorizeAccess($resource);
        abort_unless($resource->file_path && Storage::disk('public')->exists($resource->file_path), 404);

        $path = Storage::disk('public')->path($resource->file_path);
        $ext = strtolower(pathinfo($resource->file_path, PATHINFO_EXTENSION));
        $name = ($resource->title ?: 'resource') . '.pdf';

        if (! in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'], true)) {
            return response()->file($path, [
                'Content-Type' => mime_content_type($path) ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="'.addslashes($resource->title ?: basename($path)).'"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        @set_time_limit(180);

        $cacheDir = storage_path('app/office-cache');
        $hash = sha1($resource->file_path.'|'.(@filemtime($path) ?: 0).'|'.(@filesize($path) ?: 0));
        $cachedPath = $cacheDir.DIRECTORY_SEPARATOR.'resource-'.$resource->id.'-'.$hash.'.pdf';

        if (! is_file($cachedPath) || filesize($cachedPath) === 0) {
            abort_unless(
                OfficeToPdfConverter::convert($path, $cachedPath),
                500,
                'This document could not be prepared for preview.'
            );
        }

        return response()->file($cachedPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.addslashes($name).'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function signedFile(Request $request, LibraryResource $resource)
    {
        if (! $request->hasValidSignature()) abort(403);
        abort_unless($resource->file_path && Storage::disk('public')->exists($resource->file_path), 404);
        $path = Storage::disk('public')->path($resource->file_path);
        $mime = $resource->file_type ?: mime_content_type($path) ?: 'application/octet-stream';
        $name = ($resource->title ?: 'resource') . '.' . pathinfo($resource->file_path, PATHINFO_EXTENSION);
        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.addslashes($name).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public static function accessibleQuery($user)
    {
        $q = LibraryResource::withoutGlobalScope(\App\Scopes\TenantScope::class);
        if ($user->role === 'superadmin') {
            return $q;
        }
        $tenant = $user->tenant_id ? Tenant::find($user->tenant_id) : null;
        $level = $tenant?->school_level;
        $category = $tenant?->school_category;

        return $q->where(function ($w) use ($user, $level, $category) {
            $w->where(function ($g) use ($level, $category) {
                $g->where('is_global', true);
                $g->where(function ($t) use ($level, $category) {
                    $t->where('target_school_level', 'all');
                    if ($level) $t->orWhere('target_school_level', $level);
                    $isIntl = in_array($category, ['international','both']);
                    if ($level === 'primary' && $isIntl) $t->orWhereIn('target_school_level', ['primary_international','international']);
                    if ($level === 'secondary' && $isIntl) $t->orWhereIn('target_school_level', ['secondary_international','international']);
                });
            })->orWhere(function ($s) use ($user) {
                $s->where('is_global', false)->where('tenant_id', $user->tenant_id);
            });
        });
    }

    public static function canManage($user, LibraryResource $resource): bool
    {
        if ($user->role === 'superadmin') return (bool) $resource->is_global;
        if (in_array($user->role, ['admin'])) return !$resource->is_global && $resource->tenant_id === $user->tenant_id;
        if ($user->role === 'teacher') return !$resource->is_global && $resource->uploaded_by === $user->id;
        return false;
    }

    protected function authorizeAccess(LibraryResource $resource): void
    {
        $user = auth()->user();
        if ($user->role === 'superadmin') return;
        if ($resource->is_global) {
            $tenant = $user->tenant_id ? Tenant::find($user->tenant_id) : null;
            $level = $tenant?->school_level;
            $category = $tenant?->school_category;
            $isIntl = in_array($category, ['international','both']);
            $ok = $level && (
                in_array($resource->target_school_level, [$level, 'all']) ||
                ($resource->target_school_level === 'primary_international' && $level === 'primary' && $isIntl) ||
                ($resource->target_school_level === 'secondary_international' && $level === 'secondary' && $isIntl) ||
                ($resource->target_school_level === 'international' && in_array($level, ['primary','secondary']) && $isIntl)
            );
            abort_unless($ok, 403);
            return;
        }
        abort_unless($resource->tenant_id === $user->tenant_id, 403);
    }
}
