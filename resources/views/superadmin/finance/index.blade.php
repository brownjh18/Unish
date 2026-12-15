<x-app-layout>
    <x-ui.page-header
        title="Platform finance"
        subtitle="Registration revenue and school fee payments across the whole platform."
        icon="fa-wallet"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.finance.registrations')" variant="secondary" icon="fa-file-invoice-dollar" size="sm">Registration fees</x-ui.button>
        <x-ui.button :href="route('superadmin.finance.payments')" variant="primary" icon="fa-receipt" size="sm">School payments</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Registration revenue" :value="$currency.' '.number_format($stats['registration_revenue'], 2)" icon="fa-badge-check" tone="emerald" :hint="$stats['schools_paid'].' school(s) paid'" />
        <x-ui.stat label="Fees collected" :value="$currency.' '.number_format($stats['fees_collected'], 2)" icon="fa-coins" tone="accent" :hint="$stats['transactions'].' completed payment(s)'" />
        <x-ui.stat label="Registration pending" :value="$currency.' '.number_format($stats['registration_pending'], 2)" icon="fa-hourglass-half" tone="amber" />
        <x-ui.stat label="Fees pending" :value="$currency.' '.number_format($stats['fees_pending'], 2)" icon="fa-clock" tone="rose" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-ui.card title="Recent registration payments" subtitle="New-school registration fees" icon="fa-file-invoice-dollar" :padded="false">
            <x-slot name="actions">
                <a href="{{ route('superadmin.finance.registrations') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View all</a>
            </x-slot>
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th>School</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentRegistrations as $p)
                            @php $tone = match($p->status) { 'completed' => 'success', 'pending' => 'warning', 'failed' => 'danger', default => 'neutral' }; @endphp
                            <tr>
                                <td>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $p->tenant->school_name ?? $p->tenant_id }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $p->reference }}</p>
                                </td>
                                <td class="text-sm font-semibold">{{ $currency }} {{ number_format($p->amount, 2) }}</td>
                                <td><x-ui.badge :tone="$tone" dot>{{ ucfirst($p->status) }}</x-ui.badge></td>
                                <td class="text-xs text-slate-500">{{ $p->created_at?->format('M d, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty-state icon="fa-file-invoice-dollar" title="No registration payments yet" message="Payments will appear here when schools pay the registration fee." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <x-ui.card title="Recent school-fee payments" subtitle="Student invoice payments across schools" icon="fa-receipt" :padded="false">
            <x-slot name="actions">
                <a href="{{ route('superadmin.finance.payments') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View all</a>
            </x-slot>
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPayments as $p)
                            @php $tone = match($p->status) { 'completed' => 'success', 'pending' => 'warning', 'failed' => 'danger', default => 'neutral' }; @endphp
                            <tr>
                                <td>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $p->invoice?->student?->name ?? '—' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $p->reference ?: ($p->transaction_id ?: 'No reference') }}</p>
                                </td>
                                <td class="text-sm font-semibold">{{ $p->currency ?: $currency }} {{ number_format($p->amount, 2) }}</td>
                                <td><x-ui.badge :tone="$tone" dot>{{ ucfirst($p->status) }}</x-ui.badge></td>
                                <td class="text-xs text-slate-500">{{ $p->created_at?->format('M d, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty-state icon="fa-receipt" title="No school payments yet" message="Student fee payments will appear here." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>

    <div class="mt-6">
        <x-ui.card title="Monthly fees collected" subtitle="Last 6 months (completed school-fee payments)" icon="fa-chart-line">
            @if ($monthly->isEmpty())
                <x-ui.empty-state icon="fa-chart-line" title="No data yet" message="Completed payments will build this chart." />
            @else
                <div class="space-y-3">
                    @php $max = max(1, (float) $monthly->max('total')); @endphp
                    @foreach ($monthly as $row)
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-600 dark:text-neutral-300">{{ $row->month }}</span>
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $currency }} {{ number_format($row->total, 2) }}</span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-800">
                                <div class="h-full rounded-full bg-indigo-500" style="width: {{ max(4, ($row->total / $max) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
