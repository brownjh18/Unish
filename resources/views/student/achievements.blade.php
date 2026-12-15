<x-app-layout>
    <x-ui.page-header
        title="Achievements"
        subtitle="Milestones and recognitions you've earned."
        icon="fa-trophy"
        eyebrow="Student workspace"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total achievements" :value="$achievements->count()" icon="fa-trophy" tone="accent" />
        <x-ui.stat label="This year" :value="$achievements->filter(fn ($a) => optional($a->awarded_at ?? $a->created_at)->isCurrentYear())->count()" icon="fa-calendar" tone="emerald" />
        <x-ui.stat label="Latest" :value="optional($achievements->first()?->awarded_at ?? $achievements->first()?->created_at)->format('M d') ?? '—'" icon="fa-star" tone="violet" />
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($achievements as $achievement)
            <div class="surface p-5">
                <div class="flex items-start gap-3">
                    <span class="icon-tile h-11 w-11 shrink-0"><i class="fas fa-trophy"></i></span>
                    <div class="min-w-0 flex-1">
                        <p class="font-display text-lg font-bold text-slate-900 dark:text-white">{{ $achievement->title ?? $achievement->name ?? 'Achievement' }}</p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500 dark:text-neutral-400">{{ $achievement->description ?: 'Well done on this achievement.' }}</p>
                        <p class="mt-3 text-[11px] font-medium text-slate-400">{{ optional($achievement->awarded_at ?? $achievement->created_at)->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3">
                <x-ui.card>
                    <x-ui.empty-state icon="fa-trophy" title="No achievements yet" message="Keep learning — your achievements will appear here." />
                </x-ui.card>
            </div>
        @endforelse
    </div>
</x-app-layout>
