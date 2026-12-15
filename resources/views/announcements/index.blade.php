@php
    $role = auth()->user()->role;
    $audienceTone = ['all' => 'accent', 'teachers' => 'violet', 'students' => 'success'];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Announcements"
        subtitle="News and updates from your school."
        icon="fa-bullhorn"
        eyebrow="{{ ucfirst($role) }} workspace"
    />

    <div class="space-y-4">
        @forelse ($announcements as $announcement)
            <x-ui.card>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-3.5">
                        <span class="icon-tile h-11 w-11"><i class="fas fa-bullhorn"></i></span>
                        <div class="min-w-0">
                            <h3 class="font-display text-base font-bold text-slate-900 dark:text-white">{{ $announcement->title }}</h3>
                            <p class="mt-0.5 text-[11px] text-slate-400">
                                {{ $announcement->author->name ?? 'School admin' }} · {{ $announcement->published_at?->diffForHumans() ?? $announcement->created_at?->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    <x-ui.badge :tone="$audienceTone[$announcement->audience] ?? 'neutral'">{{ $announcement->audience_label }}</x-ui.badge>
                </div>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-neutral-300">{{ $announcement->body }}</p>
            </x-ui.card>
        @empty
            <x-ui.card>
                <x-ui.empty-state icon="fa-bullhorn" title="No announcements" message="There are no announcements for you right now. Check back soon." />
            </x-ui.card>
        @endforelse
    </div>

    @if ($announcements->hasPages())
        <div class="mt-6">{{ $announcements->links() }}</div>
    @endif
</x-app-layout>
