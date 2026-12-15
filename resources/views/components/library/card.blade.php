@props(['resource', 'href', 'showActions' => false])
@php
    $mime = strtolower($resource->file_type ?? '');
    $ext = strtolower(pathinfo($resource->file_path ?? '', PATHINFO_EXTENSION));
    $isVideo = str_starts_with($mime, 'video/') || in_array($ext, ['mp4','webm','mov','avi','mkv','m4v']);
    $isImage = str_starts_with($mime, 'image/') || in_array($ext, ['jpg','jpeg','png','gif','webp','bmp','svg']);
    $isPdf = $mime === 'application/pdf' || $ext === 'pdf';
    $isOffice = in_array($ext, ['doc','docx','xls','xlsx','ppt','pptx']) || str_contains($mime, 'word') || str_contains($mime, 'excel') || str_contains($mime, 'spreadsheet') || str_contains($mime, 'powerpoint') || str_contains($mime, 'presentation');
    $isBook = $isPdf || $isOffice;
    $fileUrl = $resource->file_path ? route('library.file', $resource) : null;
    $typeLabel = $isVideo ? 'Video' : ($isImage ? 'Image' : ($isPdf ? 'PDF' : ($ext ? strtoupper($ext) : 'File')));
    $coverTone = $isVideo ? 'from-rose-500 to-orange-500' : ($isImage ? 'from-emerald-500 to-teal-500' : ($isPdf ? 'from-sky-500 to-indigo-600' : ($isOffice ? 'from-violet-500 to-fuchsia-600' : 'from-slate-500 to-slate-700')));
    $icon = $isVideo ? 'fa-film' : ($isImage ? 'fa-image' : ($isPdf ? 'fa-file-pdf' : (in_array($ext,['doc','docx']) ? 'fa-file-word' : (in_array($ext,['xls','xlsx']) ? 'fa-file-excel' : (in_array($ext,['ppt','pptx']) ? 'fa-file-powerpoint' : 'fa-file-lines')))));
@endphp

<div class="group relative flex flex-col rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-neutral-800 dark:bg-neutral-900 overflow-hidden">
    <a href="{{ $href }}" class="block">
        <div class="relative aspect-[3/4] overflow-hidden bg-slate-100 dark:bg-neutral-800" data-cover-root data-type="{{ $isVideo ? 'video' : ($isImage ? 'image' : ($isPdf ? 'pdf' : ($isOffice ? 'office' : 'file'))) }}" data-src="{{ $fileUrl }}" data-title="{{ e($resource->title) }}">
            @if ($isImage && $fileUrl)
                <img src="{{ $fileUrl }}" alt="{{ $resource->title }}" class="h-full w-full object-cover" loading="lazy">
            @elseif ($isVideo && $fileUrl)
                <video src="{{ $fileUrl }}#t=0.1" preload="metadata" muted playsinline class="h-full w-full object-cover"></video>
                <div class="absolute inset-0 flex items-center justify-center bg-black/20"><span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 text-slate-900 shadow"><i class="fas fa-play ml-0.5"></i></span></div>
            @elseif (($isPdf || $isOffice) && $fileUrl)
                <canvas class="doc-cover-canvas h-full w-full object-cover"></canvas>
                <div class="cover-fallback absolute inset-0 bg-gradient-to-br {{ $coverTone }}"></div>
                <div class="cover-fallback absolute inset-y-0 left-0 w-3 bg-black/15"></div>
                <div class="cover-fallback absolute inset-0 flex flex-col justify-between p-5 text-white">
                    <div class="flex items-start justify-between gap-2">
                        <span class="rounded-md bg-white/20 px-2 py-1 text-[10px] font-bold uppercase tracking-wider">{{ $typeLabel }}</span>
                        <i class="fas {{ $icon }} text-lg opacity-80"></i>
                    </div>
                    <div>
                        <p class="line-clamp-4 font-display text-lg font-extrabold leading-snug">{{ $resource->title }}</p>
                        <p class="mt-2 line-clamp-1 text-xs opacity-80">{{ $resource->category ?: 'Library resource' }}</p>
                    </div>
                    <div class="flex items-center justify-between text-[10px] uppercase tracking-wider opacity-75">
                        <span>{{ $resource->is_global ? 'Global' : 'School' }}</span>
                        <span>{{ $ext ? strtoupper($ext) : 'FILE' }}</span>
                    </div>
                </div>
            @else
                <div class="absolute inset-0 bg-gradient-to-br {{ $coverTone }}"></div>
                <div class="absolute inset-y-0 left-0 w-3 bg-black/15"></div>
                <div class="absolute inset-0 flex flex-col justify-between p-5 text-white">
                    <div class="flex items-start justify-between gap-2">
                        <span class="rounded-md bg-white/20 px-2 py-1 text-[10px] font-bold uppercase tracking-wider">{{ $typeLabel }}</span>
                        <i class="fas {{ $icon }} text-lg opacity-80"></i>
                    </div>
                    <div>
                        <p class="line-clamp-4 font-display text-lg font-extrabold leading-snug">{{ $resource->title }}</p>
                        <p class="mt-2 line-clamp-1 text-xs opacity-80">{{ $resource->category ?: 'Library resource' }}</p>
                    </div>
                    <div class="flex items-center justify-between text-[10px] uppercase tracking-wider opacity-75">
                        <span>{{ $resource->is_global ? 'Global' : 'School' }}</span>
                        <span>{{ $ext ? strtoupper($ext) : 'FILE' }}</span>
                    </div>
                </div>
            @endif
            <div class="absolute top-2 right-2 flex gap-1">
                <span class="rounded-md bg-black/55 px-2 py-1 text-[10px] font-semibold text-white backdrop-blur">{{ $typeLabel }}</span>
            </div>
        </div>
    </a>
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-2">
            <p class="accent-text text-[10px] font-bold uppercase tracking-[0.12em]">{{ $resource->category ?: 'Resource' }}</p>
            <x-ui.badge :tone="$resource->is_global ? 'violet' : 'accent'" size="sm">{{ $resource->is_global ? 'Global' : 'School' }}</x-ui.badge>
        </div>
        <a href="{{ $href }}" class="mt-1 font-display text-base font-bold text-slate-900 dark:text-white line-clamp-2 hover:underline">{{ $resource->title }}</a>
        <p class="mt-1 text-xs text-slate-500 dark:text-neutral-400 line-clamp-2">{{ $resource->description ?: 'No description provided.' }}</p>
        <div class="mt-auto pt-3 flex items-center justify-between text-xs text-slate-400">
            <span class="truncate">{{ $resource->uploader->name ?? '?' }}</span>
            <a href="{{ $href }}" class="font-semibold accent-text shrink-0">Open <i class="fas fa-arrow-right text-[10px]"></i></a>
        </div>
        @if($showActions)
            <div class="mt-3 flex gap-2 border-t border-slate-100 pt-3 dark:border-neutral-800">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>
