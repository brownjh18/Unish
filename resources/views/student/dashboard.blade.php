@php
    $student = auth()->user();
    $firstName = explode(' ', trim($student->name))[0] ?? $student->name;
    $courseCount = $assignments->pluck('course_id')->unique()->count();
    $submittedCount = $submissions->whereIn('status', ['submitted', 'graded'])->count();
    $gradedCount = $submissions->whereNotNull('grade')->count();
    $upcoming = $upcomingAssignments ?? collect();
    $recentGrades = $submissions->whereNotNull('grade')->sortByDesc('updated_at')->take(4);
    $greeting = now()->hour < 12 ? 'Good morning' : (now()->hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$greeting.', '.$firstName"
        subtitle="Here is a snapshot of your learning journey. Keep the momentum going."
        icon="fa-gauge-high"
        eyebrow="Student workspace"
    >
        <x-ui.button :href="route('student.assignments.index')" variant="secondary" icon="fa-tasks" size="sm">Assignments</x-ui.button>
        <x-ui.button :href="route('student.report-card')" variant="primary" icon="fa-file-lines" size="sm">Report card</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Active courses" :value="$courseCount" icon="fa-book-open" tone="accent" hint="This term" />
        <x-ui.stat label="Assignments" :value="$assignments->count()" icon="fa-tasks" tone="violet" :hint="$submittedCount.' submitted'" />
        <x-ui.stat label="Average grade" :value="$averageGrade ? number_format($averageGrade, 1).'%' : '—'" icon="fa-ranking-star" tone="emerald" :hint="$gradedCount.' graded'" />
        <x-ui.stat label="Outstanding fees" :value="$pendingInvoices ? '$'.number_format($pendingInvoices, 2) : '$0.00'" icon="fa-wallet" :tone="$pendingInvoices > 0 ? 'amber' : 'slate'" hint="Fee balance" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Upcoming assignments" subtitle="Due within the next 7 days" icon="fa-clock">
            <x-slot name="actions">
                <x-ui.button :href="route('student.assignments.index')" variant="ghost" size="sm">View all</x-ui.button>
            </x-slot>

            <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                @forelse ($upcoming as $assignment)
                    <a href="{{ route('student.assignments.show', $assignment) }}"
                       class="flex items-center gap-4 py-3.5 transition first:pt-0 last:pb-0 hover:opacity-90">
                        <span class="icon-tile h-10 w-10 shrink-0"><i class="fas fa-file-pen"></i></span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $assignment->title }}</span>
                            <span class="block truncate text-xs text-slate-500 dark:text-neutral-400">{{ $assignment->course->name ?? 'Course' }}</span>
                        </span>
                        <span class="shrink-0 text-right">
                            <x-ui.badge tone="warning">{{ optional($assignment->due_date)->format('M d') }}</x-ui.badge>
                            <span class="mt-1 block text-[10px] font-medium uppercase tracking-wide text-slate-400">{{ optional($assignment->due_date)->diffForHumans() }}</span>
                        </span>
                    </a>
                @empty
                    <x-ui.empty-state icon="fa-mug-hot" title="You're all caught up" message="No assignments are due in the next seven days." />
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card title="Recent grades" subtitle="Your latest feedback" icon="fa-ranking-star">
            <div class="space-y-3">
                @forelse ($recentGrades as $submission)
                    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50/80 px-3 py-2.5 dark:bg-neutral-800/50">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800 dark:text-neutral-100">{{ $submission->assignment->title ?? 'Assignment' }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-neutral-400">{{ $submission->assignment->course->name ?? '' }}</p>
                        </div>
                        <span class="accent-text-strong font-display shrink-0 text-lg font-extrabold">{{ rtrim(rtrim(number_format((float)$submission->grade, 2), '0'), '.') }}%</span>
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-chart-simple" title="No grades yet" message="Grades will appear here once your teacher marks your work." />
                @endforelse
            </div>
            <x-slot name="footer">
                <x-ui.progress :value="$averageGrade ?? 0" label="Overall average" />
            </x-slot>
        </x-ui.card>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-ui.card title="Notifications" subtitle="Updates from your school" icon="fa-bell">
            <x-slot name="actions">
                <x-ui.button :href="route('notifications.index')" variant="ghost" size="sm">See all</x-ui.button>
            </x-slot>
            <div class="space-y-1">
                @forelse ($recentNotifications as $notification)
                    <a href="{{ route('notifications.index') }}" class="flex items-start gap-3 rounded-xl px-3 py-2.5 transition hover:bg-slate-50 dark:hover:bg-neutral-800/60">
                        <span class="icon-tile h-9 w-9 shrink-0 text-xs"><i class="fas fa-bell"></i></span>
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $notification->data['title'] ?? 'Notification' }}</span>
                            <span class="block text-xs text-slate-500 dark:text-neutral-400">{{ Str::limit($notification->data['message'] ?? '', 70) }}</span>
                            <span class="mt-0.5 block text-[10px] uppercase tracking-wide text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                        </span>
                    </a>
                @empty
                    <x-ui.empty-state icon="fa-bell-slash" title="No notifications" message="You're up to date." />
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card title="Quick links" subtitle="Jump back into your workspace" icon="fa-bolt">
            <div class="grid grid-cols-2 gap-3">
                @foreach ([
                    ['student.courses.index', 'fa-book-open', 'My courses'],
                    ['student.exams.index', 'fa-file-pen', 'Exams'],
                    ['student.library.index', 'fa-book-bookmark', 'Library'],
                    ['student.fees.index', 'fa-wallet', 'Fees'],
                    ['attendance.student', 'fa-clipboard-check', 'Attendance'],
                    ['student.achievements.index', 'fa-trophy', 'Achievements'],
                ] as [$route, $icon, $label])
                    <a href="{{ route($route) }}" class="surface-hover group flex items-center gap-3 rounded-xl border border-slate-200/80 bg-slate-50/50 px-3 py-3.5 text-sm font-semibold text-slate-700 dark:border-neutral-700 dark:bg-neutral-800/40 dark:text-neutral-200">
                        <span class="icon-tile h-9 w-9 shrink-0 text-xs transition group-hover:scale-105"><i class="fas {{ $icon }}"></i></span>
                        <span class="truncate">{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
