<x-app-layout>
    <x-ui.page-header
        title="My courses"
        subtitle="The subjects you're enrolled in and their current workload."
        icon="fa-book-open"
        eyebrow="Student workspace"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Courses" :value="$courses->count()" icon="fa-book-open" tone="accent" />
        <x-ui.stat label="Assignments" :value="$courses->sum(fn ($c) => $c->assignments->count())" icon="fa-tasks" tone="violet" />
        <x-ui.stat label="Teachers" :value="$courses->pluck('teacher_id')->filter()->unique()->count()" icon="fa-chalkboard-user" tone="emerald" />
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($courses as $course)
            <a href="{{ route('student.courses.show', $course) }}" class="surface group flex flex-col p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3">
                    <span class="icon-tile h-11 w-11"><i class="fas fa-book"></i></span>
                    <x-ui.badge :tone="$course->is_compulsory ? 'amber' : 'neutral'">{{ $course->is_compulsory ? 'Core' : 'Elective' }}</x-ui.badge>
                </div>
                <h3 class="font-display mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ $course->name }}</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">{{ $course->teacher->name ?? 'No teacher assigned' }}</p>
                <p class="mt-2 line-clamp-2 text-sm text-slate-500 dark:text-neutral-400">{{ $course->description ?: 'No description provided.' }}</p>

                <div class="mt-4 flex items-center gap-2">
                    <x-ui.badge tone="violet">{{ $course->assignments->count() }} assignments</x-ui.badge>
                    <span class="text-[11px] text-slate-400">{{ $course->schoolClass->name ?? '' }}</span>
                </div>

                <div class="mt-auto flex items-center justify-end border-t border-slate-100 pt-4 dark:border-neutral-800">
                    <span class="text-xs font-semibold accent-text">Open course <i class="fas fa-arrow-right ml-1 text-[10px]"></i></span>
                </div>
            </a>
        @empty
            <div class="md:col-span-2 xl:col-span-3">
                <x-ui.card>
                    <x-ui.empty-state icon="fa-book-open" title="No courses yet" message="Courses you're enrolled in will appear here." />
                </x-ui.card>
            </div>
        @endforelse
    </div>
</x-app-layout>
