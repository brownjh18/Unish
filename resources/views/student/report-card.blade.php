@php
    $gradeTone = fn ($grade) => in_array($grade, ['A', 'B']) ? 'success' : (in_array($grade, ['C', 'D']) ? 'warning' : ($grade === 'F' ? 'danger' : 'neutral'));
    $overallGrade = $overallAverage === null
        ? null
        : ($overallAverage >= 90 ? 'A' : ($overallAverage >= 80 ? 'B' : ($overallAverage >= 70 ? 'C' : ($overallAverage >= 60 ? 'D' : 'F'))));
@endphp

<x-app-layout>
    <x-print.header title="Student Report Card" :subtitle="$student->name . ' ? ' . now()->format('M d, Y')" :student="$student" :meta="['Overall average' => $overallAverage ? number_format($overallAverage,1).'%' : 'N/A', 'Overall grade' => $overallGrade ?? 'N/A']" />
    <div class="print:hidden">
    <x-ui.page-header
        title="Report card"
        subtitle="A consolidated view of your academic performance across all courses."
        icon="fa-file-lines"
        eyebrow="Student workspace"
    >
        <x-ui.button :href="route('student.grades.index')" variant="secondary" icon="fa-ranking-star" size="sm">All grades</x-ui.button>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Print</button>
    </x-ui.page-header>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3 print:grid-cols-3">
        <x-ui.stat label="Courses" :value="$courseResults->count()" icon="fa-book-open" tone="accent" />
        <x-ui.stat label="Overall average" :value="$overallAverage ? number_format($overallAverage, 1).'%' : '—'" icon="fa-chart-line" tone="emerald" />
        <x-ui.stat label="Overall grade" :value="$overallGrade ?? '—'" icon="fa-award" tone="violet" />
    </div>

    <x-ui.card title="Course results" subtitle="{{ $student->name }} · generated {{ now()->format('M d, Y') }}" icon="fa-file-lines" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Teacher</th>
                        <th class="text-center">Assignments</th>
                        <th class="text-center">Assignment avg</th>
                        <th class="text-center">Exams</th>
                        <th class="text-center">Exam avg</th>
                        <th class="text-right">Overall</th>
                        <th class="text-right">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courseResults as $result)
                        <tr>
                            <td>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $result['course']->name }}</p>
                            </td>
                            <td class="text-xs text-slate-500">{{ $result['course']->teacher->name ?? '—' }}</td>
                            <td class="text-center text-sm">{{ $result['assignments'] }}</td>
                            <td class="text-center text-sm">{{ $result['assignment_average'] ? number_format($result['assignment_average'], 1).'%' : '—' }}</td>
                            <td class="text-center text-sm">{{ $result['exams'] }}</td>
                            <td class="text-center text-sm">{{ $result['exam_average'] ? number_format($result['exam_average'], 1) : '—' }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $result['overall'] ? number_format($result['overall'], 1).'%' : '—' }}</span>
                                </div>
                                <x-ui.progress class="mt-1" :value="$result['overall'] ?? 0" />
                            </td>
                            <td class="text-right"><x-ui.badge :tone="$gradeTone($result['grade'])">{{ $result['grade'] ?? '—' }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><x-ui.empty-state icon="fa-file-lines" title="No results yet" message="Your report card will populate once assignments and exams are graded." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2 print:grid-cols-2">
        <x-ui.card title="Grading key" icon="fa-circle-info">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ([['A', '90 – 100%', 'success'], ['B', '80 – 89%', 'success'], ['C', '70 – 79%', 'warning'], ['D', '60 – 69%', 'warning'], ['F', 'Below 60%', 'danger']] as [$grade, $range, $tone])
                    <div class="rounded-xl border border-slate-200 px-3 py-2.5 text-center dark:border-neutral-700">
                        <x-ui.badge :tone="$tone">{{ $grade }}</x-ui.badge>
                        <p class="mt-1.5 text-[11px] font-medium text-slate-500 dark:text-neutral-400">{{ $range }}</p>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card title="Need help?" subtitle="Talk to your teachers about your progress" icon="fa-circle-question" class="print:hidden">
            <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                If a mark looks incorrect, reach out to the teacher for that course. You can also contact your school administrator through the help centre.
            </p>
            <x-slot name="footer">
                <x-ui.button :href="route('help.index')" variant="soft" size="sm" icon="fa-life-ring">Visit help centre</x-ui.button>
            </x-slot>
        </x-ui.card>
    </div>
</x-app-layout>
