@php
    $channels = [
        ['email_assignments', 'fa-tasks', 'Assignment alerts', 'Get an email when a new assignment is posted or due.'],
        ['email_grades', 'fa-ranking-star', 'Grade alerts', 'Be notified when your work has been graded.'],
        ['email_payments', 'fa-receipt', 'Payment alerts', 'Receive receipts and payment reminders.'],
        ['email_announcements', 'fa-bullhorn', 'Announcements', 'Hear about school news and important updates.'],
        ['sms_urgent', 'fa-comment-sms', 'Urgent SMS', 'Critical alerts sent by text message where supported.'],
    ];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Notification preferences"
        subtitle="Choose how and when Unish reaches you."
        icon="fa-sliders"
        eyebrow="{{ ucfirst(auth()->user()->role) }} workspace"
    >
        <x-ui.button :href="route('notifications.index')" variant="secondary" icon="fa-arrow-left" size="sm">Inbox</x-ui.button>
    </x-ui.page-header>

    <div class="mx-auto max-w-3xl">
        <x-ui.card title="Email & SMS channels" subtitle="Changes take effect immediately" icon="fa-bell">
            <form method="POST" action="{{ route('notifications.preferences.update') }}" class="space-y-3">
                @csrf
                @method('PUT')

                @foreach ($channels as [$field, $icon, $label, $description])
                    <label class="flex cursor-pointer items-start gap-3.5 rounded-xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-neutral-700 dark:hover:bg-neutral-800/60">
                        <input type="checkbox" name="{{ $field }}" value="1" @checked($pref->$field)
                               class="mt-0.5 h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20 dark:border-neutral-600 dark:bg-neutral-900">
                        <span class="icon-tile h-9 w-9 shrink-0 text-xs"><i class="fas {{ $icon }}"></i></span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-slate-900 dark:text-white">{{ $label }}</span>
                            <span class="mt-0.5 block text-xs leading-relaxed text-slate-500 dark:text-neutral-400">{{ $description }}</span>
                        </span>
                    </label>
                @endforeach

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4 dark:border-neutral-800">
                    <x-ui.button :href="route('notifications.index')" variant="secondary">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save preferences</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>
