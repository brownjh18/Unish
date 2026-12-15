@php
    $tenant = auth()->user()->tenant;
    $label = $tenant?->courseLabel() ?? 'Course';
    $labelPlural = $tenant?->courseLabel(true) ?? 'Courses';
@endphp
<x-app-layout>
    <x-ui.page-header
        :title="$course->name"
        :subtitle="$course->schoolClass?->name ? $course->schoolClass->name.' ? '.($course->teacher?->name ?? 'No teacher assigned') : ($course->teacher?->name ?? 'No teacher assigned')"
        icon="fa-book-open"
        :eyebrow="$label.' detail'"
    >
        <x-ui.button :href="route('admin.courses.index')" variant="secondary" icon="fa-arrow-left" size="sm">All {{ strtolower($labelPlural) }}</x-ui.button>
        <x-ui.button :href="route('admin.courses.edit', $course)" variant="primary" icon="fa-pen" size="sm">Edit</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Class" :value="$course->schoolClass?->name ?? 'Unassigned'" icon="fa-layer-group" tone="accent" />
        <x-ui.stat label="Teacher" :value="($course->teacher?->name ?? 'Unassigned').($course->coTeacher ? ' + '.$course->coTeacher->name : '')" icon="fa-chalkboard-user" tone="violet" />
        <x-ui.stat label="Assignments" :value="$course->assignments->count()" icon="fa-tasks" tone="emerald" />
        <x-ui.stat label="Enrolled students" :value="$course->students->count()" icon="fa-user-graduate" tone="amber" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Enrolled students" :subtitle="$course->is_compulsory ? 'Compulsory '.$label.' ? all class students have access. Explicit enrollments are optional.' : 'Students enrolled in this '.$label.'.'" icon="fa-user-graduate" :padded="false">
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead><tr><th>Student</th><th>Email</th><th class="text-right">Action</th></tr></thead>
                    <tbody>
                        @forelse ($course->students as $student)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <x-ui.avatar :name="$student->name" size="sm" />
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $student->name }}</span>
                                    </div>
                                </td>
                                <td class="text-xs text-slate-500">{{ $student->email }}</td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('admin.courses.unenroll', [$course, $student]) }}" onsubmit="return confirm('Remove this student from the {{ strtolower($label) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400"><i class="fas fa-user-minus mr-1"></i> Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><x-ui.empty-state icon="fa-user-graduate" :title="'No students enrolled'" :message="$course->is_compulsory ? 'This is a compulsory '.$label.' ? all class students can access it.' : 'Enroll students to give them access to this '.$label.'.'" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div class="space-y-6">
            <x-ui.card title="Enroll student" icon="fa-user-plus">
                <form method="POST" action="{{ route('admin.courses.enroll', $course) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="student_id" class="field-label">Student</label>
                        <select id="student_id" name="student_id" class="field-select" required>
                            <option value="">Select student</option>
                            @if ($availableStudents->isNotEmpty())
                                <optgroup label="Class students">
                                    @foreach ($availableStudents as $student)
                                        <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @php $other = $allSchoolStudents->whereNotIn('id', $availableStudents->pluck('id')); @endphp
                            @if ($other->isNotEmpty())
                                <optgroup label="Other school students">
                                    @foreach ($other as $student)
                                        <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                    </div>
                    <x-ui.button type="submit" variant="primary" icon="fa-user-plus" class="w-full">Enroll student</x-ui.button>
                </form>
            </x-ui.card>

            <x-ui.card title="{{ $label }} details" icon="fa-circle-info">
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Type</dt><dd><x-ui.badge :tone="$course->is_compulsory ? 'amber' : 'neutral'">{{ $course->is_compulsory ? 'Core/Compulsory' : 'Elective' }}</x-ui.badge></dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Curriculum</dt><dd class="font-medium text-slate-900 dark:text-white">{{ $course->curriculum ?: '-' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Description</dt><dd class="text-right text-slate-700 dark:text-neutral-300">{{ $course->description ?: '-' }}</dd></div>
                </dl>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
