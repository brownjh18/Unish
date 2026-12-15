@php
    $tenant = auth()->user()->tenant;
    $label = $tenant?->courseLabel() ?? 'Course';
    $labelPlural = $tenant?->courseLabel(true) ?? 'Courses';
    $canEnroll = $canEnroll ?? false;
    $canUnenroll = $canUnenroll ?? false;
    $enrolled = $enrolled ?? true;
@endphp
<x-app-layout>
    <x-ui.page-header
        :title="$course->name"
        :subtitle="($course->schoolClass->name ?? 'Class').' ? '.($course->teacher->name ?? 'No teacher')"
        icon="fa-book-open"
        eyebrow="Student workspace"
    >
        <x-ui.button :href="route('student.courses.index')" variant="secondary" icon="fa-arrow-left" size="sm">All {{ strtolower($labelPlural) }}</x-ui.button>
        @if ($canEnroll)
            <form method="POST" action="{{ route('student.courses.enroll', $course) }}">
                @csrf
                <x-ui.button type="submit" variant="primary" icon="fa-plus" size="sm">Enrol in {{ strtolower($label) }}</x-ui.button>
            </form>
        @endif
        @if ($canUnenroll)
            <form method="POST" action="{{ route('student.courses.unenroll', $course) }}" onsubmit="return confirm('Unenroll from this {{ strtolower($label) }}?');">
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" variant="secondary" icon="fa-user-minus" size="sm">Unenroll</x-ui.button>
            </form>
        @endif
    </x-ui.page-header>

    @if ($canEnroll)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200">
            <i class="fas fa-circle-info mr-1.5"></i> This {{ strtolower($label) }} is available for your class. Enrol to access assignments and materials.
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="{{ $label }} overview" icon="fa-circle-info">
                <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">{{ $course->description ?: 'No description provided for this '.$label.'.' }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @if ($course->curriculum)
                        <x-ui.badge tone="info">{{ $course->curriculum }}</x-ui.badge>
                    @endif
                    <x-ui.badge :tone="$course->is_compulsory ? 'amber' : 'neutral'">{{ $course->is_compulsory ? 'Core '.$label : 'Elective' }}</x-ui.badge>
                    @if ($enrolled)
                        <x-ui.badge tone="success">Enrolled</x-ui.badge>
                    @endif
                </div>
            </x-ui.card>

            <x-ui.card title="Assignments" :subtitle="$assignments->count().' assignments'" icon="fa-tasks" :padded="false">
                <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                    @forelse ($assignments as $assignment)
                        <a href="{{ route('student.assignments.show', $assignment) }}" class="flex items-center gap-3 px-5 py-4 transition hover:bg-slate-50 dark:hover:bg-neutral-800/60">
                            <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-file-pen"></i></span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $assignment->title }}</span>
                                <span class="block text-xs text-slate-500 dark:text-neutral-400">Due {{ optional($assignment->due_date)->format('M d, Y') ?? '?' }}</span>
                            </span>
                            <i class="fas fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    @empty
                        <x-ui.empty-state icon="fa-tasks" title="No assignments" :message="$canEnroll ? 'Enrol to see assignments for this '.strtolower($label).'.' : 'No assignments have been posted for this '.strtolower($label).' yet.'" />
                    @endforelse
                </div>
            </x-ui.card>

            <x-ui.card title="Exams" :subtitle="$exams->count().' exams'" icon="fa-file-circle-check" :padded="false">
                <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                    @forelse ($exams as $exam)
                        <a href="{{ route('student.exams.show', $exam) }}" class="flex items-center gap-3 px-5 py-4 transition hover:bg-slate-50 dark:hover:bg-neutral-800/60">
                            <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-file-pen"></i></span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $exam->title }}</span>
                                <span class="block text-xs text-slate-500 dark:text-neutral-400">{{ optional($exam->exam_date)->format('M d, Y') ?? 'Date TBA' }} @if($exam->duration) ? {{ $exam->duration }} min @endif</span>
                            </span>
                            <i class="fas fa-chevron-right text-[10px] text-slate-400"></i>
                        </a>
                    @empty
                        <x-ui.empty-state icon="fa-file-circle-check" title="No exams" :message="$canEnroll ? 'Enrol to see exams for this '.strtolower($label).'.' : 'No exams have been scheduled for this '.strtolower($label).' yet.'" />
                    @endforelse
                </div>
            </x-ui.card>
        </div>

        <x-ui.card title="{{ $label }} details" icon="fa-circle-info">
            <dl class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Teacher</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">{{ $course->teacher->name ?? '?' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Class</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">{{ $course->schoolClass->name ?? '?' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Assignments</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">{{ $assignments->count() }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Exams</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">{{ $exams->count() }}</dd>
                </div>
            </dl>
        </x-ui.card>
    </div>
</x-app-layout>
