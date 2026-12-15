@php
    $statusTone = ['paid' => 'success', 'pending' => 'warning', 'unpaid' => 'warning', 'overdue' => 'danger', 'cancelled' => 'neutral'];
    $paid = $invoice->payments->where('status', 'completed')->sum('amount');
    $balance = max(0, $invoice->amount - $paid);
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="'Invoice #'.$invoice->id"
        subtitle="Invoice details, payment history and balance."
        icon="fa-file-invoice"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.edit-invoice', $invoice)" variant="secondary" icon="fa-pen" size="sm">Edit</x-ui.button>
        <x-ui.button :href="route('admin.finance.invoices')" variant="ghost" icon="fa-arrow-left" size="sm">All invoices</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card>
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-3.5">
                        <x-ui.avatar :name="$invoice->student->name ?? 'Student'" size="lg" />
                        <div>
                            <h2 class="font-display text-lg font-bold text-slate-900 dark:text-white">{{ $invoice->student->name ?? 'N/A' }}</h2>
                            <p class="text-xs text-slate-500 dark:text-neutral-400">{{ $invoice->student->email ?? '' }}</p>
                            <p class="mt-2 text-sm text-slate-600 dark:text-neutral-300">{{ $invoice->description }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Total</p>
                        <p class="font-display text-2xl font-extrabold text-slate-900 dark:text-white">${{ number_format($invoice->amount, 2) }}</p>
                        <div class="mt-1"><x-ui.badge :tone="$statusTone[$invoice->status] ?? 'neutral'">{{ ucfirst($invoice->status) }}</x-ui.badge></div>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-slate-50 px-3 py-3 text-center dark:bg-neutral-800/60">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Due</p>
                        <p class="mt-1 text-sm font-bold text-slate-900 dark:text-white">{{ optional($invoice->due_date)->format('M d, Y') }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-3 text-center dark:bg-neutral-800/60">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Paid</p>
                        <p class="mt-1 text-sm font-bold text-emerald-600 dark:text-emerald-400">${{ number_format($paid, 2) }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-3 text-center dark:bg-neutral-800/60">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Balance</p>
                        <p class="mt-1 text-sm font-bold {{ $balance > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">${{ number_format($balance, 2) }}</p>
                    </div>
                </div>

                <div class="mt-4">
                    <x-ui.progress :value="$paid" :max="max($invoice->amount, 1)" label="Payment progress" :hint="number_format($invoice->amount > 0 ? ($paid / $invoice->amount) * 100 : 0, 0).'%'" />
                </div>

                @if (! empty($invoice->items))
                    <div class="mt-5 overflow-hidden rounded-xl border border-slate-200 dark:border-neutral-700">
                        <table class="table-premium">
                            <thead><tr><th>Item</th><th class="text-right">Amount</th></tr></thead>
                            <tbody>
                                @foreach ($invoice->items as $item)
                                    <tr>
                                        <td class="text-sm">{{ $item['description'] ?? 'Item' }}</td>
                                        <td class="text-right text-sm font-semibold">${{ number_format($item['amount'] ?? 0, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-ui.card>

            <x-ui.card title="Payment history" :subtitle="$invoice->payments->count().' payments'" icon="fa-receipt" :padded="false">
                <div class="overflow-x-auto">
                    <table class="table-premium">
                        <thead><tr><th>Date</th><th>Method</th><th>Reference</th><th>Amount</th><th>Status</th><th class="text-right">Action</th></tr></thead>
                        <tbody>
                            @forelse ($invoice->payments as $payment)
                                <tr>
                                    <td class="text-xs text-slate-500">{{ $payment->created_at?->format('M d, Y') }}</td>
                                    <td class="text-xs capitalize">{{ str_replace('_', ' ', $payment->payment_method ?: 'â€”') }}</td>
                                    <td class="text-xs text-slate-500">{{ $payment->reference ?: 'â€”' }}</td>
                                    <td class="text-sm font-bold">${{ number_format($payment->amount, 2) }}</td>
                                    <td><x-ui.badge :tone="$payment->status === 'completed' ? 'success' : ($payment->status === 'refunded' ? 'neutral' : 'warning')">{{ ucfirst($payment->status) }}</x-ui.badge></td>
                                    <td class="text-right">
                                        @if ($payment->status === 'completed')
                                            <form method="POST" action="{{ route('admin.finance.refund-payment', $payment) }}" onsubmit="return confirm('Refund this payment?')">
                                                @csrf
                                                <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400">Refund</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6"><x-ui.empty-state icon="fa-receipt" title="No payments yet" message="Record a payment using the form beside this list." /></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>

        <x-ui.card title="Record a payment" subtitle="Mark money received against this invoice." icon="fa-cash-register">
            <form method="POST" action="{{ route('admin.finance.process-payment', $invoice) }}" class="space-y-4">
                @csrf
                <x-ui.input name="amount" type="number" step="0.01" min="0.01" label="Amount" :value="number_format($balance, 2, '.', '')" required />
                <x-ui.select name="payment_method" label="Method" :options="['cash' => 'Cash', 'card' => 'Card', 'bank_transfer' => 'Bank transfer', 'mobile_money' => 'Mobile money']" :selected="'cash'" required />
                <x-ui.input name="reference" label="Reference" placeholder="Receipt or transaction ID" />
                <x-ui.textarea name="notes" label="Notes" :rows="3" placeholder="Optional notes" />
                <x-ui.button type="submit" variant="primary" icon="fa-check" class="w-full">Record payment</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>


