@php
    $typeTone = ['percentage' => 'accent', 'letter' => 'violet', 'gpa' => 'sky'];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Grading scales"
        subtitle="Define how marks convert into grades across your school."
        icon="fa-ranking-star"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.grading.create')" variant="primary" icon="fa-plus" size="sm">Add scale</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Scales" :value="$gradingScales->count()" icon="fa-ranking-star" tone="accent" />
        <x-ui.stat label="Grade bands" :value="$gradingScales->pluck('grade')->unique()->count()" icon="fa-layer-group" tone="violet" />
        <x-ui.stat label="Default scale" :value="$gradingScales->firstWhere('is_default', true)?->name ?? 'None'" icon="fa-star" tone="amber" />
    </div>

    <x-ui.card title="All grading scales" :subtitle="$gradingScales->count().' bands'" icon="fa-ranking-star" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Grade</th>
                        <th>Range</th>
                        <th>Default</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gradingScales as $scale)
                        <tr>
                            <td>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $scale->name }}</p>
                                @if ($scale->description)
                                    <p class="max-w-[18rem] truncate text-[11px] text-slate-400">{{ $scale->description }}</p>
                                @endif
                            </td>
                            <td><x-ui.badge :tone="$typeTone[$scale->scale_type] ?? 'neutral'">{{ ucfirst($scale->scale_type) }}</x-ui.badge></td>
                            <td><span class="font-display text-lg font-extrabold text-slate-900 dark:text-white">{{ $scale->grade }}</span></td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ number_format($scale->min_score, 1) }} – {{ number_format($scale->max_score, 1) }}</td>
                            <td>
                                @if ($scale->is_default)
                                    <x-ui.badge tone="success" dot>Default</x-ui.badge>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.grading.show', $scale) }}" class="btn btn-ghost btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.grading.edit', $scale) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.grading.destroy', $scale) }}" onsubmit="return confirm('Delete this grading scale?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-ranking-star" title="No grading scales" message="Add your first grade band to define how marks are scored." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
