@php
    $totalCollected = $monthlyRevenue->sum('total');
    $totalPayments = $paymentMethods->sum('count');
    $maxRevenue = $monthlyRevenue->max('total') ?: 1;
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Finance analytics"
        subtitle="Understand revenue, payment methods and outstanding balances."
        icon="fa-chart-line"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.index')" variant="secondary" icon="fa-arrow-left" size="sm">Finance</x-ui.button>
        <x-ui.button :href="route('admin.finance.invoices')" variant="primary" icon="fa-file-invoice" size="sm">Invoices</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Collected" :value="'$'.number_format($totalCollected, 0)" icon="fa-sack-dollar" tone="emerald" hint="Recorded revenue" />
        <x-ui.stat label="Payments" :value="number_format($totalPayments)" icon="fa-receipt" tone="accent" hint="Transactions" />
        <x-ui.stat label="Outstanding" :value="'$'.number_format($outstandingAmount ?? 0, 0)" icon="fa-hourglass-half" tone="amber" hint="Unpaid invoices" />
        <x-ui.stat label="Overdue" :value="'$'.number_format($overdueAmount ?? 0, 0)" icon="fa-triangle-exclamation" tone="rose" hint="Past due" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Revenue history" subtitle="Last 12 months of completed payments" icon="fa-chart-column">
            @if ($monthlyRevenue->isEmpty())
                <x-ui.empty-state icon="fa-chart-column" title="No revenue yet" message="Revenue history will appear once payments are recorded." />
            @else
                <div class="flex h-56 items-end justify-between gap-2">
                    @foreach ($monthlyRevenue->reverse() as $month)
                        @php $height = $maxRevenue > 0 ? max(4, round(($month->total / $maxRevenue) * 100)) : 4; @endphp
                        <div class="flex flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-semibold text-slate-500 dark:text-neutral-400">${{ number_format($month->total, 0) }}</span>
                            <div class="accent-gradient w-full rounded-t-lg transition-all duration-500" style="height: {{ $height }}%"></div>
                            <span class="text-[10px] font-medium uppercase tracking-wide text-slate-400">{{ \Carbon\Carbon::create()->month($month->month)->format('M') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>

        <x-ui.card title="Payment methods" subtitle="How families pay" icon="fa-credit-card">
            <div class="space-y-4">
                @forelse ($paymentMethods as $method)
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-3 text-xs">
                            <span class="font-semibold capitalize text-slate-600 dark:text-neutral-300">{{ str_replace('_', ' ', $method->payment_method ?: 'Unknown') }}</span>
                            <span class="text-slate-400">${{ number_format($method->total, 0) }}</span>
                        </div>
                        <x-ui.progress :value="$method->total" :max="max($totalCollected, 1)" :hint="$method->count.' payments'" />
                    </div>
                @empty
                    <x-ui.empty-state icon="fa-credit-card" title="No payments" message="Payment methods will appear once money is collected." />
                @endforelse
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
