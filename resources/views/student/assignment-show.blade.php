@php
    $isGraded = $submission && $submission->grade !== null;
    $isSubmitted = $submission && in_array($submission->status, ['submitted', 'graded']);
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$assignment->title"
        :subtitle="($assignment->course->name ?? 'Course').' · Due '.(optional($assignment->due_date)->format('M d, Y') ?? 'no date')"
        icon="fa-file-pen"
        eyebrow="Student workspace"
    >
        <x-ui.button :href="route('student.assignments.index')" variant="secondary" icon="fa-arrow-left" size="sm">All assignments</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="Instructions" icon="fa-circle-info">
                <div class="prose-sm max-w-none whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                    {{ $assignment->description ?: 'No instructions provided.' }}
                </div>
                @if ($assignment->file_path)
                    @php
                        $instructionExt = pathinfo($assignment->file_path, PATHINFO_EXTENSION);
                        $instructionName = 'instruction-'.\Illuminate\Support\Str::slug($assignment->title ?? 'assignment', '-').'-'.optional($assignment->created_at)->format('Y-m-d').($instructionExt ? '.'.$instructionExt : '');
                    @endphp
                    <div class="mt-4 border-t border-slate-100 pt-4 dark:border-neutral-800">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Instruction attachment</p>
                        <p class="mt-1 truncate text-sm font-semibold text-slate-900 dark:text-white" title="{{ $instructionName }}">{{ $instructionName }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <a href="{{ route('assignments.instruction.view', $assignment) }}" target="_blank" class="btn btn-secondary btn-sm" onclick="var _f=window.openSubmissionViewer;if(typeof _f==='function'){event.preventDefault();try{_f(@js(route('assignments.instruction.view', $assignment)), @js(route('assignments.instruction.download', $assignment)), @js($instructionExt));}catch(_e){window.open(this.href,'_blank');}}"><i class="fas fa-eye mr-1"></i>View</a>
                            <a href="{{ route('assignments.instruction.download', $assignment) }}" class="btn btn-primary btn-sm"><i class="fas fa-download mr-1"></i>Download</a>
                        </div>
                    </div>
                @endif
            </x-ui.card>

            <x-ui.card title="Your submission" icon="fa-paper-plane">
                @if ($isGraded)
                    <div class="mb-5 flex items-center justify-between gap-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 dark:border-emerald-500/30 dark:bg-emerald-500/10">
                        <div>
                            <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-200">Graded</p>
                            @if ($submission->feedback)
                                <p class="mt-0.5 text-xs text-emerald-700 dark:text-emerald-300">{{ $submission->feedback }}</p>
                            @endif
                        </div>
                        <span class="font-display text-3xl font-extrabold text-emerald-700 dark:text-emerald-300">{{ rtrim(rtrim(number_format((float)$submission->grade, 2), '0'), '.') }}%</span>
                    </div>
                @elseif ($isSubmitted)
                    <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-800 dark:border-sky-500/30 dark:bg-sky-500/10 dark:text-sky-200">
                        <i class="fas fa-circle-check"></i> Submitted on {{ optional($submission->submitted_at)->format('M d, Y H:i') }}
                    </div>
                @endif

                @if ($submission && count($submission->fileRecords()) > 0)
                    <div class="mb-5 rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-neutral-700 dark:bg-neutral-800/50">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Submitted files</p>
                        <div class="mt-2 space-y-2">
                            @foreach ($submission->fileRecords() as $fi => $sf)
                                @php $ext = pathinfo($sf['path'], PATHINFO_EXTENSION); @endphp
                                <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 dark:border-neutral-700 dark:bg-neutral-900">
                                    <p class="min-w-0 truncate text-sm font-semibold text-slate-900 dark:text-white" title="{{ $sf['original_name'] }}">{{ $sf['original_name'] }}</p>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('submissions.view', [$submission, 'i' => $fi]) }}" target="_blank" class="btn btn-secondary btn-sm" onclick="var _f=window.openSubmissionViewer;if(typeof _f==='function'){event.preventDefault();try{_f(@js(route('submissions.view', [$submission, 'i' => $fi])), @js(route('submissions.download', [$submission, 'i' => $fi])), @js($ext), @js($sf['original_name']));}catch(_e){window.open(this.href,'_blank');}}"><i class="fas fa-eye mr-1"></i>View</a>
                                        <a href="{{ route('submissions.download', [$submission, 'i' => $fi]) }}" class="btn btn-primary btn-sm"><i class="fas fa-download mr-1"></i>Download</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-2 text-[11px] text-slate-500">Submitted {{ optional($submission->submitted_at)->format('M d, Y H:i') ?? '?' }}</p>
                    </div>
                @endif

                @if ($assignment->acceptsSubmissions())
                    <form method="POST" action="{{ route('student.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label for="file" class="field-label">Upload file</label>
                            <input id="file" name="files[]" type="file" multiple class="field-input !py-2 text-sm">
                            @error('file')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex flex-wrap items-center justify-end gap-2">
                            <x-ui.button type="submit" variant="primary" icon="fa-paper-plane">
                                {{ $isSubmitted ? 'Resubmit' : 'Submit assignment' }}
                            </x-ui.button>
                        </div>
                    </form>
                    @if ($submission && ($submission->file_path || $submission->submitted_at))
                        <form method="POST" action="{{ route('student.assignments.submission.remove', $assignment) }}" class="mt-3 flex justify-end" onsubmit="return confirm('Remove your submitted file and clear this submission?');">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="ghost" icon="fa-trash" class="text-rose-600 hover:text-rose-700 dark:text-rose-400">Remove submission</x-ui.button>
                        </form>
                    @endif
                @else
                    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
                        <i class="fas fa-lock mr-1.5"></i>
                        {{ $assignment->submissions_closed ? 'Submissions are closed by your teacher.' : 'This assignment is past its due date and no longer accepts submissions.' }}
                    </div>
                @endif
            </x-ui.card>

            @if (isset($questions) && $questions->count() > 0)
                <x-ui.card title="Assessment questions" icon="fa-list-check" subtitle="Answer all questions. Objective questions are auto-graded; typed answers are reviewed by your teacher.">
                    @php $attemptDone = isset($attempt) && in_array($attempt->status, ['submitted','graded']); @endphp
                    @if ($attemptDone)
                        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                            Score: <strong>{{ $attempt->score }}</strong> / {{ $attempt->total_points }} ({{ $attempt->total_points > 0 ? round(($attempt->score/$attempt->total_points)*100,1) : 0 }}%)
                        </div>
                    @endif
                    <form method="POST" action="{{ route('student.assignments.attempt.submit', $assignment) }}" class="space-y-4">
                        @csrf
                        @foreach ($questions as $qi => $q)
                            @php
                                $resp = $attemptDone ? $attempt->responses->firstWhere('question_id', $q->id) : null;
                                $selected = $resp?->option_id;
                                $isText = ($q->type ?? 'objective') === 'text';
                            @endphp
                            <div class="rounded-xl border border-slate-200 p-4 dark:border-neutral-700">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $qi+1 }}. {{ $q->question }} <span class="text-xs font-normal text-slate-400">({{ rtrim(rtrim(number_format((float)$q->points,2),'0'),'.') }} pt{{ $isText ? ' ? Typed answer' : '' }})</span></p>
                                @if ($isText)
                                    <div class="mt-3">
                                        <textarea name="text_answers[{{ $q->id }}]" rows="4" class="field-input text-sm" placeholder="Type your answer here..." {{ $attemptDone || ! $assignment->acceptsSubmissions() ? 'disabled' : '' }}>{{ $resp?->answer_text }}</textarea>
                                        @if ($attemptDone)
                                            <p class="mt-2 text-xs {{ $attempt->status === 'graded' ? 'text-emerald-600' : 'text-amber-600' }}">{{ $attempt->status === 'graded' ? 'Points awarded: '.rtrim(rtrim(number_format((float)($resp->points_awarded ?? 0),2),'0'),'.') : 'Pending teacher review' }}</p>
                                        @endif
                                    </div>
                                @else
                                    <div class="mt-3 space-y-2">
                                        @foreach ($q->options as $opt)
                                            @php $isSel = (int)$selected === (int)$opt->id; $isCor = (bool)$opt->is_correct; @endphp
                                            <label class="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm {{ $attemptDone ? ($isCor ? 'border-emerald-300 bg-emerald-50 dark:border-emerald-500/30 dark:bg-emerald-500/10' : ($isSel ? 'border-rose-300 bg-rose-50 dark:border-rose-500/30 dark:bg-rose-500/10' : 'border-slate-200 dark:border-neutral-700')) : 'border-slate-200 dark:border-neutral-700' }}">
                                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt->id }}" {{ $isSel ? 'checked' : '' }} {{ $attemptDone || ! $assignment->acceptsSubmissions() ? 'disabled' : '' }}>
                                                <span class="font-semibold text-slate-500">{{ $opt->label }}.</span>
                                                <span class="text-slate-700 dark:text-neutral-200">{{ $opt->option_text }}</span>
                                                @if ($attemptDone && $isCor)
                                                    <span class="ml-auto text-xs font-semibold text-emerald-600">Correct</span>
                                                @elseif ($attemptDone && $isSel && ! $isCor)
                                                    <span class="ml-auto text-xs font-semibold text-rose-600">Your answer</span>
                                                @endif
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        @if (! $attemptDone && $assignment->acceptsSubmissions())
                            <div class="flex justify-end">
                                <x-ui.button type="submit" variant="primary" icon="fa-paper-plane">Submit answers</x-ui.button>
                            </div>
                        @elseif ($attemptDone)
                            <p class="text-xs text-slate-500">{{ $attempt->status === 'submitted' ? 'Answers submitted. Typed answers are pending teacher review. You cannot redo this assessment.' : 'Answers submitted. You cannot redo this assessment.' }}</p>
                        @endif
                    </form>
                </x-ui.card>
            @endif
        </div>

        <x-ui.card title="Assignment details" icon="fa-circle-info">
            <dl class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Course</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">{{ $assignment->course->name ?? 'N/A' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Due date</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">{{ optional($assignment->due_date)->format('M d, Y') ?? '—' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Status</dt>
                    <dd>
                        @if ($isGraded)
                            <x-ui.badge tone="success">Graded</x-ui.badge>
                        @elseif ($isSubmitted)
                            <x-ui.badge tone="info">Submitted</x-ui.badge>
                        @elseif ($assignment->submissions_closed)
                            <x-ui.badge tone="danger">Closed</x-ui.badge>
                        @elseif ($assignment->due_date && $assignment->due_date->isPast())
                            <x-ui.badge tone="danger">Overdue</x-ui.badge>
                        @else
                            <x-ui.badge tone="warning">Pending</x-ui.badge>
                        @endif
                    </dd>
                </div>
                @if ($isGraded)
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500 dark:text-neutral-400">Grade</dt>
                        <dd class="font-display text-xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ rtrim(rtrim(number_format((float)$submission->grade, 2), '0'), '.') }}%</dd>
                    </div>
                @endif
            </dl>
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
