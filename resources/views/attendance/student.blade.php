<x-app-layout>
    <x-ui.page-header
        title="My attendance"
        subtitle="Your school check-in and check-out records."
        icon="fa-clipboard-check"
        eyebrow="{{ ucfirst(auth()->user()->role ?? 'User') }} workspace"
    />

    <x-ui.card title="Attendance history" :subtitle="$records->total().' records'" icon="fa-clipboard-check" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Class</th>
                        <th>Check in</th>
                        <th>Check out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $r)
                        @php
                            $status = $r->check_in_at ? ($r->check_out_at ? 'Checked out' : 'On site') : ucfirst($r->status ?? 'Absent');
                            $tone = $r->check_out_at ? 'info' : ($r->check_in_at ? 'success' : 'danger');
                        @endphp
                        <tr>
                            <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ optional($r->date)->format('M d, Y') }}</td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $r->schoolClass->name ?? '-' }}</td>
                            <td class="text-sm text-slate-700 dark:text-neutral-200">{{ $r->check_in_at ? $r->check_in_at->format('H:i') : '?' }}</td>
                            <td class="text-sm text-slate-700 dark:text-neutral-200">{{ $r->check_out_at ? $r->check_out_at->format('H:i') : '?' }}</td>
                            <td><x-ui.badge :tone="$tone" dot>{{ $status }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-clipboard-check" title="No attendance records" message="Your check-in/check-out records will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($records->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-neutral-800">{{ $records->links() }}</div>
        @endif
    </x-ui.card>
</x-app-layout>
