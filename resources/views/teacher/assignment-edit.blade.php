<x-app-layout>
    <x-ui.page-header
        :title="'Edit '.$assignment->title"
        subtitle="Update the assignment details or replace its attachment."
        icon="fa-pen-to-square"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.assignments.submissions', $assignment)" variant="secondary" icon="fa-inbox" size="sm">Submissions</x-ui.button>
        <x-ui.button :href="route('teacher.assignments.index')" variant="ghost" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Assignment details" icon="fa-file-pen">
                <form method="POST" action="{{ route('teacher.assignments.update', $assignment) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.input name="title" label="Title" :value="$assignment->title" required />
                    <div class="space-y-4 rounded-xl border border-slate-200 p-4 dark:border-neutral-700">
                        <x-ui.textarea name="description" label="Instructions" :value="$assignment->description" :rows="5" />
                        <div>
                            <label for="file" class="field-label">Instruction file <span class="font-normal text-slate-400">(optional)</span></label>
                            <input id="file" name="files[]" type="file" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.zip" class="field-input !py-2 text-sm">
                            @php $instructionFiles = $assignment->fileRecords(); @endphp
                            @if (count($instructionFiles) > 0)
                                <div class="mt-2 space-y-2">
                                    @foreach ($instructionFiles as $fi => $af)
                                        @php $instructionExt = pathinfo($af['path'], PATHINFO_EXTENSION); $instructionName = $af['original_name']; @endphp
                                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 dark:border-neutral-700 dark:bg-neutral-800/50">
                                            <p class="min-w-0 truncate text-xs font-semibold text-slate-700 dark:text-neutral-200" title="{{ $instructionName }}">{{ $instructionName }}</p>
                                            <div class="flex items-center gap-3">
                                                <a href="{{ route('assignments.instruction.view', [$assignment, 'i' => $fi]) }}" target="_blank" class="text-xs font-semibold accent-text hover:underline" onclick="var _f=window.openSubmissionViewer;if(typeof _f==='function'){event.preventDefault();try{_f(@js(route('assignments.instruction.view', [$assignment, 'i' => $fi])), @js(route('assignments.instruction.download', [$assignment, 'i' => $fi])), @js($instructionExt), @js($instructionName));}catch(_e){window.open(this.href,'_blank');}}"><i class="fas fa-eye mr-1"></i>View</a>
                                                <a href="{{ route('assignments.instruction.download', [$assignment, 'i' => $fi]) }}" class="text-xs font-semibold text-slate-500 hover:underline"><i class="fas fa-download mr-1"></i>Download</a>
                                                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">
                                                    <input type="checkbox" name="remove_files[]" value="{{ $af['path'] }}" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                                    Remove
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @error('file')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <x-ui.input name="due_date" type="date" label="Due date" :value="optional($assignment->due_date)->format('Y-m-d')" required />

                    <div class="border-t border-slate-100 pt-5 dark:border-neutral-800">
                        @include('teacher.partials.question-builder', ['questions' => $assignment->assessmentQuestions, 'name' => 'questions', 'locked' => $assignment->assessmentAttempts()->exists()])
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('teacher.assignments.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Assignment snapshot" icon="fa-circle-info">
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Course</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $assignment->course->name ?? 'N/A' }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Submissions</span>
                    <x-ui.badge tone="accent">{{ $assignment->submissions()->count() }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Due</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ optional($assignment->due_date)->format('M d, Y') }}</span>
                </div>
            </div>
        </x-ui.card>
    </div>
    <div id="submission-viewer" class="fixed top-16 bottom-0 left-0 right-0 lg:left-72 z-[80] hidden bg-slate-950/95">
        <div class="flex h-full w-full flex-col">
            <div class="flex items-center justify-between gap-3 border-b border-slate-700/60 bg-slate-900/95 px-4 py-3 text-white backdrop-blur">
                <div class="min-w-0">
                    <p id="submission-viewer-title" class="truncate text-sm font-semibold">File preview</p>
                    <p id="submission-viewer-sub" class="truncate text-[11px] text-slate-300">Previewing attachment</p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <a id="submission-viewer-download" href="#" class="inline-flex items-center gap-2 rounded-lg border border-slate-600 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-800" download><i class="fas fa-download"></i><span class="hidden sm:inline">Download</span></a>
                    <button type="button" class="inline-flex items-center gap-2 rounded-lg bg-rose-600 px-3 py-2 text-sm font-semibold text-white hover:bg-rose-700" onclick="window.closeSubmissionViewer()"><i class="fas fa-xmark"></i><span>Exit</span></button>
                </div>
            </div>
            <div id="submission-viewer-body" class="flex-1 overflow-hidden bg-slate-100 dark:bg-neutral-950"></div>
        </div>
    </div>

    <script>
        (function(){
            var __sv=document.getElementById('submission-viewer'); if(__sv&&__sv.parentElement!==document.body){document.body.appendChild(__sv);}
            function extOf(name, url){ const s=(name||url||'').split('?')[0].split('#')[0]; const p=s.split('.'); return p.length>1 ? p.pop().toLowerCase() : ''; }
            function safeName(name, url){ if(name) return name; try { return decodeURIComponent((url||'').split('/').pop().split('?')[0]) || 'file'; } catch(e){ return 'file'; } }
            function openSubmissionViewer(viewUrl, downloadUrl, ext, name) {
                ext = (ext || extOf(name, viewUrl)).toLowerCase();
                name = safeName(name, viewUrl);
                const modal = document.getElementById('submission-viewer');
                const body = document.getElementById('submission-viewer-body');
                const dl = document.getElementById('submission-viewer-download');
                const title = document.getElementById('submission-viewer-title');
                const sub = document.getElementById('submission-viewer-sub');
                dl.href = downloadUrl || viewUrl;
                dl.setAttribute('download', name);
                title.textContent = name;
                sub.textContent = ext ? ext.toUpperCase() + ' file' : 'File preview';
                let html = '';
                if (['pdf','doc','docx','xls','xlsx','ppt','pptx'].includes(ext)) {
                    html = '<iframe src="'+viewUrl+'#toolbar=1&navpanes=0" class="h-full w-full border-0 bg-white" title="PDF preview"></iframe>';
                } else if (['jpg','jpeg','png','gif','webp','bmp','svg'].includes(ext)) {
                    html = '<div class="flex h-full w-full items-center justify-center overflow-auto p-4"><img src="'+viewUrl+'" alt="'+name.replace(/"/g,'&quot;')+'" class="max-h-full max-w-full rounded-lg shadow-2xl"></div>';
                } else if (['txt','csv','json','xml','md'].includes(ext)) {
                    html = '<iframe src="'+viewUrl+'" class="h-full w-full border-0 bg-white" title="File preview"></iframe>';
                } else if (['doc','docx','xls','xlsx','ppt','pptx'].includes(ext)) {
                    const absolute = new URL(viewUrl, window.location.origin).href;
                    const isLocal = /localhost|127\.0\.0\.1|0\.0\.0\.0/.test(absolute);
                    if (isLocal) {
                        html = '<div class="flex h-full w-full flex-col items-center justify-center gap-5 p-6 text-center text-white"><div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white/10 text-3xl"><i class="fas fa-file-lines"></i></div><div><p class="text-lg font-semibold">Preview not available on local server</p><p class="mt-1 max-w-lg text-sm text-slate-300">Word, Excel, and PowerPoint online preview needs a public URL. The file is still available to download.</p></div><a href="'+(downloadUrl||viewUrl)+'" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 hover:bg-slate-100"><i class="fas fa-download"></i>Download file</a></div>';
                    } else {
                        const officeUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(absolute);
                        html = '<iframe src="'+officeUrl+'" class="h-full w-full border-0 bg-white" title="Office preview"></iframe>';
                    }
                } else {
                    html = '<div class="flex h-full w-full flex-col items-center justify-center gap-5 p-6 text-center text-white"><div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white/10 text-3xl"><i class="fas fa-file"></i></div><div><p class="text-lg font-semibold">Preview not available for this file type</p><p class="mt-1 text-sm text-slate-300">You can download the file to open it.</p></div><a href="'+(downloadUrl||viewUrl)+'" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 hover:bg-slate-100"><i class="fas fa-download"></i>Download file</a></div>';
                }
                body.innerHTML = html;
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
            function closeSubmissionViewer(){
                const modal = document.getElementById('submission-viewer');
                const body = document.getElementById('submission-viewer-body');
                if (body) body.innerHTML = '';
                if (modal) modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
            window.openSubmissionViewer = openSubmissionViewer;
            window.closeSubmissionViewer = closeSubmissionViewer;
            document.addEventListener('keydown', function(e){ if(e.key === 'Escape') closeSubmissionViewer(); });
        })();
    </script>
</x-app-layout>
