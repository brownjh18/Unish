@props([
    'title',
    'subtitle' => null,
    'icon' => 'fa-gauge-high',
    'eyebrow' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 border-b border-slate-200 pb-5 dark:border-neutral-800 sm:flex-row sm:items-center sm:justify-between']) }}>
    <div class="flex min-w-0 items-start gap-3">
        <span class="icon-tile mt-0.5 h-11 w-11 shrink-0 rounded-xl text-base"><i class="fas {{ $icon }}"></i></span>
        <div class="min-w-0">
            @if ($eyebrow)
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] accent-text">{{ $eyebrow }}</p>
            @endif
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    @if (! $slot->isEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
