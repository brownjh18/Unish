@php
    $average = $class->students->flatMap->assignmentSubmissions->avg('grade');
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$class->name"
        :subtitle="($class->teacher ? 'Class teacher: '.$class->teacher->name.' ? ' : '').($class->description ?: 'Class overview, learners and courses.')"
        icon="fa-layer-group"
        eyebrow="Class detail"
    >
        <x-ui.button :href="route('teacher.classes.index')" variant="secondary" icon="fa-arrow-left" size="sm">All classes</x-ui.button>
        <x-ui.button :href="route('attendance.index', ['class_id' => $class->id])" variant="primary" icon="fa-clipboard-check" size="sm">Take attendance</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Students" :value="$class->students->count()" icon="fa-user-graduate" tone="accent" />
        <x-ui.stat label="Courses" :value="$class->courses->count()" icon="fa-book-open" tone="violet" />
        <x-ui.stat label="Class teacher" :value="$class->teacher->name ?? 'Unassigned'" icon="fa-chalkboard-user" tone="sky" />
        <x-ui.stat label="Average grade" :value="$average ? number_format($average, 1).'%' : '?'" icon="fa-ranking-star" tone="emerald" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Learners" subtitle="{{ $class->students->count() }} enrolled" icon="fa-user-graduate" :padded="false">
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead><tr><th>Student</th><th>Email</th><th class="text-right">Submissions</th></tr></thead>
                    <tbody>
                        @forelse ($class->students as $student)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <x-ui.avatar :name="$student->name" size="sm" />
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $student->name }}</span>
                                    </div>
                                </td>
                                <td class="text-xs text-slate-500">{{ $student->email }}</td>
                                <td class="text-right text-sm font-semibold">{{ $student->assignmentSubmissions->count() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><x-ui.empty-state icon="fa-user-graduate" title="No students" message="No learners are enrolled in this class yet." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <x-ui.card title="Courses" subtitle="Subjects taught in this class" icon="fa-book-open">
            <div class="space-y-3">
                @forelse ($class->courses as $course)
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                        <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-book"></i></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $course->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $course->assignments->count() }} assignments</p>
                        </div>
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-book-open" title="No courses" message="No courses have been added to this class." />
                @endforelse
            </div>
            @if ($class->streams->isNotEmpty())
                <x-slot name="footer">
                    <div class="flex flex-wrap gap-2">
                        @foreach ($class->streams as $stream)
                            <x-ui.badge tone="accent">{{ $stream->name }}</x-ui.badge>
                        @endforeach
                    </div>
                </x-slot>
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
