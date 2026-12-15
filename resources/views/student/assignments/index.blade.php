@php
    $pending = $submissions->whereNotIn('status', ['submitted', 'graded'])->count();
    $submitted = $submissions->whereIn('status', ['submitted', 'graded'])->count();
    $graded = $submissions->whereNotNull('grade')->count();
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Assignments"
        subtitle="Track your work, due dates and submission status."
        icon="fa-tasks"
        eyebrow="Student workspace"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total" :value="$assignments->count()" icon="fa-tasks" tone="accent" />
        <x-ui.stat label="Submitted" :value="$submitted" icon="fa-paper-plane" tone="emerald" />
        <x-ui.stat label="Graded" :value="$graded" icon="fa-ranking-star" tone="violet" />
    </div>

    <x-ui.card title="All assignments" :subtitle="$assignments->count().' assignments'" icon="fa-tasks" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Assignment</th>
                        <th>Course</th>
                        <th>Due date</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assignments as $assignment)
                        @php
                            $submission = $submissions->get($assignment->id);
                            $isOverdue = $assignment->due_date && $assignment->due_date->isPast() && ! $submission;
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-file-pen"></i></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $assignment->title }}</p>
                                        <p class="max-w-[16rem] truncate text-[11px] text-slate-400">{{ $assignment->description ?: 'No description' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $assignment->course->name ?? 'N/A' }}</td>
                            <td class="text-xs text-slate-500">{{ optional($assignment->due_date)->format('M d, Y') ?? '—' }}</td>
                            <td>
                                @if ($submission && $submission->grade !== null)
                                    <x-ui.badge tone="success">{{ rtrim(rtrim(number_format((float)$submission->grade, 2), '0'), '.') }}%</x-ui.badge>
                                @elseif ($submission)
                                    <x-ui.badge tone="info" dot>Submitted</x-ui.badge>
                                @elseif ($isOverdue)
                                    <x-ui.badge tone="danger" dot>Overdue</x-ui.badge>
                                @else
                                    <x-ui.badge tone="warning" dot>Pending</x-ui.badge>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('student.assignments.show', $assignment) }}" class="btn btn-secondary btn-sm">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-tasks" title="No assignments" message="Assignments from your courses will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
