<x-app-layout>
    <x-ui.page-header
        :title="$gradingScale->name"
        subtitle="Grading band details."
        icon="fa-ranking-star"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.grading.edit', $gradingScale)" variant="secondary" icon="fa-pen" size="sm">Edit</x-ui.button>
        <x-ui.button :href="route('admin.grading.index')" variant="ghost" icon="fa-arrow-left" size="sm">All scales</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Band details" icon="fa-circle-info">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 px-4 py-3 dark:bg-neutral-800/60">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Grade</dt>
                    <dd class="font-display mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">{{ $gradingScale->grade }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 px-4 py-3 dark:bg-neutral-800/60">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Scale type</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ ucfirst($gradingScale->scale_type) }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 px-4 py-3 dark:bg-neutral-800/60">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Score range</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ number_format($gradingScale->min_score, 1) }} – {{ number_format($gradingScale->max_score, 1) }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 px-4 py-3 dark:bg-neutral-800/60">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Default scale</dt>
                    <dd class="mt-1"><x-ui.badge :tone="$gradingScale->is_default ? 'success' : 'neutral'">{{ $gradingScale->is_default ? 'Yes' : 'No' }}</x-ui.badge></dd>
                </div>
            </dl>
            @if ($gradingScale->description)
                <div class="mt-4 rounded-xl border border-slate-200 px-4 py-3 text-sm leading-relaxed text-slate-600 dark:border-neutral-700 dark:text-neutral-300">
                    {{ $gradingScale->description }}
                </div>
            @endif
        </x-ui.card>

        <x-ui.card title="Actions" icon="fa-bolt">
            <div class="space-y-2">
                <x-ui.button :href="route('admin.grading.edit', $gradingScale)" variant="primary" icon="fa-pen" class="w-full">Edit band</x-ui.button>
                <form method="POST" action="{{ route('admin.grading.destroy', $gradingScale) }}" onsubmit="return confirm('Delete this grading scale?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary w-full text-rose-600 dark:text-rose-400"><i class="fas fa-trash"></i> Delete band</button>
                </form>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
