@php
    $totalStudents = $classes->sum('students_count');
    $totalCourses = $classes->sum('courses_count');
    $totalStreams = $classes->sum(fn ($class) => $class->streams->count());
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Classes"
        subtitle="Organise learners into classes, assign teachers and manage streams."
        icon="fa-layer-group"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.classes.create')" variant="primary" icon="fa-plus" size="sm">Add class</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-ui.stat label="Classes" :value="$classes->count()" icon="fa-layer-group" tone="accent" />
        <x-ui.stat label="Students" :value="number_format($totalStudents)" icon="fa-user-graduate" tone="emerald" />
        <x-ui.stat label="Courses" :value="$totalCourses" icon="fa-book-open" tone="violet" />
        <x-ui.stat label="Streams" :value="$totalStreams" icon="fa-code-branch" tone="sky" />
    </div>

    <x-ui.card title="All classes" :subtitle="$classes->count().' classes'" icon="fa-layer-group" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Class teacher</th>
                        <th>Streams</th>
                        <th class="text-center">Students</th>
                        <th class="text-center">Courses</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classes as $class)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-layer-group"></i></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $class->name }}</p>
                                        <p class="max-w-[16rem] truncate text-[11px] text-slate-400">{{ $class->description ?: 'No description' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($class->teacher)
                                    <div class="flex items-center gap-2">
                                        <x-ui.avatar :name="$class->teacher->name" size="sm" />
                                        <span class="text-xs font-medium text-slate-700 dark:text-neutral-200">{{ $class->teacher->name }}</span>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse ($class->streams as $stream)
                                        <x-ui.badge tone="accent">{{ $stream->name }}</x-ui.badge>
                                    @empty
                                        <span class="text-[11px] text-slate-400">No streams</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="text-center text-sm font-semibold">{{ $class->students_count }}</td>
                            <td class="text-center text-sm font-semibold">{{ $class->courses_count }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" onsubmit="return confirm('Delete this class?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-layer-group" title="No classes yet" message="Add your first class to start grouping learners." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
