@props([
    'value' => 0,
    'max' => 100,
    'label' => null,
    'hint' => null,
])

@php
    $percent = $max > 0 ? max(0, min(100, round(($value / $max) * 100))) : 0;
@endphp

<div>
    @if ($label || $hint)
        <div class="mb-1.5 flex items-center justify-between gap-3 text-xs">
            <span class="font-semibold text-slate-600 dark:text-neutral-300">{{ $label }}</span>
            <span class="text-slate-400 dark:text-neutral-500">{{ $hint ?? $percent.'%' }}</span>
        </div>
    @endif
    <div class="h-1.5 overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-800">
        <div class="accent-gradient h-full rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
    </div>
</div>
