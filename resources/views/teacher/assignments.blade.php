@php
    $overdue = $assignments->filter(fn ($assignment) => $assignment->due_date && $assignment->due_date->isPast())->count();
    $upcoming = $assignments->filter(fn ($assignment) => $assignment->due_date && $assignment->due_date->isFuture())->count();
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Assignments"
        subtitle="Create, edit and grade work for the courses you teach."
        icon="fa-tasks"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.assignments.create')" variant="primary" icon="fa-plus" size="sm">New assignment</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total" :value="$assignments->count()" icon="fa-tasks" tone="accent" />
        <x-ui.stat label="Upcoming" :value="$upcoming" icon="fa-clock" tone="emerald" />
        <x-ui.stat label="Overdue" :value="$overdue" icon="fa-triangle-exclamation" :tone="$overdue > 0 ? 'rose' : 'slate'" />
    </div>

    <x-ui.card title="All assignments" :subtitle="$assignments->count().' assignments'" icon="fa-tasks" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Assignment</th>
                        <th>Course</th>
                        <th>Due date</th>
                        <th class="text-center">Submissions</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assignments as $assignment)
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
                            <td class="text-xs text-slate-500">{{ optional($assignment->due_date)->format('M d, Y') ?? '?' }}</td>
                            <td class="text-center">
                                <span class="text-xs font-semibold text-slate-700 dark:text-neutral-200">{{ $assignment->graded_submissions_count ?? 0 }}/{{ $assignment->submissions_count ?? 0 }}</span>
                                <div class="text-[10px] text-slate-400">graded</div>
                            </td>
                            <td>
                                @if ($assignment->submissions_closed)
                                    <x-ui.badge tone="danger" dot>Closed</x-ui.badge>
                                @elseif ($assignment->due_date && $assignment->due_date->isPast())
                                    <x-ui.badge tone="danger" dot>Overdue</x-ui.badge>
                                @else
                                    <x-ui.badge tone="success" dot>Open</x-ui.badge>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('teacher.assignments.submissions', $assignment) }}" class="btn btn-ghost btn-sm" title="Submissions"><i class="fas fa-inbox"></i></a>
                                    <a href="{{ route('teacher.assignments.edit', $assignment) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('teacher.assignments.toggle-submissions', $assignment) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-ghost btn-sm" title="{{ $assignment->submissions_closed ? 'Reopen submissions' : 'Close submissions' }}">
                                            <i class="fas {{ $assignment->submissions_closed ? 'fa-lock-open' : 'fa-lock' }}"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('teacher.assignments.destroy', $assignment) }}" onsubmit="return confirm('Delete this assignment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-tasks" title="No assignments yet" message="Create your first assignment for a course." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
