@php
    $recorded = $results->count();
    $average = $results->whereNotNull('marks_obtained')->avg('marks_obtained');
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$exam->title"
        subtitle="Record and grade exam results for students."
        icon="fa-ranking-star"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.exams.edit', $exam)" variant="secondary" icon="fa-pen" size="sm">Edit exam</x-ui.button>
        <x-ui.button :href="route('teacher.exams.index')" variant="ghost" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Results recorded" :value="$recorded" icon="fa-file-circle-check" tone="accent" />
        <x-ui.stat label="Average marks" :value="$average !== null ? number_format($average, 1) : '?'" icon="fa-chart-line" tone="emerald" />
        <x-ui.stat label="Total marks" :value="$exam->total_marks ?? '?'" icon="fa-star" tone="violet" />
    </div>

    <x-ui.card title="Student results" :subtitle="$students->count().' students'" icon="fa-ranking-star" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th class="text-center">Marks</th>
                        <th class="text-center">Grade</th>
                        <th>Remarks</th>
                        <th class="text-right">Save</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        @php $result = $results->get($student->id); @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <x-ui.avatar :name="$student->name" size="sm" />
                                    <div class="min-w-0">
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $student->name }}</span>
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
                            <td colspan="4">
                                <form method="POST" action="{{ route('teacher.exams.results.store', $exam) }}" class="flex flex-wrap items-center justify-end gap-2">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                    <input name="marks_obtained" type="number" min="0" max="{{ $exam->total_marks ?? 100 }}" step="0.01" value="{{ $result->marks_obtained ?? '' }}" placeholder="Marks" class="field-input !w-24 !py-2 text-sm">
                                    <input name="grade" type="text" value="{{ $result->grade ?? '' }}" placeholder="Grade" class="field-input !w-20 !py-2 text-sm">
                                    <input name="remarks" type="text" value="{{ $result->remarks ?? '' }}" placeholder="Remarks" class="field-input !w-48 !py-2 text-sm">
                                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-ranking-star" title="No students found" message="Students in this exam's course/class will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
