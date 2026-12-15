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
    <x-ui.page-header :title="$resource->title" subtitle="Global library resource" icon="fa-book-bookmark" eyebrow="Superadmin">
        <x-ui.button :href="route('superadmin.library.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>
    <x-ui.card title="Resource viewer" icon="fa-eye">
        @if ($fileUrl)
            <div class="mb-3 flex flex-wrap gap-2"><a href="{{ route('library.file.view', $resource) }}" class="btn btn-primary btn-sm"><i class="fas fa-up-right-from-square"></i> Open full page</a></div>
            @if ($isVideo)
                <video id="resourceVideo" controls class="w-full rounded-xl bg-black min-h-[75vh]"><source src="{{ $fileUrl }}" type="{{ $mime ?: 'video/mp4' }}"></video>
            @elseif ($isImage)
                <div id="resourceViewerFrame" class="flex items-center justify-center bg-slate-50 dark:bg-neutral-900 rounded-xl border border-slate-200 dark:border-neutral-700"><img src="{{ $fileUrl }}" alt="{{ $resource->title }}" class="min-h-[75vh] w-full object-contain rounded-xl"></div>
            @elseif ($isPdf)
                <iframe id="resourceViewerFrame" src="{{ $fileUrl }}#toolbar=0" class="min-h-[75vh] w-full rounded-xl border border-slate-200 dark:border-neutral-700 bg-white"></iframe>
            @elseif ($isOffice)
                <iframe id="resourceViewerFrame" src="{{ $officePdfUrl }}#toolbar=1&navpanes=0" class="min-h-[75vh] w-full rounded-xl border border-slate-200 dark:border-neutral-700 bg-white"></iframe>
            @else
                <iframe id="resourceViewerFrame" src="{{ $fileUrl }}" class="min-h-[70vh] w-full rounded-xl border border-slate-200 dark:border-neutral-700 bg-white"></iframe>
            @endif
        @else
            <x-ui.empty-state icon="fa-file-circle-xmark" title="No file" message="No file attached." />
        @endif
    </x-ui.card>
</x-app-layout>
