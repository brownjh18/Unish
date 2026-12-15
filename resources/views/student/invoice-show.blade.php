<x-app-layout>
    <x-ui.page-header
        :title="'Invoice #'.$invoice->id"
        :subtitle="ucfirst($invoice->status).' · Due '.(optional($invoice->due_date)->format('M d, Y') ?? '—')"
        icon="fa-file-invoice-dollar"
        eyebrow="Student workspace"
    >
        <x-ui.button :href="route('student.fees.index')" variant="secondary" icon="fa-arrow-left" size="sm">All invoices</x-ui.button>
    </x-ui.page-header>

    @php
        $paid = min((float)$invoice->payments->where('status','completed')->sum('amount'), (float)$invoice->amount);
        $balance = max(0, (float)$invoice->amount - $paid);
        $isPaid = $balance <= 0;
        $currency = strtoupper((string) config('registration.currency', 'UGX'));
        $pendingPayment = $invoice->payments->where('status', 'pending')->sortByDesc('created_at')->first();
        $failedPayment = $invoice->payments->where('status', 'failed')->sortByDesc('created_at')->first();
    @endphp

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="Invoice details" icon="fa-receipt">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500 dark:text-neutral-400">Description</dt>
                        <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $invoice->description ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 dark:text-neutral-400">Amount</dt>
                        <dd class="mt-1 font-display text-2xl font-extrabold text-slate-900 dark:text-white">{{ $currency }} {{ number_format($invoice->amount, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 dark:text-neutral-400">Due date</dt>
                        <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ optional($invoice->due_date)->format('M d, Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 dark:text-neutral-400">Status</dt>
                        <dd class="mt-1"><x-ui.badge :tone="$invoice->status === 'paid' ? 'success' : 'warning'" dot>{{ ucfirst($invoice->status) }}</x-ui.badge></dd>
                    </div>
                </dl>
            </x-ui.card>

            @if ($balance > 0)
                <x-ui.card title="Pay with Pesapal" subtitle="Secure checkout. Pay the full balance or part of it." icon="fa-credit-card">
                    @error('payment')
                        <div class="mb-4 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                            <i class="fas fa-circle-exclamation mt-0.5"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror

                    @if ($pendingPayment && $pendingPayment->redirect_url)
                        <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-500/20 dark:bg-amber-500/10">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-clock mt-0.5 text-amber-600 dark:text-amber-300"></i>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-amber-900 dark:text-amber-200">A checkout is waiting to be completed</p>
                                    <p class="mt-1 text-xs text-amber-800 dark:text-amber-300">
                                        {{ $currency }} {{ number_format($pendingPayment->amount, 2) }} started {{ $pendingPayment->created_at?->diffForHumans() }}. Finish it on Pesapal, then check the status.
                                    </p>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <x-ui.button :href="$pendingPayment->redirect_url" variant="primary" icon="fa-arrow-up-right-from-square" size="sm">Continue checkout</x-ui.button>
                                        <x-ui.button :href="route('student.fees.payment.status', $invoice)" variant="secondary" icon="fa-rotate-right" size="sm">I've paid — check status</x-ui.button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($failedPayment && ! $pendingPayment)
                        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300">
                            <i class="fas fa-circle-exclamation mr-1.5"></i>
                            Your last checkout did not complete. You can try again below.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('student.fees.pay', $invoice) }}" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="amount" class="field-label">Amount ({{ $currency }})</label>
                                <input id="amount" type="number" step="0.01" name="amount" value="{{ old('amount', $balance) }}" max="{{ $balance }}" min="0.01" required class="field-input">
                                @error('amount')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <p class="field-label">Balance</p>
                                <p class="mt-2 font-display text-xl font-extrabold text-slate-900 dark:text-white">{{ $currency }} {{ number_format($balance, 2) }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-2xl border border-indigo-100 bg-indigo-50 p-4 text-sm text-indigo-800 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-200">
                            <i class="fas fa-lock mt-0.5"></i>
                            <span>You'll be redirected to Pesapal's secure checkout to pay by mobile money or card. Your invoice updates automatically once the payment is confirmed.</span>
                        </div>

                        <div class="flex justify-end">
                            <x-ui.button type="submit" variant="primary" icon="fa-arrow-up-right-from-square">Pay with Pesapal</x-ui.button>
                        </div>
                    </form>
                </x-ui.card>
            @endif

            @if ($invoice->payments->where('status', 'completed')->isNotEmpty())
                <x-ui.card title="Payment history" icon="fa-clock-rotate-left">
                    <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                        @foreach ($invoice->payments->where('status', 'completed')->sortByDesc('created_at') as $entry)
                            <div class="flex items-center justify-between gap-4 py-3 text-sm">
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $currency }} {{ number_format($entry->amount, 2) }}</p>
                                    <p class="text-xs text-slate-500 dark:text-neutral-400">{{ $entry->created_at?->format('M d, Y H:i') }} · {{ ucfirst(str_replace('_', ' ', $entry->payment_method ?: 'payment')) }}</p>
                                </div>
                                <x-ui.badge tone="success" dot>Paid</x-ui.badge>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>
            @endif
        </div>

        <x-ui.card title="Summary" icon="fa-circle-info">
            <div class="text-center">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Amount due</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $currency }} {{ number_format($balance, 2) }}</p>
                <p class="mt-1 text-xs text-slate-500">Paid {{ $currency }} {{ number_format($paid,2) }} of {{ $currency }} {{ number_format($invoice->amount,2) }}</p>
                <x-ui.badge :tone="$isPaid ? 'success' : 'warning'" class="mt-3">{{ $isPaid ? 'Paid' : ($paid > 0 ? 'Partially paid' : ucfirst($invoice->status)) }}</x-ui.badge>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
