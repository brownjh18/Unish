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
    @endphp

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="Invoice details" icon="fa-receipt">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500 dark:text-slate-400">Description</dt>
                        <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $invoice->description ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 dark:text-slate-400">Amount</dt>
                        <dd class="mt-1 font-display text-2xl font-extrabold text-slate-900 dark:text-white">${{ number_format($invoice->amount, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 dark:text-slate-400">Due date</dt>
                        <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ optional($invoice->due_date)->format('M d, Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 dark:text-slate-400">Status</dt>
                        <dd class="mt-1"><x-ui.badge :tone="$invoice->status === 'paid' ? 'success' : 'warning'" dot>{{ ucfirst($invoice->status) }}</x-ui.badge></dd>
                    </div>
                </dl>
            </x-ui.card>

            @if ($balance > 0)
                <x-ui.card title="Make a payment" subtitle="Record a payment for this invoice." icon="fa-credit-card">
                    <form method="POST" action="{{ route('student.fees.pay', $invoice) }}" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="amount" class="field-label">Amount</label>
                                <input id="amount" type="number" step="0.01" name="amount" value="{{ old('amount', $balance) }}" max="{{ $balance }}" min="0.01" required class="field-input">
                                @error('amount')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="payment_method" class="field-label">Payment method</label>
                                <select id="payment_method" name="payment_method" class="field-select">
                                    <option value="card" @selected(old('payment_method') === 'card')>Card</option>
                                    <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank transfer</option>
                                    <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                                </select>
                                @error('payment_method')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <x-ui.button type="submit" variant="primary" icon="fa-paper-plane">Pay now</x-ui.button>
                        </div>
                    </form>
                </x-ui.card>
            @endif
        </div>

        <x-ui.card title="Summary" icon="fa-circle-info">
            <div class="text-center">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Amount due</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">${{ number_format($balance, 2) }}</p>
                <p class="mt-1 text-xs text-slate-500">Paid ${{ number_format($paid,2) }} of ${{ number_format($invoice->amount,2) }}</p>
                <x-ui.badge :tone="$isPaid ? 'success' : 'warning'" class="mt-3">{{ $isPaid ? 'Paid' : ($paid > 0 ? 'Partially paid' : ucfirst($invoice->status)) }}</x-ui.badge>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
