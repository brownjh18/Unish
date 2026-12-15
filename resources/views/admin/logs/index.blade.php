<x-app-layout>
    <x-ui.page-header
        title="Activity logs"
        subtitle="A record of actions taken within your school."
        icon="fa-wave-square"
        eyebrow="School workspace"
    />

    <x-ui.card title="Recent activity" subtitle="{{ $logs->total() }} events" icon="fa-wave-square" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>User</th>
                        <th>Target</th>
                        <th>IP address</th>
                        <th class="text-right">When</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>
                                <span class="inline-flex items-center gap-2 text-sm font-semibold text-slate-900 dark:text-white">
                                    <span class="icon-tile h-8 w-8 text-[10px]"><i class="fas fa-bolt"></i></span>
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="text-xs">
                                <p class="font-semibold text-slate-700 dark:text-neutral-200">{{ $log->user->name ?? 'System' }}</p>
                                <p class="text-slate-400">{{ $log->user->email ?? '?' }}</p>
                            </td>
                            <td class="text-xs text-slate-500">
                                {{ $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : '?' }}
                            </td>
                            <td class="font-mono text-[11px] text-slate-500">{{ $log->ip_address ?: '?' }}</td>
                            <td class="text-right text-xs text-slate-500">{{ $log->created_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-wave-square" title="No activity yet" message="Actions within your school will be recorded here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-neutral-800 sm:px-6">{{ $logs->links() }}</div>
        @endif
    </x-ui.card>
</x-app-layout>
