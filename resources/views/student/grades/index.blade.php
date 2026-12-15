@php
    $assignmentAvg = $submissions->avg('grade');
    $examResults = $examResults ?? collect();
    $examCount = $examResults->count();
    $totalGraded = $submissions->count() + $examCount;
@endphp

<x-app-layout>
    <x-print.header title="Student Grades Report" :subtitle="$student->name ?? auth()->user()->name" :student="$student ?? auth()->user()" :meta="['Assignment avg' => $assignmentAvg ? number_format($assignmentAvg,1).'%' : 'N/A', 'Exam results' => $examCount]" />
    <div class="print:hidden">
    <x-ui.page-header
        title="My grades"
        subtitle="All your graded assignments, exams, and teacher feedback."
        icon="fa-ranking-star"
        eyebrow="Student workspace"
    >
        <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Print</button>
        <x-ui.button :href="route('student.report-card')" variant="primary" icon="fa-file-lines" size="sm">Report card</x-ui.button>
    </x-ui.page-header>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3 print:grid-cols-3">
        <x-ui.stat label="Assignment average" :value="$assignmentAvg ? number_format($assignmentAvg, 1).'%' : '?'" icon="fa-chart-line" tone="accent" />
        <x-ui.stat label="Assignments graded" :value="$submissions->count()" icon="fa-tasks" tone="emerald" />
        <x-ui.stat label="Exam results" :value="$examCount" icon="fa-file-pen" tone="violet" />
    </div>

    <div class="space-y-6">
        <x-ui.card title="Assignment grades" :subtitle="$submissions->count().' graded'" icon="fa-tasks" :padded="false">
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Course</th>
                            <th>Submitted</th>
                            <th class="text-center">Grade</th>
                            <th>Feedback</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($submissions as $submission)
                            @php
                                $tone = $submission->grade >= 80 ? 'success' : ($submission->grade >= 60 ? 'warning' : 'danger');
                            @endphp
                            <tr>
                                <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $submission->assignment->title ?? 'Assignment' }}</td>
                                <td class="text-xs text-slate-500">{{ $submission->assignment->course->name ?? 'N/A' }}</td>
                                <td class="text-xs text-slate-500">{{ optional($submission->submitted_at)->format('M d, Y') ?? '?' }}</td>
                                <td class="text-center"><x-ui.badge :tone="$tone">{{ rtrim(rtrim(number_format((float)$submission->grade, 2), '0'), '.') }}%</x-ui.badge></td>
                                <td class="max-w-[18rem] truncate text-xs text-slate-500">{{ $submission->feedback ?: '?' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-ui.empty-state icon="fa-tasks" title="No assignment grades yet" message="Your graded assignments will appear here." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <x-ui.card title="Exam grades" :subtitle="$examCount.' recorded'" icon="fa-file-pen" :padded="false">
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th class="text-center">Marks</th>
                            <th class="text-center">Grade</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($examResults as $result)
                            <tr>
                                <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $result->exam->title ?? 'Exam' }}</td>
                                <td class="text-xs text-slate-500">{{ $result->exam->course->name ?? 'N/A' }}</td>
                                <td class="text-xs text-slate-500">{{ optional($result->exam->exam_date)->format('M d, Y') ?? '?' }}</td>
                                <td class="text-center text-sm font-semibold text-slate-900 dark:text-white">{{ $result->marks_obtained ?? '?' }} / {{ $result->exam->total_marks ?? '?' }}</td>
                                <td class="text-center"><x-ui.badge tone="accent">{{ $result->grade ?: '?' }}</x-ui.badge></td>
                                <td class="max-w-[18rem] truncate text-xs text-slate-500">{{ $result->remarks ?: '?' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-ui.empty-state icon="fa-file-pen" title="No exam grades yet" message="Your exam results will appear here once recorded." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
