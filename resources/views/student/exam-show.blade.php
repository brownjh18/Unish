<x-app-layout>
    <x-ui.page-header
        :title="$exam->title"
        :subtitle="($exam->course->name ?? 'Course').' ? '.(optional($exam->exam_date)->format('M d, Y H:i') ?? 'TBD')"
        icon="fa-file-pen"
        eyebrow="Student workspace"
    >
        <x-ui.button :href="route('student.exams.index')" variant="secondary" icon="fa-arrow-left" size="sm">All exams</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="Exam details" icon="fa-circle-info">
                <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">{{ $exam->description ?: 'No description provided.' }}</p>
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-slate-50 px-3 py-3 text-center dark:bg-neutral-800/60">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Date</p>
                        <p class="mt-1 text-sm font-bold text-slate-900 dark:text-white">{{ optional($exam->exam_date)->format('M d, Y') ?? '?' }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-3 text-center dark:bg-neutral-800/60">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Duration</p>
                        <p class="mt-1 text-sm font-bold text-slate-900 dark:text-white">{{ $exam->duration ? $exam->duration.' min' : '?' }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-3 text-center dark:bg-neutral-800/60">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Total marks</p>
                        <p class="mt-1 text-sm font-bold text-slate-900 dark:text-white">{{ $exam->total_marks ?? '?' }}</p>
                    </div>
                </div>
            </x-ui.card>

            @if (isset($questions) && $questions->count() > 0)
                <x-ui.card title="Assessment questions" icon="fa-list-check" subtitle="Answer all questions. Objective questions are auto-graded; typed answers are reviewed by your teacher.">
                    @php $attemptDone = isset($attempt) && in_array($attempt->status, ['submitted','graded']); @endphp
                    @if ($attemptDone)
                        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                            Score: <strong>{{ $attempt->score }}</strong> / {{ $attempt->total_points }} ({{ $attempt->total_points > 0 ? round(($attempt->score/$attempt->total_points)*100,1) : 0 }}%)
                        </div>
                    @endif
                    <form method="POST" action="{{ route('student.exams.attempt.submit', $exam) }}" class="space-y-4">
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
                                        <textarea name="text_answers[{{ $q->id }}]" rows="4" class="field-input text-sm" placeholder="Type your answer here..." {{ $attemptDone || ($exam->status ?? 'published') === 'closed' ? 'disabled' : '' }}>{{ $resp?->answer_text }}</textarea>
                                        @if ($attemptDone)
                                            <p class="mt-2 text-xs {{ $attempt->status === 'graded' ? 'text-emerald-600' : 'text-amber-600' }}">{{ $attempt->status === 'graded' ? 'Points awarded: '.rtrim(rtrim(number_format((float)($resp->points_awarded ?? 0),2),'0'),'.') : 'Pending teacher review' }}</p>
                                        @endif
                                    </div>
                                @else
                                    <div class="mt-3 space-y-2">
                                        @foreach ($q->options as $opt)
                                            @php $isSel = (int)$selected === (int)$opt->id; $isCor = (bool)$opt->is_correct; @endphp
                                            <label class="flex items-center gap-2 rounded-lg border px-3 py-2 text-sm {{ $attemptDone ? ($isCor ? 'border-emerald-300 bg-emerald-50 dark:border-emerald-500/30 dark:bg-emerald-500/10' : ($isSel ? 'border-rose-300 bg-rose-50 dark:border-rose-500/30 dark:bg-rose-500/10' : 'border-slate-200 dark:border-neutral-700')) : 'border-slate-200 dark:border-neutral-700' }}">
                                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt->id }}" {{ $isSel ? 'checked' : '' }} {{ $attemptDone || ($exam->status ?? 'published') === 'closed' ? 'disabled' : '' }}>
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
                        @if (! $attemptDone && ($exam->status ?? 'published') !== 'closed')
                            <div class="flex justify-end">
                                <x-ui.button type="submit" variant="primary" icon="fa-paper-plane">Submit answers</x-ui.button>
                            </div>
                        @elseif ($attemptDone)
                            <p class="text-xs text-slate-500">{{ $attempt->status === 'submitted' ? 'Answers submitted. Typed answers are pending teacher review. You cannot redo this exam.' : 'Answers submitted. You cannot redo this exam.' }}</p>
                        @endif
                    </form>
                </x-ui.card>
            @endif
        </div>

        <x-ui.card title="Your result" icon="fa-ranking-star">
            @if ($result)
                <div class="text-center">
                    <div class="mx-auto mb-3 flex h-20 w-20 items-center justify-center rounded-full bg-emerald-50 dark:bg-emerald-500/10">
                        <span class="font-display text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $result->grade ?: number_format($result->marks_obtained, 0) }}</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $result->marks_obtained ?? '?' }} / {{ $exam->total_marks ?? '?' }}</p>
                    @if ($result->remarks)
                        <p class="mt-2 text-xs leading-relaxed text-slate-500 dark:text-neutral-400">{{ $result->remarks }}</p>
                    @endif
                    <x-ui.badge tone="success" class="mt-3">Graded</x-ui.badge>
                </div>
            @else
                <x-ui.empty-state icon="fa-hourglass-half" title="Not graded yet" message="Your result will appear here once your teacher records it." />
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
