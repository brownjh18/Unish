<x-app-layout>
    <x-ui.page-header
        title="Payment successful"
        subtitle="Your payment has been received."
        icon="fa-circle-check"
        eyebrow="Finance"
    />

    <div class="max-w-2xl">
        <x-ui.card>
            <div class="py-6 text-center sm:py-8">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                    <i class="fas fa-check text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-extrabold text-slate-900 dark:text-white">Payment received</h3>
                <p class="mt-2 text-sm text-slate-500 dark:text-neutral-400">
                    Transaction <span class="font-semibold text-slate-700 dark:text-neutral-200">{{ $payment->transaction_id ?? 'N/A' }}</span>
                    for <span class="font-semibold text-slate-700 dark:text-neutral-200">${{ number_format($payment->amount ?? 0, 2) }}</span> was completed.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-2">
                    <x-ui.button :href="route('payments.history')" variant="primary" icon="fa-clock-rotate-left">Payment history</x-ui.button>
                    <x-ui.button :href="route('dashboard')" variant="secondary" icon="fa-house">Dashboard</x-ui.button>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
