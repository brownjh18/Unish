@php
    $upcoming = $exams->filter(fn ($exam) => $exam->exam_date && $exam->exam_date->isFuture())->count();
    $past = $exams->count() - $upcoming;
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Exams"
        subtitle="Schedule exams for your courses and record results."
        icon="fa-file-pen"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.exams.create')" variant="primary" icon="fa-plus" size="sm">New exam</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total exams" :value="$exams->count()" icon="fa-file-pen" tone="accent" />
        <x-ui.stat label="Upcoming" :value="$upcoming" icon="fa-calendar-day" tone="emerald" />
        <x-ui.stat label="Completed" :value="$past" icon="fa-calendar-check" tone="slate" />
    </div>

    <x-ui.card title="All exams" :subtitle="$exams->count().' exams'" icon="fa-file-pen" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Exam</th>
                        <th>Course</th>
                        <th>Date</th>
                        <th class="text-center">Results</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($exams as $exam)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-file-pen"></i></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $exam->title }}</p>
                                        <p class="max-w-[16rem] truncate text-[11px] text-slate-400">{{ $exam->description ?: 'No description' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $exam->course->name ?? 'N/A' }}</td>
                            <td class="text-xs text-slate-500">{{ optional($exam->exam_date)->format('M d, Y H:i') ?? '?' }}</td>
                            <td class="text-center text-xs font-semibold text-slate-700 dark:text-neutral-200">{{ $exam->results_count ?? 0 }}</td>
                            <td class="text-center">
                                @if (($exam->status ?? 'published') === 'closed')
                                    <x-ui.badge tone="danger" dot>Closed</x-ui.badge>
                                @else
                                    <x-ui.badge tone="success" dot>Open</x-ui.badge>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('teacher.exams.results', $exam) }}" class="btn btn-ghost btn-sm" title="Results"><i class="fas fa-ranking-star"></i></a>
                                    <a href="{{ route('teacher.exams.edit', $exam) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('teacher.exams.toggle-status', $exam) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-ghost btn-sm" title="{{ ($exam->status ?? 'published') === 'closed' ? 'Reopen exam' : 'Close exam' }}">
                                            <i class="fas {{ ($exam->status ?? 'published') === 'closed' ? 'fa-lock-open' : 'fa-lock' }}"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('teacher.exams.destroy', $exam) }}" onsubmit="return confirm('Delete this exam?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-file-pen" title="No exams yet" message="Schedule your first exam for a course." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
