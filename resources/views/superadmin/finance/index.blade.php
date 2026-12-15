<x-app-layout>
    <x-ui.page-header
        title="Subscription finance"
        subtitle="School registration and subscription payments across the platform."
        icon="fa-wallet"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.finance.registrations')" variant="secondary" icon="fa-file-invoice-dollar" size="sm">Registration fees</x-ui.button>
        <x-ui.button :href="route('superadmin.plans.index')" variant="primary" icon="fa-tags" size="sm">Plans & pricing</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Subscription revenue" :value="$currency.' '.number_format($stats['registration_revenue'], 2)" icon="fa-badge-check" tone="emerald" :hint="$stats['schools_paid'].' school(s) paid'" />
        <x-ui.stat label="Completed payments" :value="number_format($stats['transactions'])" icon="fa-circle-check" tone="accent" hint="Successful registration payments" />
        <x-ui.stat label="Pending amount" :value="$currency.' '.number_format($stats['registration_pending'], 2)" icon="fa-hourglass-half" tone="amber" />
        <x-ui.stat label="Failed payments" :value="number_format($stats['failed'])" icon="fa-circle-xmark" tone="rose" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Recent registration payments" subtitle="School subscription/registration fees" icon="fa-file-invoice-dollar" :padded="false">
            <x-slot name="actions">
                <a href="{{ route('superadmin.finance.registrations') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">View all</a>
            </x-slot>
            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th>School</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentRegistrations as $p)
                            @php $tone = match($p->status) { 'completed' => 'success', 'pending' => 'warning', 'failed' => 'danger', default => 'neutral' }; @endphp
                            <tr>
                                <td>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $p->tenant->school_name ?? $p->tenant_id }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $p->reference }}</p>
                                </td>
                                <td class="text-sm font-semibold">{{ $currency }} {{ number_format($p->amount, 2) }}</td>
                                <td><x-ui.badge :tone="$tone" dot>{{ ucfirst($p->status) }}</x-ui.badge></td>
                                <td class="text-xs text-slate-500">{{ $p->created_at?->format('M d, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty-state icon="fa-file-invoice-dollar" title="No registration payments yet" message="Payments will appear here when schools pay the registration fee." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <x-ui.card title="Subscription plans" subtitle="Plans available to schools" icon="fa-tags" :padded="false">
            <x-slot name="actions">
                <a href="{{ route('superadmin.plans.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Manage</a>
            </x-slot>
            <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                @forelse ($plans as $plan)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $plan->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ match($plan->period){'monthly'=>'Monthly','annually'=>'Annually','multi_year'=>'More than a year (up to '.(int)($plan->max_years?:5).' yrs)','term'=>'Per term','forever'=>'Free / forever',default=>ucfirst(str_replace('_',' ',(string)$plan->period))} }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $plan->isPaid() ? ($plan->currency.' '.number_format($plan->price, 0)) : 'Free' }}</p>
                            <x-ui.badge :tone="$plan->active ? 'success' : 'neutral'">{{ $plan->active ? 'Active' : 'Hidden' }}</x-ui.badge>
                        </div>
                    </div>
                @empty
                    <div class="p-5"><x-ui.empty-state icon="fa-tags" title="No plans" message="Create subscription plans." /></div>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <div class="mt-6">
        <x-ui.card title="Monthly subscription revenue" subtitle="Last 6 months (completed registration payments)" icon="fa-chart-line">
            @if ($monthly->isEmpty())
                <x-ui.empty-state icon="fa-chart-line" title="No data yet" message="Completed payments will build this chart." />
            @else
                <div class="space-y-3">
                    @php $max = max(1, (float) $monthly->max('total')); @endphp
                    @foreach ($monthly as $row)
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-600 dark:text-slate-300">{{ $row->month }}</span>
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $currency }} {{ number_format($row->total, 2) }}</span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-100 dark:bg-neutral-800">
                                <div class="h-full rounded-full bg-indigo-500" style="width: {{ max(4, ($row->total / $max) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
