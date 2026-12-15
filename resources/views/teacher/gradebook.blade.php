@php
    $gradeFor = function ($studentId, $assignmentId) use ($submissions) {
        $submission = $submissions->get($studentId.'-'.$assignmentId);

        return $submission?->grade;
    };
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Gradebook"
        subtitle="See every learner's marks across your assignments."
        icon="fa-table-list"
        eyebrow="Teaching workspace"
    >
        <form method="GET" action="{{ route('teacher.gradebook') }}" class="flex items-center gap-2">
            <select name="course_id" onchange="this.form.submit()" class="field-input !w-auto !py-2 text-xs">
                @foreach ($courses as $option)
                    <option value="{{ $option->id }}" @selected($course && $course->id === $option->id)>{{ $option->name }} — {{ $option->schoolClass->name ?? 'No class' }}</option>
                @endforeach
            </select>
        </form>
    </x-ui.page-header>

    @if (! $course)
        <x-ui.card>
            <x-ui.empty-state icon="fa-table-list" title="No courses assigned" message="You need at least one course before a gradebook can be built." />
        </x-ui.card>
    @else
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-4">
            <x-ui.stat label="Course" :value="Str::limit($course->name, 18)" icon="fa-book-open" tone="accent" :hint="$course->schoolClass->name ?? 'No class'" />
            <x-ui.stat label="Students" :value="$students->count()" icon="fa-user-graduate" tone="emerald" />
            <x-ui.stat label="Assignments" :value="$assignments->count()" icon="fa-tasks" tone="violet" />
            <x-ui.stat label="Exams" :value="$exams->count()" icon="fa-file-pen" tone="amber" />
        </div>

        <x-ui.card :title="$course->name.' gradebook'" subtitle="Marks are shown as a percentage" icon="fa-table-list" :padded="false">
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th class="sticky left-0 z-10 bg-slate-50/95 dark:bg-neutral-950/95">Student</th>
                            @foreach ($assignments as $assignment)
                                <th class="text-center">{{ Str::limit($assignment->title, 16) }}</th>
                            @endforeach
                            <th class="text-right">Average</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            @php
                                $grades = $assignments->map(fn ($assignment) => $gradeFor($student->id, $assignment->id))->filter(fn ($grade) => $grade !== null);
                                $average = $grades->count() ? $grades->avg() : null;
                            @endphp
                            <tr>
                                <td class="sticky left-0 z-10 bg-white dark:bg-neutral-900">
                                    <div class="flex items-center gap-2.5">
                                        <x-ui.avatar :name="$student->name" size="sm" />
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $student->name }}</span>
                                    </div>
                                </td>
                                @foreach ($assignments as $assignment)
                                    @php $grade = $gradeFor($student->id, $assignment->id); @endphp
                                    <td class="text-center">
                                        @if ($grade !== null)
                                            <span class="font-semibold {{ $grade >= 50 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ rtrim(rtrim(number_format((float)$grade, 2), '0'), '.') }}</span>
                                        @else
                                            <span class="text-slate-300 dark:text-neutral-600">—</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-right">
                                    <x-ui.badge :tone="$average === null ? 'neutral' : ($average >= 50 ? 'success' : 'danger')">
                                        {{ $average === null ? 'No marks' : number_format($average, 1).'%' }}
                                    </x-ui.badge>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ $assignments->count() + 2 }}"><x-ui.empty-state icon="fa-user-graduate" title="No students" message="This class has no learners enrolled." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <x-ui.card :title="$course->name.' exam grades'" subtitle="Marks recorded by exam" icon="fa-file-pen" :padded="false" class="mt-6">
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th class="sticky left-0 z-10 bg-slate-50/95 dark:bg-neutral-950/95">Student</th>
                            @foreach ($exams as $exam)
                                <th class="text-center">{{ Str::limit($exam->title, 16) }}</th>
                            @endforeach
                            <th class="text-right">Average</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            @php
                                $examMarks = $exams->map(function ($exam) use ($student, $examResults) {
                                    $r = $examResults->get($student->id.'-'.$exam->id);
                                    if (! $r || $r->marks_obtained === null || ! $exam->total_marks) return null;
                                    return ($r->marks_obtained / $exam->total_marks) * 100;
                                })->filter(fn ($v) => $v !== null);
                                $examAvg = $examMarks->count() ? $examMarks->avg() : null;
                            @endphp
                            <tr>
                                <td class="sticky left-0 z-10 bg-white dark:bg-neutral-900">
                                    <div class="flex items-center gap-2.5">
                                        <x-ui.avatar :name="$student->name" size="sm" />
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $student->name }}</span>
                                    </div>
                                </td>
                                @foreach ($exams as $exam)
                                    @php $r = $examResults->get($student->id.'-'.$exam->id); @endphp
                                    <td class="text-center">
                                        @if ($r && $r->marks_obtained !== null)
                                            <span class="font-semibold text-slate-700 dark:text-neutral-200">{{ $r->marks_obtained }}/{{ $exam->total_marks ?? '?' }}</span>
                                            @if ($r->grade)
                                                <div class="text-[10px] text-slate-400">{{ $r->grade }}</div>
                                            @endif
                                        @else
                                            <span class="text-slate-300 dark:text-neutral-600">?</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-right">
                                    <x-ui.badge :tone="$examAvg === null ? 'neutral' : ($examAvg >= 50 ? 'success' : 'danger')">
                                        {{ $examAvg === null ? 'No marks' : number_format($examAvg, 1).'%' }}
                                    </x-ui.badge>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ $exams->count() + 2 }}"><x-ui.empty-state icon="fa-user-graduate" title="No students" message="This class has no learners enrolled." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    @endif
</x-app-layout>
