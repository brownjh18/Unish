@props([
    'href' => null,
    'variant' => 'primary',
    'icon' => null,
    'size' => 'md',
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'ghost' => 'btn-ghost',
        'danger' => 'btn-danger',
        'soft' => 'btn-soft',
    ];
    $classes = 'btn '.($variants[$variant] ?? $variants['primary']).($size === 'sm' ? ' btn-sm' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<i class="fas {{ $icon }}"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<i class="fas {{ $icon }}"></i>@endif
        {{ $slot }}
    </button>
@endif
