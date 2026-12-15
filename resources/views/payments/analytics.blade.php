<x-app-layout>
    <x-ui.page-header
        title="Payment analytics"
        subtitle="Revenue and payment activity across the platform."
        icon="fa-chart-line"
        eyebrow="Finance"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total revenue" :value="'$'.number_format($totalRevenue ?? 0, 2)" icon="fa-sack-dollar" tone="accent" />
        <x-ui.stat label="This month" :value="'$'.number_format($monthlyRevenue ?? 0, 2)" icon="fa-calendar" tone="emerald" />
        <x-ui.stat label="Pending invoices" :value="'$'.number_format($pendingPayments ?? 0, 2)" icon="fa-clock" tone="amber" />
    </div>

    <x-ui.card title="Recent payments" :subtitle="($recentPayments->count() ?? 0).' recent payments'" icon="fa-receipt" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentPayments as $payment)
                        <tr>
                            <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $payment->invoice->student->name ?? 'N/A' }}</td>
                            <td class="text-sm font-semibold text-slate-700 dark:text-neutral-200">${{ number_format($payment->amount, 2) }}</td>
                            <td class="text-xs text-slate-500">{{ $payment->created_at?->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><x-ui.empty-state icon="fa-receipt" title="No recent payments" message="Completed payments will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
