@props([
    'name' => null,
    'url' => null,
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'h-8 w-8 text-xs',
        'md' => 'h-10 w-10 text-sm',
        'lg' => 'h-12 w-12 text-base',
        'xl' => 'h-16 w-16 text-xl',
    ];
    $initial = $name ? strtoupper(mb_substr(trim($name), 0, 1)) : '?';
@endphp

@if ($url)
    <img src="{{ $url }}" alt="{{ $name }}" class="{{ $sizes[$size] ?? $sizes['md'] }} shrink-0 rounded-full object-cover ring-2 ring-white/70 dark:ring-neutral-800">
@else
    <span class="accent-gradient {{ $sizes[$size] ?? $sizes['md'] }} flex shrink-0 items-center justify-center rounded-full font-bold text-white shadow-sm">
        {{ $initial }}
    </span>
@endif
