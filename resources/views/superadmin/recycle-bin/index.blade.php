<x-app-layout>
    <x-ui.page-header
        title="Recycle bin"
        subtitle="Deleted schools are kept here. Their data is preserved and their email addresses can be reused for new accounts."
        icon="fa-trash-arrow-up"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.tenants.index')" variant="secondary" icon="fa-school" size="sm">All schools</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="Deleted schools" :subtitle="$entries->total().' in recycle bin'" icon="fa-trash-can" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Emails (now reusable)</th>
                        <th class="text-center">Users</th>
                        <th>Deleted</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr>
                            <td>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $entry->school_name }}</p>
                                <p class="text-[11px] text-slate-400">Tenant ID: {{ $entry->tenant_id }}</p>
                            </td>
                            <td class="text-xs text-slate-500">
                                <div>{{ $entry->school_email ?: '—' }}</div>
                                @if($entry->admin_email)
                                    <div class="text-[11px] text-slate-400">Admin: {{ $entry->admin_email }}</div>
                                @endif
                            </td>
                            <td class="text-center text-sm font-semibold">{{ $entry->users_count }}</td>
                            <td class="text-xs text-slate-500">
                                <div>{{ $entry->deleted_at?->format('M d, Y H:i') }}</div>
                                <div class="text-[11px] text-slate-400">{{ $entry->deleted_at?->diffForHumans() }}</div>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <form method="POST" action="{{ route('superadmin.recycle-bin.restore', $entry) }}" onsubmit="return confirm('Restore this school and its data? Original emails will be restored when available.')">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm" title="Restore"><i class="fas fa-rotate-left mr-1"></i> Restore</button>
                                    </form>
                                    <form method="POST" action="{{ route('superadmin.recycle-bin.purge', $entry) }}" onsubmit="return confirm('Permanently delete this school and all its data? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete permanently"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-trash-can" title="Recycle bin is empty" message="Deleted schools will appear here so you can restore them or remove them permanently." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-slot name="footer">{{ $entries->links() }}</x-slot>
    </x-ui.card>

    @if($restored->isNotEmpty())
        <div class="mt-6">
            <x-ui.card title="Recently restored" icon="fa-clock-rotate-left" :padded="false">
                <div class="overflow-x-auto">
                    <table class="table-premium">
                        <thead>
                            <tr>
                                <th>School</th>
                                <th>Deleted</th>
                                <th>Restored</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($restored as $entry)
                                <tr>
                                    <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $entry->school_name }}</td>
                                    <td class="text-xs text-slate-500">{{ $entry->deleted_at?->format('M d, Y H:i') }}</td>
                                    <td class="text-xs text-slate-500">{{ $entry->restored_at?->format('M d, Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>
    @endif
</x-app-layout>
