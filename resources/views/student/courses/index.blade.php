@php
    $tenant = auth()->user()->tenant;
    $label = $tenant?->courseLabel() ?? 'Course';
    $labelPlural = $tenant?->courseLabel(true) ?? 'Courses';
@endphp
<x-app-layout>
    <x-ui.page-header
        :title="'My '.strtolower($labelPlural)"
        :subtitle="'The '.strtolower($labelPlural).' you\'re enrolled in and available '.strtolower($labelPlural).' you can join.'"
        icon="fa-book-open"
        eyebrow="Student workspace"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat :label="$labelPlural" :value="$courses->count()" icon="fa-book-open" tone="accent" />
        <x-ui.stat label="Assignments" :value="$courses->sum(fn ($c) => $c->assignments->count())" icon="fa-tasks" tone="violet" />
        <x-ui.stat label="Available to join" :value="$availableCourses->count()" icon="fa-circle-plus" tone="emerald" />
    </div>

    <div class="space-y-8">
        <section>
            <h2 class="mb-4 font-display text-lg font-semibold text-slate-900 dark:text-white">Enrolled {{ strtolower($labelPlural) }}</h2>
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($courses as $course)
                    <div class="surface group flex flex-col p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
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

                        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4 dark:border-neutral-800">
                            @if (! $course->is_compulsory)
                                <form method="POST" action="{{ route('student.courses.unenroll', $course) }}" onsubmit="return confirm('Unenroll from this {{ strtolower($label) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-700 dark:text-rose-400">Unenroll</button>
                                </form>
                            @else
                                <span></span>
                            @endif
                            <a href="{{ route('student.courses.show', $course) }}" class="text-xs font-semibold accent-text">Open {{ strtolower($label) }} <i class="fas fa-arrow-right ml-1 text-[10px]"></i></a>
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-2 xl:col-span-3">
                        <x-ui.card>
                            <x-ui.empty-state icon="fa-book-open" :title="'No enrolled '.strtolower($labelPlural)" :message="$labelPlural.' you\'re enrolled in will appear here.'" />
                        </x-ui.card>
                    </div>
                @endforelse
            </div>
        </section>

        @if ($availableCourses->isNotEmpty())
            <section>
                <h2 class="mb-4 font-display text-lg font-semibold text-slate-900 dark:text-white">Available {{ strtolower($labelPlural) }} to join</h2>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($availableCourses as $course)
                        <div class="surface flex flex-col p-5">
                            <div class="flex items-start justify-between gap-3">
                                <span class="icon-tile h-11 w-11"><i class="fas fa-book"></i></span>
                                <x-ui.badge tone="neutral">Elective</x-ui.badge>
                            </div>
                            <h3 class="font-display mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ $course->name }}</h3>
                            <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">{{ $course->teacher->name ?? 'No teacher assigned' }}</p>
                            <p class="mt-2 line-clamp-2 text-sm text-slate-500 dark:text-neutral-400">{{ $course->description ?: 'No description provided.' }}</p>
                            <div class="mt-4 flex items-center gap-2">
                                <span class="text-[11px] text-slate-400">{{ $course->schoolClass->name ?? '' }}</span>
                            </div>
                            <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4 dark:border-neutral-800">
                                <a href="{{ route('student.courses.show', $course) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900 dark:text-neutral-400 dark:hover:text-white">View details</a>
                                <form method="POST" action="{{ route('student.courses.enroll', $course) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Enrol</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
