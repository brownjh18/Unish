@php
    $totalUsers = $totalStudents + $totalTeachers + $totalAdmins;
    $gradedRate = $totalAssignments > 0 ? min(100, round(($gradedAssignments / max($totalAssignments, 1)) * 100)) : 0;
    $maxRevenue = collect($monthlyData)->max('revenue') ?: 1;
    $maxEnrolment = collect($monthlyData)->max('students') ?: 1;
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Analytics"
        subtitle="A complete picture of enrolment, academics and finances at your school."
        icon="fa-chart-pie"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.reports.index')" variant="secondary" icon="fa-file-export" size="sm">Reports</x-ui.button>
        <x-ui.button :href="route('admin.finance.analytics')" variant="primary" icon="fa-chart-line" size="sm">Finance analytics</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Students" :value="number_format($totalStudents)" icon="fa-user-graduate" tone="accent" :hint="$totalClasses.' classes'" />
        <x-ui.stat label="Teachers" :value="number_format($totalTeachers)" icon="fa-chalkboard-user" tone="violet" :hint="$totalCourses.' courses'" />
        <x-ui.stat label="Average grade" :value="$averageGrade ? number_format($averageGrade, 1).'%' : 'â€”'" icon="fa-ranking-star" tone="emerald" :hint="$gradedAssignments.' graded'" />
        <x-ui.stat label="Revenue" :value="'$'.number_format($totalRevenue ?? 0, 0)" icon="fa-sack-dollar" tone="amber" :hint="'$'.number_format($monthlyRevenue ?? 0, 0).' this month'" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Revenue trend" subtitle="Completed payments over the last 6 months" icon="fa-chart-column">
            <div class="flex h-56 items-end justify-between gap-3">
                @foreach ($monthlyData as $month)
                    @php $height = $maxRevenue > 0 ? max(4, round(($month['revenue'] / $maxRevenue) * 100)) : 4; @endphp
                    <div class="flex flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[10px] font-semibold text-slate-500 dark:text-neutral-400">${{ number_format($month['revenue'], 0) }}</span>
                        <div class="accent-gradient w-full rounded-t-lg transition-all duration-500" style="height: {{ $height }}%"></div>
                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-400">{{ $month['month'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card title="User distribution" subtitle="Accounts by role" icon="fa-chart-pie">
            <div class="space-y-4">
                <x-ui.progress :value="$totalStudents" :max="max($totalUsers, 1)" label="Students" :hint="$totalStudents.' accounts'" />
                <x-ui.progress :value="$totalTeachers" :max="max($totalUsers, 1)" label="Teachers" :hint="$totalTeachers.' accounts'" />
                <x-ui.progress :value="$totalAdmins" :max="max($totalUsers, 1)" label="Administrators" :hint="$totalAdmins.' accounts'" />
            </div>
            <x-slot name="footer">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500 dark:text-neutral-400">Total accounts</span>
                    <span class="font-bold text-slate-900 dark:text-white">{{ number_format($totalUsers) }}</span>
                </div>
            </x-slot>
        </x-ui.card>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Class performance" subtitle="Average grade by class" icon="fa-chart-line">
            <div class="space-y-4">
                @forelse ($classPerformance as $performance)
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-xs text-slate-500 dark:bg-neutral-800 dark:text-neutral-400">
                                    <i class="fas fa-layer-group"></i>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $performance['class']->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $performance['student_count'] }} students</p>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-slate-700 dark:text-neutral-200">
                                {{ $performance['average_grade'] ? number_format($performance['average_grade'], 1).'%' : 'No data' }}
                            </span>
                        </div>
                        <x-ui.progress :value="$performance['average_grade'] ?? 0" />
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-layer-group" title="No classes" message="Add classes to see performance analytics." />
                @endforelse
            </div>
        </x-ui.card>

        <div class="space-y-6">
            <x-ui.card title="Assignment completion" icon="fa-tasks">
                <x-ui.progress :value="$gradedRate" label="Graded vs created" :hint="$gradedRate.'%'" />
                <div class="mt-4 grid grid-cols-2 gap-3 text-center">
                    <div class="rounded-xl bg-slate-50 px-3 py-3 dark:bg-neutral-800/60">
                        <p class="text-lg font-bold text-slate-900 dark:text-white">{{ number_format($totalAssignments) }}</p>
                        <p class="text-[11px] text-slate-500">Assignments</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-3 dark:bg-neutral-800/60">
                        <p class="text-lg font-bold text-slate-900 dark:text-white">{{ number_format($totalExams) }}</p>
                        <p class="text-[11px] text-slate-500">Exams</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Financial summary" icon="fa-wallet">
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-slate-500 dark:text-neutral-400">Total revenue</span>
                        <span class="font-bold text-slate-900 dark:text-white">${{ number_format($totalRevenue ?? 0, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-slate-500 dark:text-neutral-400">This month</span>
                        <span class="font-bold text-slate-900 dark:text-white">${{ number_format($monthlyRevenue ?? 0, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-slate-500 dark:text-neutral-400">Pending invoices</span>
                        <x-ui.badge tone="warning">${{ number_format($pendingPayments ?? 0, 2) }}</x-ui.badge>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-ui.card title="Most active courses" subtitle="Ranked by assignment volume" icon="fa-fire">
            <div class="space-y-3">
                @forelse ($topCourses as $index => $course)
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-100 text-[11px] font-bold text-slate-500 dark:bg-neutral-800 dark:text-neutral-400">{{ $index + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $course->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $course->teacher->name ?? 'Unassigned' }}</p>
                        </div>
                        <x-ui.badge tone="violet">{{ $course->assignments_count }} assignments</x-ui.badge>
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-book-open" title="No courses" message="Course activity will appear here." />
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card title="Enrolment trend" subtitle="New students over the last 6 months" icon="fa-user-plus">
            <div class="flex h-48 items-end justify-between gap-3">
                @foreach ($monthlyData as $month)
                    @php $height = $maxEnrolment > 0 ? max(4, round(($month['students'] / $maxEnrolment) * 100)) : 4; @endphp
                    <div class="flex flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[10px] font-semibold text-slate-500 dark:text-neutral-400">{{ $month['students'] }}</span>
                        <div class="w-full rounded-t-lg bg-emerald-400/80 transition-all duration-500 dark:bg-emerald-500/70" style="height: {{ $height }}%"></div>
                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-400">{{ $month['month'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</x-app-layout>

