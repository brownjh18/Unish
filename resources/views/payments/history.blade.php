<x-app-layout>
    <x-ui.page-header
        title="Payment history"
        subtitle="Track invoice payments and their status."
        icon="fa-clock-rotate-left"
        eyebrow="Finance"
    />

    <x-ui.card title="Payments" :subtitle="$payments->total().' records'" icon="fa-receipt" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Invoice</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        @php
                            $tone = $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger');
                        @endphp
                        <tr>
                            <td class="text-xs text-slate-500">{{ $payment->created_at?->format('M d, Y') }}</td>
                            <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $payment->invoice->student->name ?? 'N/A' }}</td>
                            <td class="text-xs text-slate-500">#{{ $payment->invoice_id }}</td>
                            <td class="text-sm font-semibold text-slate-900 dark:text-white">${{ number_format($payment->amount, 2) }}</td>
                            <td><x-ui.badge :tone="$tone" dot>{{ ucfirst($payment->status) }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-receipt" title="No payments found" message="Payment records will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-neutral-800 sm:px-6">{{ $payments->links() }}</div>
        @endif
    </x-ui.card>
</x-app-layout>
