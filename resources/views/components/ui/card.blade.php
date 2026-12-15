@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'padded' => true,
])

<section {{ $attributes->merge(['class' => 'surface']) }}>
    @if ($title || isset($actions))
        <header class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 dark:border-neutral-800 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="flex min-w-0 items-start gap-3">
                @if ($icon)
                    <span class="icon-tile mt-0.5 h-9 w-9 shrink-0 text-xs"><i class="fas {{ $icon }}"></i></span>
                @endif
                <div class="min-w-0">
                    <h2 class="font-display text-base font-semibold text-slate-900 dark:text-white">{{ $title }}</h2>
                    @if ($subtitle)
                        <p class="mt-0.5 text-sm text-slate-500 dark:text-neutral-400">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @isset($actions)
                <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div class="{{ $padded ? 'p-5 sm:p-6' : '' }}">{{ $slot }}</div>

    @isset($footer)
        <div class="border-t border-slate-100 px-5 py-4 dark:border-neutral-800 sm:px-6">{{ $footer }}</div>
    @endisset
</section>
