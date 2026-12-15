@php
    $statusTone = ['completed' => 'success', 'pending' => 'warning', 'failed' => 'danger', 'refunded' => 'neutral'];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Payments"
        subtitle="Every payment recorded against student invoices."
        icon="fa-receipt"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.index')" variant="secondary" icon="fa-arrow-left" size="sm">Finance</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="All payments" :subtitle="$payments->total().' payments'" icon="fa-receipt" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Invoice</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th class="text-right">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <x-ui.avatar :name="$payment->invoice->student->name ?? 'Student'" size="sm" />
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $payment->invoice->student->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="text-xs text-slate-500">#{{ $payment->invoice_id }}</td>
                            <td class="text-sm font-bold text-slate-900 dark:text-white">${{ number_format($payment->amount, 2) }}</td>
                            <td class="text-xs capitalize text-slate-600 dark:text-neutral-300">{{ str_replace('_', ' ', $payment->payment_method ?: '—') }}</td>
                            <td><x-ui.badge :tone="$statusTone[$payment->status] ?? 'neutral'">{{ ucfirst($payment->status) }}</x-ui.badge></td>
                            <td class="text-right text-xs text-slate-500">{{ $payment->created_at?->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-receipt" title="No payments yet" message="Payments will appear here once invoices are settled." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-slot name="footer">{{ $payments->links() }}</x-slot>
    </x-ui.card>
</x-app-layout>
