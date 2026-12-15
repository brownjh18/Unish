@php
    $totalStudents = $classes->sum('students_count');
    $totalCourses = $classes->sum(fn ($class) => $class->courses->count());
@endphp

<x-app-layout>
    <x-ui.page-header
        title="My classes"
        subtitle="Every class you teach, with its learners, streams and courses."
        icon="fa-layer-group"
        eyebrow="Teaching workspace"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Classes" :value="$classes->count()" icon="fa-layer-group" tone="accent" />
        <x-ui.stat label="Students" :value="$totalStudents" icon="fa-user-graduate" tone="emerald" />
        <x-ui.stat label="Courses" :value="$totalCourses" icon="fa-book-open" tone="violet" />
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($classes as $class)
            <a href="{{ route('teacher.classes.show', $class) }}" class="surface group flex flex-col p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3">
                    <span class="icon-tile h-11 w-11"><i class="fas fa-layer-group"></i></span>
                    <x-ui.badge tone="neutral">{{ $class->students_count }} students</x-ui.badge>
                </div>
                <h3 class="font-display mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ $class->name }}</h3>
                <p class="mt-1 line-clamp-2 text-sm text-slate-500 dark:text-neutral-400">{{ $class->description ?: 'No description provided.' }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($class->streams as $stream)
                        <x-ui.badge tone="accent">{{ $stream->name }}</x-ui.badge>
                    @endforeach
                    @if ($class->streams->isEmpty())
                        <span class="text-[11px] text-slate-400">No streams</span>
                    @endif
                </div>
                <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4 text-xs dark:border-neutral-800">
                    <span class="font-semibold text-slate-500 dark:text-neutral-400">{{ $class->courses->count() }} courses</span>
                    <span class="accent-text font-semibold">Open class <i class="fas fa-arrow-right ml-1 text-[10px]"></i></span>
                </div>
            </a>
        @empty
            <div class="md:col-span-2 xl:col-span-3">
                <x-ui.card>
                    <x-ui.empty-state icon="fa-layer-group" title="No classes assigned" message="An administrator has not assigned any classes to you yet." />
                </x-ui.card>
            </div>
        @endforelse
    </div>
</x-app-layout>
