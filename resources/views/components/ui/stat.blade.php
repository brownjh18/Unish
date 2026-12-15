@props([
    'label',
    'value',
    'icon' => 'fa-chart-simple',
    'tone' => 'accent',
    'hint' => null,
    'trend' => null,
    'trendTone' => 'up',
])

@php
    $tones = [
        'accent' => 'background-color: rgb(var(--accent-soft)); color: rgb(var(--accent-strong));',
        'emerald' => 'background-color: #ecfdf5; color: #047857;',
        'amber' => 'background-color: #fffbeb; color: #b45309;',
        'rose' => 'background-color: #fff1f2; color: #be123c;',
        'sky' => 'background-color: #f0f9ff; color: #0369a1;',
        'violet' => 'background-color: #f5f3ff; color: #6d28d9;',
        'slate' => 'background-color: #f8fafc; color: #334155;',
        'info' => 'background-color: #f0f9ff; color: #0369a1;',
    ];
    $trendClasses = $trendTone === 'down'
        ? 'text-rose-600 dark:text-rose-400'
        : 'text-emerald-600 dark:text-emerald-400';
@endphp

<div {{ $attributes->merge(['class' => 'surface p-5']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-sm font-medium text-slate-500 dark:text-neutral-400">{{ $label }}</p>
            <p class="mt-2 font-display text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $value }}</p>
            @if ($hint || $trend)
                <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                    @if ($trend)
                        <span class="font-medium {{ $trendClasses }}"><i class="fas {{ $trendTone === 'down' ? 'fa-arrow-down' : 'fa-arrow-up' }} mr-0.5 text-[10px]"></i>{{ $trend }}</span>
                    @endif
                    @if ($hint)<span class="text-slate-400 dark:text-neutral-500">{{ $hint }}</span>@endif
                </div>
            @endif
        </div>
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl" style="{{ $tones[$tone] ?? $tones['accent'] }}">
            <i class="fas {{ $icon }}"></i>
        </span>
    </div>
</div>
