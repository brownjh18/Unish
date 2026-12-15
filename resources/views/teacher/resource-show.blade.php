@php
    $mime = strtolower($resource->file_type ?? '');
    $ext = strtolower(pathinfo($resource->file_path ?? '', PATHINFO_EXTENSION));
    $isVideo = str_starts_with($mime, 'video/') || in_array($ext, ['mp4','webm','mov','avi','mkv','m4v']);
    $isImage = str_starts_with($mime, 'image/') || in_array($ext, ['jpg','jpeg','png','gif','webp','bmp','svg']);
    $isPdf = $mime === 'application/pdf' || $ext === 'pdf';
    $isOffice = in_array($ext, ['doc','docx','xls','xlsx','ppt','pptx']) || str_contains($mime, 'word') || str_contains($mime, 'excel') || str_contains($mime, 'spreadsheet') || str_contains($mime, 'powerpoint') || str_contains($mime, 'presentation');
    $fileUrl = $resource->file_path ? route('library.file', $resource) : null;
    $signedUrl = $resource->file_path ? \Illuminate\Support\Facades\URL::temporarySignedRoute('library.file.signed', now()->addMinutes(30), ['resource' => $resource->id]) : null;
    $officePdfUrl = route('library.file.pdf', $resource);
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$resource->title"
        :subtitle="($resource->category ?: 'Library resource') . ' ? ' . ($resource->is_global ? 'Global resource' : 'School resource')"
        icon="fa-book-bookmark"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.resources.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to resources</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 space-y-6">
            <x-ui.card title="Resource viewer" icon="fa-eye">
                @if ($fileUrl)
                    <div class="mb-3 flex flex-wrap gap-2">
                        <a href="{{ route('library.file.view', $resource) }}" class="btn btn-primary btn-sm"><i class="fas fa-up-right-from-square"></i> Open full page</a>
                    </div>
@if ($isVideo)
                        <video id="resourceVideo" controls class="w-full rounded-xl bg-black min-h-[75vh]" preload="metadata">
                            <source src="{{ $fileUrl }}" type="{{ $mime ?: 'video/mp4' }}">
                            Your browser does not support video playback.
                        </video>
                    @elseif ($isImage)
                        <div id="resourceViewerFrame" class="overflow-hidden rounded-xl border border-slate-200 dark:border-neutral-700 bg-slate-50 dark:bg-neutral-900 flex items-center justify-center"><img src="{{ $fileUrl }}" alt="{{ $resource->title }}" class="min-h-[75vh] w-full object-contain"></div>
                    @elseif ($isPdf)
                        <iframe id="resourceViewerFrame" src="{{ $fileUrl }}#toolbar=0" class="min-h-[75vh] w-full rounded-xl border border-slate-200 dark:border-neutral-700 bg-white" title="{{ $resource->title }}"></iframe>
                    @elseif ($isOffice)
                        <iframe id="resourceViewerFrame" src="{{ $officePdfUrl }}#toolbar=1&navpanes=0" class="min-h-[75vh] w-full rounded-xl border border-slate-200 dark:border-neutral-700 bg-white" title="{{ $resource->title }}"></iframe>
                    @else
                        <iframe id="resourceViewerFrame" src="{{ $fileUrl }}" class="min-h-[70vh] w-full rounded-xl border border-slate-200 dark:border-neutral-700 bg-white" title="{{ $resource->title }}"></iframe>
                    @endif
                @else
                    <x-ui.empty-state icon="fa-file-circle-xmark" title="No file" message="This resource has no file attached." />
                @endif
            </x-ui.card>

            <x-ui.card title="About this resource" icon="fa-circle-info">
                <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">{{ $resource->description ?: 'No description provided.' }}</p>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Resource details" icon="fa-tag">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Category</dt><dd class="font-semibold text-slate-900 dark:text-white">{{ $resource->category ?: '?' }}</dd></div>
                    <div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Source</dt><dd><x-ui.badge :tone="$resource->is_global ? 'violet' : 'accent'" size="sm">{{ $resource->is_global ? 'Super Admin' : 'School' }}</x-ui.badge></dd></div>
                    @if($resource->target_school_level)<div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Level</dt><dd class="font-semibold text-slate-900 dark:text-white">{{ ucfirst($resource->target_school_level) }}</dd></div>@endif
                    @if ($resource->file_type)<div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Type</dt><dd class="font-semibold text-slate-900 dark:text-white text-right break-all">{{ $resource->file_type }}</dd></div>@endif
                    <div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Uploaded by</dt><dd class="font-semibold text-slate-900 dark:text-white">{{ $resource->uploader->name ?? '?' }}</dd></div>
                </dl>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
