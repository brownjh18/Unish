@php
    $statusTone = [
        'completed' => 'success', 'paid' => 'success',
        'pending' => 'warning', 'unpaid' => 'warning',
        'overdue' => 'danger', 'failed' => 'danger', 'refunded' => 'neutral',
    ];
    $maxRevenue = $monthlyRevenue->max('total') ?: 1;
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Finance"
        subtitle="Track revenue, invoices and payments across your school."
        icon="fa-wallet"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.analytics')" variant="secondary" icon="fa-chart-line" size="sm">Analytics</x-ui.button>
        <x-ui.button :href="route('admin.finance.create-invoice')" variant="primary" icon="fa-file-invoice-dollar" size="sm">Create invoice</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total revenue" :value="'$'.number_format($totalRevenue ?? 0, 2)" icon="fa-sack-dollar" tone="emerald" hint="Completed payments" />
        <x-ui.stat label="Pending payments" :value="'$'.number_format($pendingPayments ?? 0, 2)" icon="fa-hourglass-half" tone="amber" hint="Awaiting confirmation" />
        <x-ui.stat label="Overdue invoices" :value="$overdueInvoices ?? 0" icon="fa-triangle-exclamation" tone="rose" hint="Past due date" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Revenue by month" subtitle="Completed payments this year" icon="fa-chart-column">
            @if ($monthlyRevenue->isEmpty())
                <x-ui.empty-state icon="fa-chart-column" title="No revenue yet" message="Monthly revenue will appear here once payments are recorded." />
            @else
                <div class="flex h-56 items-end justify-between gap-2">
                    @foreach ($monthlyRevenue as $month)
                        @php $height = $maxRevenue > 0 ? max(4, round(($month->total / $maxRevenue) * 100)) : 4; @endphp
                        <div class="flex flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-semibold text-slate-500 dark:text-neutral-400">${{ number_format($month->total, 0) }}</span>
                            <div class="accent-gradient w-full rounded-t-lg transition-all duration-500" style="height: {{ $height }}%"></div>
                            <span class="text-[10px] font-medium uppercase tracking-wide text-slate-400">{{ \Carbon\Carbon::create()->month($month->month)->format('M') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>

        <x-ui.card title="Finance shortcuts" icon="fa-bolt">
            <div class="space-y-2">
                @foreach ([
                    ['admin.finance.fees.index', 'fa-money-check-dollar', 'School fees', 'Set fee structures and generate invoices'],
                    ['admin.finance.invoices', 'fa-file-invoice', 'Invoices', 'View and manage all invoices'],
                    ['admin.finance.payments', 'fa-receipt', 'Payments', 'Every payment received'],
                    ['admin.finance.analytics', 'fa-chart-pie', 'Analytics', 'Deeper financial insight'],
                ] as [$route, $icon, $label, $description])
                    <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-3 transition hover:bg-slate-50 dark:border-neutral-700 dark:hover:bg-neutral-800/60">
                        <span class="icon-tile h-9 w-9 text-xs"><i class="fas {{ $icon }}"></i></span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-slate-900 dark:text-white">{{ $label }}</span>
                            <span class="block text-[11px] text-slate-400">{{ $description }}</span>
                        </span>
                        <i class="fas fa-chevron-right ml-auto text-[10px] text-slate-400"></i>
                    </a>
                @endforeach
            </div>
        </x-ui.card>
    </div>

    <div class="mt-6">
        <x-ui.card title="Recent payments" subtitle="Latest transactions" icon="fa-receipt" :padded="false">
            <x-slot name="actions">
                <x-ui.button :href="route('admin.finance.payments')" variant="ghost" size="sm">View all</x-ui.button>
            </x-slot>
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr><th>Student</th><th>Invoice</th><th>Amount</th><th>Status</th><th class="text-right">Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPayments as $payment)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <x-ui.avatar :name="$payment->invoice->student->name ?? 'Student'" size="sm" />
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $payment->invoice->student->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="text-xs text-slate-500">#{{ $payment->invoice_id }}</td>
                                <td class="text-sm font-bold text-slate-900 dark:text-white">${{ number_format($payment->amount, 2) }}</td>
                                <td><x-ui.badge :tone="$statusTone[$payment->status] ?? 'neutral'">{{ ucfirst($payment->status) }}</x-ui.badge></td>
                                <td class="text-right text-xs text-slate-500">{{ $payment->created_at?->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-ui.empty-state icon="fa-receipt" title="No payments yet" message="Recorded payments will appear here." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
