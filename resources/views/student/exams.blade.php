@php
    $upcoming = $exams->filter(fn ($exam) => $exam->exam_date && $exam->exam_date->isFuture())->count();
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Exams"
        subtitle="Your exam schedule and results."
        icon="fa-file-pen"
        eyebrow="Student workspace"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total exams" :value="$exams->count()" icon="fa-file-pen" tone="accent" />
        <x-ui.stat label="Upcoming" :value="$upcoming" icon="fa-calendar-day" tone="emerald" />
        <x-ui.stat label="Completed" :value="$exams->count() - $upcoming" icon="fa-calendar-check" tone="slate" />
    </div>

    <x-ui.card title="Exam schedule" :subtitle="$exams->count().' exams'" icon="fa-file-pen" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Exam</th>
                        <th>Course</th>
                        <th>Date</th>
                        <th class="text-center">Result</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($exams as $exam)
                        @php $result = ($results ?? collect())->get($exam->id); @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-file-pen"></i></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $exam->title }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $exam->course->schoolClass->name ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $exam->course->name ?? 'N/A' }}</td>
                            <td class="text-xs text-slate-500">{{ optional($exam->exam_date)->format('M d, Y H:i') ?? '?' }}</td>
                            <td class="text-center">
                                @if ($result)
                                    <x-ui.badge tone="success">{{ $result->grade ?: $result->marks_obtained }}</x-ui.badge>
                                @else
                                    <span class="text-xs text-slate-400">Not graded</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('student.exams.show', $exam) }}" class="btn btn-secondary btn-sm">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-file-pen" title="No exams" message="Exams for your courses will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
