@props(['tone' => 'neutral', 'dot' => false])

@php
    $map = [
        'accent' => 'background-color: rgb(var(--accent-soft)); color: rgb(var(--accent-ink));',
        'success' => 'background-color: #d1fae5; color: #047857;',
        'warning' => 'background-color: #fef3c7; color: #b45309;',
        'danger' => 'background-color: #ffe4e6; color: #be123c;',
        'info' => 'background-color: #e0f2fe; color: #0369a1;',
        'violet' => 'background-color: #ede9fe; color: #6d28d9;',
        'neutral' => 'background-color: #f1f5f9; color: #475569;',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'badge']) }} style="{{ $map[$tone] ?? $map['neutral'] }}">
    @if ($dot)
        <span class="badge-dot"></span>
    @endif
    {{ $slot }}
</span>
