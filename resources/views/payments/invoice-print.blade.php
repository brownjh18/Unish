<x-app-layout>
    <x-print.header title="Invoice #{{ $invoice->id }}" :subtitle="$invoice->description ?: 'Invoice record'" :student="$invoice->student" :meta="['Status' => ucfirst($invoice->status), 'Amount' => '$'.number_format($invoice->amount,2)]" />
    <div class="print:hidden">
    <x-ui.page-header
        :title="'Invoice #'.$invoice->id"
        subtitle="Printable invoice summary."
        icon="fa-file-invoice"
        eyebrow="Finance"
    >
        <x-ui.button href="#" variant="secondary" icon="fa-print" size="sm" onclick="window.print(); return false;" class="print:hidden">Print</x-ui.button>
    </x-ui.page-header>
    </div>

    <div class="max-w-4xl">
        <x-ui.card>
            <div class="flex flex-col gap-4 border-b border-slate-100 pb-5 dark:border-neutral-800 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-400">Invoice</p>
                    <h2 class="font-display mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">#{{ $invoice->id }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">{{ $invoice->description ?: '?' }}</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-400">Amount</p>
                    <p class="font-display mt-1 text-2xl font-extrabold text-slate-900 dark:text-white">${{ number_format($invoice->amount, 2) }}</p>
                    <div class="mt-2"><x-ui.badge :tone="$invoice->status === 'paid' ? 'success' : 'warning'" dot>{{ ucfirst($invoice->status) }}</x-ui.badge></div>
                </div>
            </div>

            <dl class="mt-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500 dark:text-neutral-400">Student</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $invoice->student->name ?? 'N/A' }}</dd></div>
                <div><dt class="text-slate-500 dark:text-neutral-400">Status</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ ucfirst($invoice->status) }}</dd></div>
            </dl>

            <div class="mt-6">
                <h3 class="font-display text-base font-bold text-slate-900 dark:text-white">Payments</h3>
                <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200 dark:border-neutral-700">
                    <table class="table-premium">
                        <thead><tr><th>Date</th><th>Method</th><th>Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($invoice->payments as $p)
                                <tr>
                                    <td class="text-xs text-slate-500">{{ $p->created_at?->format('M d, Y') }}</td>
                                    <td class="text-xs capitalize">{{ str_replace('_', ' ', $p->payment_method ?? '?') }}</td>
                                    <td class="text-sm font-semibold">${{ number_format($p->amount, 2) }}</td>
                                    <td><x-ui.badge :tone="$p->status === 'completed' ? 'success' : 'warning'">{{ ucfirst($p->status) }}</x-ui.badge></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">No payments recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
