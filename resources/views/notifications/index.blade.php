@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Notifications"
        subtitle="Stay up to date with activity across your workspace."
        icon="fa-bell"
        eyebrow="{{ ucfirst(auth()->user()->role) }} workspace"
    >
        <x-ui.button :href="route('notifications.preferences.edit')" variant="secondary" icon="fa-sliders" size="sm">Preferences</x-ui.button>
        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check-double"></i> Mark all read</button>
            </form>
        @endif
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-4">
        <div class="xl:col-span-3">
            <x-ui.card title="Inbox" :subtitle="$unreadCount.' unread · '.$notifications->total().' total'" icon="fa-inbox" :padded="false">
                <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                    @forelse ($notifications as $notification)
                        <div class="flex items-start gap-3.5 px-5 py-4 {{ $notification->read_at ? '' : 'bg-slate-50/70 dark:bg-neutral-800/40' }}">
                            <span class="icon-tile h-10 w-10 shrink-0 text-xs">
                                <i class="fas {{ ($notification->data['type'] ?? '') === 'payment' ? 'fa-receipt' : (($notification->data['type'] ?? '') === 'assignment_created' ? 'fa-tasks' : 'fa-bell') }}"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $notification->data['title'] ?? 'Notification' }}</p>
                                    @if (! $notification->read_at)
                                        <x-ui.badge tone="accent" dot>New</x-ui.badge>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600 dark:text-neutral-300">{{ $notification->data['message'] ?? '' }}</p>
                                <p class="mt-1.5 text-[11px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                            @if (! $notification->read_at)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-ghost btn-sm" title="Mark as read"><i class="fas fa-check"></i></button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <x-ui.empty-state icon="fa-bell-slash" title="No notifications" message="You're all caught up. New updates will appear here." />
                    @endforelse
                </div>
                <x-slot name="footer">{{ $notifications->links() }}</x-slot>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Inbox summary" icon="fa-chart-simple">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                        <span class="text-sm font-medium text-slate-600 dark:text-neutral-300">Unread</span>
                        <x-ui.badge :tone="$unreadCount > 0 ? 'accent' : 'neutral'">{{ $unreadCount }}</x-ui.badge>
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                        <span class="text-sm font-medium text-slate-600 dark:text-neutral-300">Total</span>
                        <x-ui.badge tone="neutral">{{ $notifications->total() }}</x-ui.badge>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Delivery preferences" subtitle="Choose what reaches your inbox." icon="fa-sliders">
                <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">Control email alerts for assignments, grades, payments and announcements.</p>
                <x-slot name="footer">
                    <x-ui.button :href="route('notifications.preferences.edit')" variant="soft" size="sm" icon="fa-gear">Manage preferences</x-ui.button>
                </x-slot>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
