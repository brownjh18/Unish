@php
    $completion = $totalAssignments > 0 ? round(($graded / max($totalAssignments, 1)) * 100, 1) : 0;
@endphp

<x-app-layout>
    <x-print.header title="School Reports Summary" subtitle="Academic and operational overview" :meta="['Students' => $totalStudents, 'Teachers' => $totalTeachers, 'Attendance' => ($attendanceRate !== null ? $attendanceRate.'%' : 'N/A')]" />
    <div class="print:hidden">
    <x-ui.page-header
        title="Reports"
        subtitle="School-wide academic and operational reporting."
        icon="fa-file-export"
        eyebrow="School workspace"
    >
        <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Print</button>
        <x-ui.button :href="route('admin.analytics')" variant="secondary" icon="fa-chart-pie" size="sm">Analytics</x-ui.button>
        <x-ui.button :href="route('admin.finance.analytics')" variant="primary" icon="fa-chart-line" size="sm">Finance report</x-ui.button>
    </x-ui.page-header>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 print:grid-cols-4">
        <x-ui.stat label="Students" :value="$totalStudents" icon="fa-user-graduate" tone="accent" />
        <x-ui.stat label="Teachers" :value="$totalTeachers" icon="fa-chalkboard-user" tone="violet" />
        <x-ui.stat label="Average grade" :value="$averageGrade ? number_format($averageGrade, 1).'%' : 'â€”'" icon="fa-ranking-star" tone="emerald" hint="Assignments & exams" />
        <x-ui.stat label="Attendance rate" :value="$attendanceRate !== null ? $attendanceRate.'%' : 'â€”'" icon="fa-clipboard-check" tone="sky" hint="Recorded attendance" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3 print:grid-cols-1">
        <x-ui.card class="xl:col-span-2 print:col-span-1" title="Class breakdown" subtitle="Enrolment and course load by class" icon="fa-layer-group" :padded="false">
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead><tr><th>Class</th><th class="text-center">Students</th><th class="text-center">Courses</th><th class="text-right">Fill rate</th></tr></thead>
                    <tbody>
                        @forelse ($classBreakdown as $class)
                            <tr>
                                <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $class->name }}</td>
                                <td class="text-center">{{ $class->students_count }}</td>
                                <td class="text-center">{{ $class->courses_count }}</td>
                                <td class="text-right">
                                    <div class="ml-auto w-28"><x-ui.progress :value="$class->students_count" :max="max($class->students_count, 40)" /></div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty-state icon="fa-layer-group" title="No classes" message="Add classes to see the breakdown." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div class="space-y-6">
            <x-ui.card title="Grading summary" icon="fa-ranking-star">
                <div class="space-y-4">
                    <div>
                        <div class="mb-1 flex items-center justify-between text-xs text-slate-500"><span>Assignment average</span><span class="font-semibold text-slate-700 dark:text-neutral-200">{{ $assignmentAverage ? number_format($assignmentAverage,1).'%' : '?' }}</span></div>
                        <x-ui.progress :value="$assignmentAverage ?? 0" :max="100" />
                    </div>
                    <div>
                        <div class="mb-1 flex items-center justify-between text-xs text-slate-500"><span>Exam average</span><span class="font-semibold text-slate-700 dark:text-neutral-200">{{ $examAverage ? number_format($examAverage,1).'%' : '?' }}</span></div>
                        <x-ui.progress :value="$examAverage ?? 0" :max="100" />
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3 text-center">
                    <div class="rounded-xl bg-slate-50 px-3 py-3 dark:bg-neutral-800/60">
                        <p class="text-lg font-bold text-slate-900 dark:text-white">{{ $graded }}/{{ $totalAssignments }}</p>
                        <p class="text-[11px] text-slate-500">Assignments graded</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-3 dark:bg-neutral-800/60">
                        <p class="text-lg font-bold text-slate-900 dark:text-white">{{ $examResultsCount }}/{{ $totalExams }}</p>
                        <p class="text-[11px] text-slate-500">Exam results</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Export data" subtitle="Download CSV files" icon="fa-download" class="print:hidden">
                <div class="space-y-2">
                    @foreach ([['exports.users', 'Users', 'fa-users'], ['exports.invoices', 'Invoices', 'fa-file-invoice'], ['exports.payments', 'Payments', 'fa-receipt']] as [$route, $label, $icon])
                        <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800">
                            <i class="fas {{ $icon }} text-xs text-slate-400"></i>
                            {{ $label }}
                            <i class="fas fa-arrow-down ml-auto text-[10px] text-slate-400"></i>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>

