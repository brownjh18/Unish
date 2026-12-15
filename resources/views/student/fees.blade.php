<x-app-layout>
    <x-ui.page-header
        title="Fees & invoices"
        subtitle="Review your invoices and payment status."
        icon="fa-file-invoice-dollar"
        eyebrow="Student workspace"
    />

    @php
        $currency = strtoupper((string) config('registration.currency', 'UGX'));
        $total = $invoices->sum('amount');
        $paidAmount = $invoices->sum(fn($inv) => min((float) $inv->payments->where('status','completed')->sum('amount'), (float) $inv->amount));
        $dueAmount = max(0, $total - $paidAmount);
        $dueInvoices = $invoices->filter(fn($inv) => max(0, (float)$inv->amount - (float)$inv->payments->where('status','completed')->sum('amount')) > 0);
    @endphp

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat label="Total billed" :value="$currency.' '.number_format($total, 2)" icon="fa-file-invoice-dollar" tone="accent" />
        <x-ui.stat label="Paid" :value="$currency.' '.number_format($paidAmount, 2)" icon="fa-circle-check" tone="emerald" hint="Cleared payments" />
        <x-ui.stat label="Fees due" :value="$currency.' '.number_format($dueAmount, 2)" icon="fa-clock" tone="amber" :hint="$dueInvoices->count().' invoice(s) outstanding'" />
    </div>

    <x-ui.card title="Invoices" :subtitle="$invoices->count().' invoices'" icon="fa-receipt" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Amount</th>
                        <th>Due date</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">#{{ $invoice->id }}</p>
                                <p class="max-w-[16rem] truncate text-[11px] text-slate-400">{{ $invoice->description ?: 'Invoice' }}</p>
                            </td>
                            <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $currency }} {{ number_format($invoice->amount, 2) }}</td>
                            <td class="text-xs text-slate-500">{{ optional($invoice->due_date)->format('M d, Y') ?? '—' }}</td>
                            <td>
                                @php
                                    $paid = min((float)$invoice->payments->where('status','completed')->sum('amount'), (float)$invoice->amount);
                                    $balance = max(0, (float)$invoice->amount - $paid);
                                    $isPaid = $balance <= 0;
                                    $tone = $isPaid ? 'success' : ($invoice->status === 'overdue' || ($invoice->due_date && $invoice->due_date->isPast()) ? 'danger' : 'warning');
                                    $label = $isPaid ? 'Paid' : ($paid > 0 ? 'Partially paid' : ($invoice->status === 'overdue' || ($invoice->due_date && $invoice->due_date->isPast()) ? 'Overdue' : 'Due'));
                                @endphp
                                <div class="flex flex-col gap-1">
                                    <x-ui.badge :tone="$tone" dot>{{ $label }}</x-ui.badge>
                                    @if (! $isPaid && $paid > 0)
                                        <span class="text-[11px] text-slate-400">{{ $currency }} {{ number_format($balance,2) }} due</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('student.fees.show', $invoice) }}" class="btn btn-secondary btn-sm">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-file-invoice-dollar" title="No invoices" message="Invoices issued to you will appear here." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
