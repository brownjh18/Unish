@php
    $admin = auth()->user();
    $firstName = explode(' ', trim($admin->name))[0] ?? $admin->name;
    $schoolName = $admin->tenant?->school_name ?? data_get($admin->tenant, 'data.school_name') ?? 'Your school';
    $greeting = now()->hour < 12 ? 'Good morning' : (now()->hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$greeting.', '.$firstName"
        :subtitle="'Here is what is happening across '.$schoolName.' today.'"
        icon="fa-school"
        eyebrow="School admin workspace"
    >
        <x-ui.button :href="route('admin.reports.index')" variant="secondary" icon="fa-file-export" size="sm">Reports</x-ui.button>
        <x-ui.button :href="route('admin.users.create')" variant="primary" icon="fa-user-plus" size="sm">Add user</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Students" :value="$totalStudents" icon="fa-user-graduate" tone="accent" hint="Enrolled learners" />
        <x-ui.stat label="Teachers" :value="$totalTeachers" icon="fa-chalkboard-user" tone="violet" hint="Teaching staff" />
        <x-ui.stat label="Classes" :value="$totalClasses" icon="fa-layer-group" tone="emerald" hint="Active class groups" />
        <x-ui.stat label="Courses" :value="$totalCourses" icon="fa-book-open" tone="sky" hint="Across all classes" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="accent-gradient relative overflow-hidden rounded-2xl p-6 text-white shadow-lg shadow-slate-900/10 xl:col-span-2">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-16 right-16 h-44 w-44 rounded-full bg-white/10"></div>
            <div class="relative flex h-full flex-col justify-between gap-6">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-white/70">Fee collection</p>
                        <p class="font-display mt-2 text-4xl font-extrabold tracking-tight">${{ number_format($totalRevenue ?? 0, 2) }}</p>
                        <p class="mt-1 text-sm text-white/80">Total collected this period</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:w-auto">
                        <div class="rounded-xl bg-white/12 px-4 py-3 backdrop-blur-sm ring-1 ring-white/10">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-white/70">Outstanding</p>
                            <p class="mt-1 text-lg font-bold">${{ number_format($pendingPayments ?? 0, 2) }}</p>
                        </div>
                        <div class="rounded-xl bg-white/12 px-4 py-3 backdrop-blur-sm ring-1 ring-white/10">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-white/70">Upcoming tasks</p>
                            <p class="mt-1 text-lg font-bold">{{ $pendingAssignments }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.finance.index') }}" class="rounded-lg bg-white px-3 py-2 text-xs font-bold text-slate-900 transition hover:bg-white/90">Finance overview</a>
                    <a href="{{ route('admin.finance.create-invoice') }}" class="rounded-lg bg-white/15 px-3 py-2 text-xs font-semibold text-white ring-1 ring-white/10 transition hover:bg-white/25">Create invoice</a>
                </div>
            </div>
        </div>

        <x-ui.card title="Today at a glance" icon="fa-clipboard-list">
            <div class="space-y-3">
                @foreach ([
                    ['fa-calendar-check', 'Upcoming assignments', $pendingAssignments, 'success'],
                    ['fa-triangle-exclamation', 'Overdue assignments', $overdueAssignments, $overdueAssignments > 0 ? 'danger' : 'neutral'],
                    ['fa-file-pen', 'Recent exams', $recentExams->count(), 'info'],
                ] as [$icon, $label, $value, $tone])
                    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50/80 px-3.5 py-3 dark:bg-neutral-800/50">
                        <span class="flex items-center gap-2.5 text-sm font-medium text-slate-600 dark:text-neutral-300">
                            <i class="fas {{ $icon }} w-4 text-center text-xs text-slate-400"></i>{{ $label }}
                        </span>
                        <x-ui.badge :tone="$tone">{{ $value }}</x-ui.badge>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Recent activity" subtitle="Latest assignments and exams" icon="fa-wave-square">
            <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                @foreach ($recentAssignments as $assignment)
                    <div class="flex items-center gap-3 py-3.5 first:pt-0">
                        <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-tasks"></i></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $assignment->title }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-neutral-400">{{ $assignment->course->name ?? 'Course' }} · Due {{ optional($assignment->due_date)->format('M d, Y') }}</p>
                        </div>
                        <x-ui.badge tone="neutral">Assignment</x-ui.badge>
                    </div>
                @endforeach
                @foreach ($recentExams as $exam)
                    <div class="flex items-center gap-3 py-3.5 last:pb-0">
                        <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-file-pen"></i></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $exam->title }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-neutral-400">{{ $exam->course->name ?? 'Course' }} · {{ optional($exam->exam_date)->format('M d, Y') }}</p>
                        </div>
                        <x-ui.badge tone="info">Exam</x-ui.badge>
                    </div>
                @endforeach
                @if ($recentAssignments->isEmpty() && $recentExams->isEmpty())
                    <x-ui.empty-state icon="fa-wave-square" title="No activity yet" message="New assignments and exams will show up here." />
                @endif
            </div>
        </x-ui.card>

        <x-ui.card title="Top performers" subtitle="Highest average grades" icon="fa-trophy">
            <div class="space-y-3">
                @forelse ($topPerformingStudents as $index => $performer)
                    <div class="flex items-center gap-3 rounded-xl px-1 py-1">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[11px] font-bold text-slate-500 dark:bg-neutral-800 dark:text-neutral-400">{{ $index + 1 }}</span>
                        <x-ui.avatar :name="$performer->student->name ?? 'Student'" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $performer->student->name ?? 'Unknown' }}</p>
                        </div>
                        <span class="accent-text-strong shrink-0 text-sm font-bold">{{ number_format($performer->avg_grade, 1) }}%</span>
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-trophy" title="No grades yet" message="Top performers will appear once work has been graded." />
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <x-ui.card title="Quick actions" icon="fa-bolt">
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
            @foreach ([
                ['admin.users.index', 'fa-users', 'Users'],
                ['admin.classes.index', 'fa-layer-group', 'Classes'],
                ['admin.courses.index', 'fa-book-open', 'Courses'],
                ['admin.grading.index', 'fa-ranking-star', 'Grading'],
                ['admin.announcements.index', 'fa-bullhorn', 'Announcements'],
                ['admin.school.edit', 'fa-building-columns', 'School profile'],
            ] as [$route, $icon, $label])
                <a href="{{ route($route) }}" class="surface-hover group flex flex-col items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/50 px-2 py-4 text-xs font-semibold text-slate-700 dark:border-neutral-700 dark:bg-neutral-800/40 dark:text-neutral-200">
                    <span class="icon-tile h-10 w-10 text-sm transition group-hover:scale-105"><i class="fas {{ $icon }}"></i></span>
                    <span class="text-center">{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </x-ui.card>
</x-app-layout>
