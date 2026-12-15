@php
    $mime = strtolower($resource->file_type ?? '');
    $ext = strtolower(pathinfo($resource->file_path ?? '', PATHINFO_EXTENSION));
    $isVideo = str_starts_with($mime, 'video/') || in_array($ext, ['mp4','webm','mov','avi','mkv','m4v']);
    $isImage = str_starts_with($mime, 'image/') || in_array($ext, ['jpg','jpeg','png','gif','webp','bmp','svg']);
    $isPdf = $mime === 'application/pdf' || $ext === 'pdf';
    $isOffice = in_array($ext, ['doc','docx','xls','xlsx','ppt','pptx']) || str_contains($mime, 'word') || str_contains($mime, 'excel') || str_contains($mime, 'spreadsheet') || str_contains($mime, 'powerpoint') || str_contains($mime, 'presentation');
    $fileUrl = route('library.file', $resource);
    $signedUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute('library.file.signed', now()->addMinutes(30), ['resource' => $resource->id]);
    $officePdfUrl = route('library.file.pdf', $resource);
    $role = auth()->user()->role ?? 'student';
    $backRoute = match($role) {
        'teacher' => route('teacher.resources.index'),
        'admin' => route('admin.library.index'),
        'superadmin' => route('superadmin.library.index'),
        default => route('student.library.index'),
    };
    $levelLabel = match($resource->target_school_level) {
        'primary_international' => 'Primary (International)',
        'secondary_international' => 'Secondary (International)',
        'primary' => 'Primary',
        'secondary' => 'Secondary',
        'tertiary' => 'Tertiary',
        'international' => 'International',
        'all' => 'All levels',
        default => $resource->target_school_level ? ucfirst($resource->target_school_level) : null,
    };
@endphp
<x-app-layout :full-width="true">
    <div class="flex flex-col" style="height:calc(100vh - 4rem);">
        <div class="flex items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-2 dark:border-neutral-800 dark:bg-neutral-900 shrink-0">
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $resource->title }}</p>
                <p class="truncate text-xs text-slate-500">Full page preview</p>
            </div>
            <a href="{{ $backRoute }}" class="btn btn-secondary btn-sm shrink-0"><i class="fas fa-arrow-left"></i> Back to library</a>
        </div>

        <div class="relative min-h-0 flex-1 bg-slate-100 dark:bg-neutral-950 overflow-hidden">
            <div class="h-full w-full">
                @if($isVideo)
                    <video controls autoplay preload="metadata" class="h-full w-full bg-black"><source src="{{ $fileUrl }}" type="{{ $mime ?: 'video/mp4' }}"></video>
                @elseif($isImage)
                    <div class="flex h-full w-full items-center justify-center bg-slate-50 dark:bg-neutral-900"><img src="{{ $fileUrl }}" alt="{{ $resource->title }}" class="max-h-full w-full object-contain"></div>
                @elseif($isPdf)
                    <iframe src="{{ $fileUrl }}#toolbar=1" class="h-full w-full border-0 bg-white" title="{{ $resource->title }}"></iframe>
                @elseif($isOffice)
                    <div class="relative h-full w-full">
                        <div id="office-loading" class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-white dark:bg-neutral-900">
                            <i class="fas fa-spinner fa-spin text-2xl text-slate-400"></i>
                            <p class="text-sm font-medium text-slate-500 dark:text-neutral-400">Preparing document preview?</p>
                        </div>
                        <iframe src="{{ $officePdfUrl }}#toolbar=1&navpanes=0" onload="this.previousElementSibling && this.previousElementSibling.remove()" class="h-full w-full border-0 bg-white" title="{{ $resource->title }}" allowfullscreen></iframe>
                    </div>
                @else
                    <iframe src="{{ $fileUrl }}" class="h-full w-full border-0 bg-white" title="{{ $resource->title }}"></iframe>
                @endif
            </div>

            <button id="resource-details-fab" type="button" onclick="toggleResourceDetails(true)" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 inline-flex items-center gap-2 rounded-full bg-slate-900/90 px-3 py-2 text-xs font-semibold text-white shadow-lg backdrop-blur hover:bg-slate-800 dark:bg-white/90 dark:text-neutral-900 dark:hover:bg-white opacity-0 pointer-events-none" aria-label="Show resource details">
                <i class="fas fa-circle-info"></i><span class="hidden sm:inline">Details</span>
            </button>

            <aside id="resource-details-panel" class="absolute right-3 top-3 bottom-3 z-30 w-[min(22rem,calc(100vw-1.5rem))] translate-x-0 opacity-100 transition-all duration-200 ease-out">
                <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white/95 shadow-2xl backdrop-blur dark:border-neutral-700 dark:bg-neutral-900/95">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3 dark:border-neutral-700">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Resource details</p>
                            <p class="truncate text-[11px] text-slate-500">{{ $resource->title }}</p>
                        </div>
                        <button type="button" onclick="toggleResourceDetails(false)" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-100 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800" aria-label="Minimize details">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                    <div class="flex-1 overflow-y-auto p-4 space-y-5">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">About this resource</p>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-neutral-300">{{ $resource->description ?: 'No description provided.' }}</p>
                        </div>
                        <div class="border-t border-slate-100 pt-4 dark:border-neutral-800">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Details</p>
                            <dl class="space-y-3 text-sm">
                                <div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Category</dt><dd class="font-semibold text-slate-900 dark:text-white text-right">{{ $resource->category ?: '?' }}</dd></div>
                                <div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Source</dt><dd><span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $resource->is_global ? 'bg-violet-100 text-violet-700 dark:bg-violet-500/20 dark:text-violet-300' : 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300' }}">{{ $resource->is_global ? 'Super Admin' : 'School' }}</span></dd></div>
                                @if($levelLabel)<div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Level</dt><dd class="font-semibold text-slate-900 dark:text-white text-right">{{ $levelLabel }}</dd></div>@endif
                                @if($resource->file_type)<div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Type</dt><dd class="font-semibold text-slate-900 dark:text-white text-right break-all">{{ $resource->file_type }}</dd></div>@endif
                                <div class="flex items-center justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Uploaded by</dt><dd class="font-semibold text-slate-900 dark:text-white text-right">{{ $resource->uploader->name ?? '?' }}</dd></div>
                            </dl>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script>
        function toggleResourceDetails(show) {
            var panel = document.getElementById('resource-details-panel');
            var fab = document.getElementById('resource-details-fab');
            if (!panel || !fab) return;
            if (show) {
                panel.classList.remove('translate-x-[120%]', 'opacity-0', 'pointer-events-none');
                panel.classList.add('translate-x-0', 'opacity-100');
                fab.classList.add('opacity-0', 'pointer-events-none');
            } else {
                panel.classList.add('translate-x-[120%]', 'opacity-0', 'pointer-events-none');
                panel.classList.remove('translate-x-0', 'opacity-100');
                fab.classList.remove('opacity-0', 'pointer-events-none');
            }
        }
    </script>
</x-app-layout>
