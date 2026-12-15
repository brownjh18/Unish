@props([
    'icon' => 'fa-inbox',
    'title' => 'Nothing here yet',
    'message' => null,
])

<div class="flex flex-col items-center justify-center px-6 py-14 text-center">
    <span class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl ring-1 ring-black/5 dark:ring-white/10" style="background: linear-gradient(180deg, rgb(var(--accent-soft)) 0%, rgb(var(--accent-tint)) 100%); color: rgb(var(--accent-strong));">
        <i class="fas {{ $icon }} text-lg"></i>
    </span>
    <h3 class="font-display text-base font-bold text-slate-900 dark:text-white">{{ $title }}</h3>
    @if ($message)
        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500 dark:text-neutral-400">{{ $message }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
