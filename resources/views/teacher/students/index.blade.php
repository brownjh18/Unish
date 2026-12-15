@php
    $totalSubmissions = $students->sum('assignment_submissions_count');
@endphp

<x-app-layout>
    <x-ui.page-header
        title="My students"
        subtitle="Every learner across the classes you teach."
        icon="fa-user-graduate"
        eyebrow="Teaching workspace"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Students" :value="$students->count()" icon="fa-user-graduate" tone="accent" />
        <x-ui.stat label="Classes" :value="$classes->count()" icon="fa-layer-group" tone="violet" />
        <x-ui.stat label="Submissions" :value="$totalSubmissions" icon="fa-inbox" tone="emerald" />
    </div>

    <x-ui.card title="Student directory" subtitle="{{ $students->count() }} learners" icon="fa-users" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Classes</th>
                        <th>Subjects you teach</th>
                        <th class="text-right">Submissions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <x-ui.avatar :name="$student->name" size="sm" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $student->name }}</p>
                                        <p class="truncate text-[11px] text-slate-400">{{ $student->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($student->classes as $class)
                                        <x-ui.badge tone="neutral">{{ $class->name }}</x-ui.badge>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse (($student->taught_subjects ?? collect()) as $subject)
                                        <x-ui.badge tone="violet">{{ $subject }}</x-ui.badge>
                                    @empty
                                        <span class="text-[11px] text-slate-400">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="text-right text-sm font-semibold">{{ $student->assignment_submissions_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-ui.empty-state icon="fa-user-graduate" title="No students" message="Students from classes or subjects you teach will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
