@php
    $teacher = auth()->user();
    $firstName = explode(' ', trim($teacher->name))[0] ?? $teacher->name;
    $greeting = now()->hour < 12 ? 'Good morning' : (now()->hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$greeting.', '.$firstName"
        subtitle="Your teaching workspace — classes, learners and marking at a glance."
        icon="fa-chalkboard-user"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.gradebook')" variant="secondary" icon="fa-table-list" size="sm">Gradebook</x-ui.button>
        <x-ui.button :href="route('teacher.assignments.create')" variant="primary" icon="fa-plus" size="sm">New assignment</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Students" :value="$totalStudents" icon="fa-user-graduate" tone="accent" :hint="$classes->count().' classes'" />
        <x-ui.stat label="Courses" :value="$courses->count()" icon="fa-book-open" tone="violet" hint="Assigned to you" />
        <x-ui.stat label="Assignments" :value="$totalAssignments" icon="fa-tasks" tone="emerald" :hint="$totalExams.' exams'" />
        <x-ui.stat label="Pending grades" :value="$pendingGrades" icon="fa-pen-to-square" :tone="$pendingGrades > 0 ? 'amber' : 'slate'" hint="Awaiting marking" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Recent submissions" subtitle="Work handed in by your learners" icon="fa-inbox">
            <x-slot name="actions">
                <x-ui.button :href="route('teacher.assignments.index')" variant="ghost" size="sm">All assignments</x-ui.button>
            </x-slot>

            <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                @forelse ($recentSubmissions as $submission)
                    <div class="flex items-center gap-3 py-3.5 first:pt-0 last:pb-0">
                        <x-ui.avatar :name="$submission->student->name ?? 'Student'" size="md" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $submission->student->name ?? 'Unknown student' }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-neutral-400">{{ $submission->assignment->title ?? 'Assignment' }}</p>
                        </div>
                        @if ($submission->grade !== null)
                            <x-ui.badge tone="success">{{ rtrim(rtrim(number_format((float)$submission->grade, 2), '0'), '.') }}%</x-ui.badge>
                        @else
                            <x-ui.badge tone="warning" dot>Ungraded</x-ui.badge>
                        @endif
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-inbox" title="No submissions yet" message="Submissions will appear here as learners hand in their work." />
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card title="Upcoming exams" subtitle="Next 7 days" icon="fa-file-pen">
            <div class="space-y-3">
                @forelse ($upcomingExams as $exam)
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 px-3.5 py-3 dark:border-neutral-700 dark:bg-neutral-800/50">
                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $exam->title }}</p>
                        <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-neutral-400">{{ $exam->course->name ?? 'Course' }}</p>
                        <div class="mt-2.5 flex items-center gap-2">
                            <x-ui.badge tone="info">{{ optional($exam->exam_date)->format('M d, H:i') }}</x-ui.badge>
                            <span class="text-[10px] font-medium uppercase tracking-wide text-slate-400">{{ $exam->duration }} min</span>
                        </div>
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-calendar-check" title="Nothing scheduled" message="No exams in the next seven days." />
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Class performance" subtitle="Average learner grade by class" icon="fa-chart-line">
            <div class="space-y-4">
                @forelse ($classPerformance as $performance)
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-layer-group"></i></span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $performance['class']->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $performance['student_count'] }} students</p>
                                </div>
                            </div>
                            <span class="shrink-0 text-sm font-bold text-slate-700 dark:text-neutral-200">
                                {{ $performance['average_grade'] ? number_format($performance['average_grade'], 1).'%' : 'No data' }}
                            </span>
                        </div>
                        <x-ui.progress :value="$performance['average_grade'] ?? 0" />
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-layer-group" title="No classes assigned" message="Classes will appear here once an administrator assigns them to you." />
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card title="Quick actions" icon="fa-bolt">
            <div class="grid grid-cols-2 gap-3">
                @foreach ([
                    ['teacher.courses', 'fa-book-open', 'Courses'],
                    ['teacher.classes.index', 'fa-layer-group', 'Classes'],
                    ['teacher.students.index', 'fa-user-graduate', 'Students'],
                    ['teacher.exams.index', 'fa-file-pen', 'Exams'],
                    ['teacher.resources.index', 'fa-folder-open', 'Resources'],
                    ['timetable.index', 'fa-calendar-days', 'Timetable'],
                ] as [$route, $icon, $label])
                    <a href="{{ route($route) }}" class="surface-hover group flex flex-col items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/50 px-2 py-4 text-xs font-semibold text-slate-700 dark:border-neutral-700 dark:bg-neutral-800/40 dark:text-neutral-200">
                        <span class="icon-tile h-10 w-10 text-sm transition group-hover:scale-105"><i class="fas {{ $icon }}"></i></span>
                        <span class="text-center">{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
