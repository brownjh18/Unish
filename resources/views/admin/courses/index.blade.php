@php
    $totalAssignments = $courses->sum('assignments_count');
    $totalStudents = $courses->sum('students_count');
    $tenant = auth()->user()->tenant;
    $label = $tenant?->courseLabel() ?? 'Course';
    $labelPlural = $tenant?->courseLabel(true) ?? 'Courses';
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$labelPlural"
        :subtitle="'Manage '.strtolower($labelPlural).', assign them to classes and teachers, and track curriculum.'"
        icon="fa-book-open"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.courses.create')" variant="primary" icon="fa-plus" size="sm">Add {{ strtolower($label) }}</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-ui.stat :label="$labelPlural" :value="$courses->count()" icon="fa-book-open" tone="accent" />
        <x-ui.stat label="Assignments" :value="number_format($totalAssignments)" icon="fa-tasks" tone="violet" />
        <x-ui.stat label="Enrolments" :value="number_format($totalStudents)" icon="fa-user-graduate" tone="emerald" />
        <x-ui.stat label="Compulsory" :value="$courses->where('is_compulsory', true)->count()" icon="fa-lock" tone="amber" />
    </div>

    <x-ui.card  :title="'All '.strtolower($labelPlural)" :subtitle="$courses->count().' '.strtolower($labelPlural)" icon="fa-book-open" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>{{ $label }}</th>
                        <th>Class</th>
                        <th>Teacher</th>
                        <th class="text-center">Assignments</th>
                        <th class="text-center">Students</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-book"></i></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $course->name }}</p>
                                        <p class="max-w-[16rem] truncate text-[11px] text-slate-400">{{ $course->curriculum ?: ($course->description ?: 'No curriculum set') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $course->schoolClass->name ?? 'Unassigned' }}</td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">
                                <div>{{ $course->teacher->name ?? 'Unassigned' }}</div>
                                @if($course->coTeacher)
                                    <div class="text-[11px] text-slate-400">Co-teacher: {{ $course->coTeacher->name }}</div>
                                @endif
                            </td>
                            <td class="text-center text-sm font-semibold">{{ $course->assignments_count }}</td>
                            <td class="text-center text-sm font-semibold">{{ $course->students_count }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if ($course->is_compulsory)
                                        <x-ui.badge tone="amber">Core</x-ui.badge>
                                    @endif
                                    <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-ghost btn-sm" title="View details"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Delete this {{ strtolower($label) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-book-open" :title="'No '.strtolower($labelPlural).' yet'" :message="'Add your first '.strtolower($label).' to get started.'" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
