@php
    $totalAssignments = $courses->sum('assignments_count');
    $tenant = auth()->user()->tenant;
    $label = $tenant?->courseLabel() ?? 'Course';
    $labelPlural = $tenant?->courseLabel(true) ?? 'Courses';
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="'My '.strtolower($labelPlural)"
        :subtitle="'The '.strtolower($labelPlural).' you teach and the classes they belong to.'"
        icon="fa-book-open"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.assignments.create')" variant="primary" icon="fa-plus" size="sm">New assignment</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat :label="$labelPlural" :value="$courses->count()" icon="fa-book-open" tone="accent" />
        <x-ui.stat label="Assignments" :value="$totalAssignments" icon="fa-tasks" tone="violet" />
        <x-ui.stat label="Classes" :value="$courses->pluck('class_id')->unique()->count()" icon="fa-layer-group" tone="emerald" />
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($courses as $course)
            <div class="surface flex flex-col p-5">
                <div class="flex items-start justify-between gap-3">
                    <span class="icon-tile h-11 w-11"><i class="fas fa-book"></i></span>
                    <x-ui.badge :tone="$course->is_compulsory ? 'amber' : 'neutral'">{{ $course->is_compulsory ? 'Core' : 'Elective' }}</x-ui.badge>
                </div>
                <h3 class="font-display mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ $course->name }}</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">{{ $course->schoolClass->name ?? 'No class assigned' }}</p>
                <p class="mt-2 line-clamp-2 text-sm text-slate-500 dark:text-neutral-400">{{ $course->description ?: 'No description provided.' }}</p>

                <div class="mt-4 flex items-center gap-2">
                    <x-ui.badge tone="violet">{{ $course->assignments_count }} assignments</x-ui.badge>
                    @if ($course->curriculum)
                        <x-ui.badge tone="info">{{ $course->curriculum }}</x-ui.badge>
                    @endif
                </div>

                <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4 dark:border-neutral-800">
                    <a href="{{ route('teacher.gradebook', ['course_id' => $course->id]) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900 dark:text-neutral-400 dark:hover:text-white">
                        <i class="fas fa-table-list mr-1"></i> Gradebook
                    </a>
                    <a href="{{ route('teacher.courses.show', $course) }}" class="text-xs font-semibold accent-text hover:underline">
                        View details <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3">
                <x-ui.card>
                    <x-ui.empty-state icon="fa-book-open" :title="'No '.strtolower($labelPlural).' yet'" :message="$labelPlural.' will appear here once an administrator assigns them to you.'" />
                </x-ui.card>
            </div>
        @endforelse
    </div>
</x-app-layout>
