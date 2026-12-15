@php
    $graded = $submissions->whereNotNull('grade')->count();
    $average = $submissions->whereNotNull('grade')->avg('grade');
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$assignment->title"
        subtitle="Review and grade assignment results for students."
        icon="fa-inbox"
        eyebrow="Teaching workspace"
    >
        <form method="POST" action="{{ route('teacher.assignments.toggle-submissions', $assignment) }}">
            @csrf
            <x-ui.button as="submit" :variant="$assignment->submissions_closed ? 'primary' : 'secondary'" :icon="$assignment->submissions_closed ? 'fa-lock-open' : 'fa-lock'" size="sm">
                {{ $assignment->submissions_closed ? 'Reopen submissions' : 'Close submissions' }}
            </x-ui.button>
        </form>
        <x-ui.button :href="route('teacher.assignments.edit', $assignment)" variant="secondary" icon="fa-pen" size="sm">Edit assignment</x-ui.button>
        <x-ui.button :href="route('teacher.assignments.index')" variant="ghost" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>

    @if ($assignment->submissions_closed)
        <x-ui.alert tone="warning" class="mb-6" icon="fa-lock">Submissions are closed. Students cannot submit new work unless you reopen submissions.</x-ui.alert>
    @elseif ($assignment->due_date && $assignment->due_date->isPast())
        <x-ui.alert tone="warning" class="mb-6" icon="fa-clock">This assignment is past due. Students cannot submit unless you extend the due date.</x-ui.alert>
    @endif

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Students" :value="$students->count()" icon="fa-users" tone="accent" />
        <x-ui.stat label="Graded" :value="$graded" icon="fa-check-double" tone="emerald" />
        <x-ui.stat label="Average grade" :value="$average !== null ? number_format($average, 1).'%' : '?'" icon="fa-ranking-star" tone="violet" />
    </div>

    <x-ui.card title="Assignment grades" :subtitle="$students->count().' students'" icon="fa-inbox" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Submitted file</th>
                        <th>Grade</th>
                        <th class="text-right">Grade &amp; feedback</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        @php $submission = $submissions->get($student->id); @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <x-ui.avatar :name="$student->name" size="sm" />
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $student->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $submission?->submitted_at ? 'Submitted '.optional($submission->submitted_at)->format('M d, Y H:i') : 'Not submitted' }}</p>
                                        @php $attempt = ($attempts ?? collect())->get($student->id); @endphp
                                        @if ($attempt && $attempt->responses->count())
                                            <details class="mt-1">
                                                <summary class="cursor-pointer text-[11px] font-semibold accent-text">View answers</summary>
                                                <div class="mt-2 space-y-2 rounded-lg border border-slate-200 bg-slate-50 p-2 dark:border-neutral-700 dark:bg-neutral-800/50">
                                                    @foreach($attempt->responses as $resp)
                                                        @php $q = $resp->question; @endphp
                                                        <div class="text-[11px]">
                                                            <p class="font-semibold text-slate-700 dark:text-neutral-200">{{ $q?->question }}</p>
                                                            @if(($q?->type ?? 'objective') === 'text')
                                                                <p class="mt-0.5 whitespace-pre-wrap text-slate-600 dark:text-neutral-300">{{ $resp->answer_text ?: '?' }}</p>
                                                                <p class="text-amber-600">Typed answer ? {{ $attempt->status === 'graded' ? 'Awarded '.rtrim(rtrim(number_format((float)$resp->points_awarded,2),'0'),'.').' pt' : 'Pending review' }}</p>
                                                            @else
                                                                <p class="text-slate-600 dark:text-neutral-300">Answer: {{ $resp->option?->label ? $resp->option->label.'. '.$resp->option->option_text : '?' }} @if($resp->is_correct)<span class="text-emerald-600 font-semibold">(Correct)</span>@else<span class="text-rose-600 font-semibold">(Incorrect)</span>@endif</p>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </details>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php $files = $submission?->fileRecords() ?? []; @endphp
                                @if (count($files) > 0)
                                    <div class="space-y-1.5">
                                        @foreach ($files as $fi => $sf)
                                            @php $ext = pathinfo($sf['path'], PATHINFO_EXTENSION); @endphp
                                            <div class="flex items-center gap-2">
                                                <span class="max-w-[10rem] truncate text-[11px] font-medium text-slate-600 dark:text-neutral-300" title="{{ $sf['original_name'] }}">{{ $sf['original_name'] }}</span>
                                                <a href="{{ route('submissions.view', [$submission, 'i' => $fi]) }}" target="_blank" class="text-[11px] font-semibold accent-text hover:underline" onclick="var _f=window.openSubmissionViewer;if(typeof _f==='function'){event.preventDefault();try{_f(@js(route('submissions.view', [$submission, 'i' => $fi])), @js(route('submissions.download', [$submission, 'i' => $fi])), @js($ext), @js($sf['original_name']));}catch(_e){window.open(this.href,'_blank');}}">View</a>
                                                <a href="{{ route('submissions.download', [$submission, 'i' => $fi]) }}" class="text-[11px] font-semibold text-slate-500 hover:underline">Download</a>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">?</span>
                                @endif
                            </td>
                            <td>
                                @if ($submission?->grade !== null)
                                    <x-ui.badge :tone="$submission->grade >= 50 ? 'success' : 'danger'">{{ rtrim(rtrim(number_format((float)$submission->grade, 2), '0'), '.') }}%</x-ui.badge>
                                @else
                                    <x-ui.badge tone="warning" dot>Ungraded</x-ui.badge>
                                @endif
                            </td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('teacher.assignments.grades.store', $assignment) }}" class="flex flex-wrap items-center justify-end gap-2">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                    <input name="grade" type="number" min="0" max="100" step="0.01" value="{{ $submission?->grade }}" placeholder="Grade"
                                           class="field-input !w-24 !py-2 text-sm">
                                    <input name="feedback" value="{{ $submission?->feedback }}" placeholder="Feedback"
                                           class="field-input !w-56 !py-2 text-sm">
                                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-ui.empty-state icon="fa-inbox" title="No students found" message="Students in this assignment's course/class will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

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
