<x-app-layout>
    <x-ui.page-header
        :title="'Invoice #'.$invoice->id"
        subtitle="Review invoice details before payment."
        icon="fa-file-invoice-dollar"
        eyebrow="Finance"
    >
        <x-ui.button :href="url()->previous()" variant="secondary" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>

    <div class="max-w-3xl">
        <x-ui.card title="Invoice details" icon="fa-receipt">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500 dark:text-neutral-400">Student</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $invoice->student->name ?? 'N/A' }}</dd></div>
                <div><dt class="text-slate-500 dark:text-neutral-400">Amount</dt><dd class="mt-1 font-display text-2xl font-extrabold text-slate-900 dark:text-white">${{ number_format($invoice->amount, 2) }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-slate-500 dark:text-neutral-400">Description</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $invoice->description ?: '—' }}</dd></div>
                <div><dt class="text-slate-500 dark:text-neutral-400">Status</dt><dd class="mt-1"><x-ui.badge :tone="$invoice->status === 'paid' ? 'success' : 'warning'" dot>{{ ucfirst($invoice->status) }}</x-ui.badge></dd></div>
            </dl>

            @if ($invoice->status !== 'paid')
                <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 dark:border-neutral-700 dark:bg-neutral-800/60 dark:text-neutral-300">
                    Stripe payment integration is configured through the payment service. Use the API endpoint to create a payment intent, or process payments through the student fees flow.
                </div>
            @else
                <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                    <i class="fas fa-circle-check mr-1.5"></i> This invoice is paid.
                </div>
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
