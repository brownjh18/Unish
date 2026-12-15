<x-app-layout>
    <x-ui.page-header
        title="Registration payments"
        subtitle="School registration fees collected through Pesapal."
        icon="fa-file-invoice-dollar"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.finance.index')" variant="secondary" icon="fa-arrow-left" size="sm">Finance overview</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Collected" :value="$currency.' '.number_format($stats['completed'], 2)" icon="fa-circle-check" tone="emerald" />
        <x-ui.stat label="Pending" :value="$currency.' '.number_format($stats['pending'], 2)" icon="fa-clock" tone="amber" />
        <x-ui.stat label="Failed" :value="$currency.' '.number_format($stats['failed'], 2)" icon="fa-circle-xmark" tone="rose" />
        <x-ui.stat label="Transactions" :value="number_format($stats['count'])" icon="fa-file-invoice-dollar" tone="accent" />
    </div>

    <x-ui.card title="Registration payments" :subtitle="$payments->total().' record(s)'" icon="fa-list" :padded="false">
        <x-slot name="actions">
            <form method="GET" action="{{ route('superadmin.finance.registrations') }}" data-auto-filter class="flex flex-wrap items-center gap-2">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search school or reference" class="field-input !w-56 !py-2 text-xs" autocomplete="off">
                <select name="status" class="field-input !w-auto !py-2 text-xs">
                    <option value="">All statuses</option>
                    @foreach (['completed' => 'Completed', 'pending' => 'Pending', 'failed' => 'Failed'] as $v => $l)
                        <option value="{{ $v }}" @selected(request('status')===$v)>{{ $l }}</option>
                    @endforeach
                </select>
                <select name="sort" class="field-input !w-auto !py-2 text-xs">
                    <option value="latest" @selected(request('sort','latest')==='latest')>Newest first</option>
                    <option value="oldest" @selected(request('sort')==='oldest')>Oldest first</option>
                    <option value="amount_desc" @selected(request('sort')==='amount_desc')>Amount high–low</option>
                    <option value="amount_asc" @selected(request('sort')==='amount_asc')>Amount low–high</option>
                </select>
                @if(request('search') || request('status') || (request('sort') && request('sort')!=='latest'))
                    <a href="{{ route('superadmin.finance.registrations') }}" class="btn btn-ghost btn-sm" title="Clear"><i class="fas fa-xmark"></i></a>
                @endif
            </form>
        </x-slot>
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Paid at</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $p)
                        @php $tone = match($p->status) { 'completed' => 'success', 'pending' => 'warning', 'failed' => 'danger', default => 'neutral' }; @endphp
                        <tr>
                            <td>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $p->tenant->school_name ?? $p->tenant_id }}</p>
                                <p class="text-[11px] text-slate-400">{{ $p->tenant_id }}</p>
                            </td>
                            <td class="text-xs text-slate-500">{{ $p->reference }}</td>
                            <td class="text-sm font-semibold">{{ $p->currency ?: $currency }} {{ number_format($p->amount, 2) }}</td>
                            <td><x-ui.badge :tone="$tone" dot>{{ ucfirst($p->status) }}</x-ui.badge></td>
                            <td class="text-xs text-slate-500">{{ $p->paid_at?->format('M d, Y H:i') ?? '—' }}</td>
                            <td class="text-xs text-slate-500">{{ $p->created_at?->format('M d, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-file-invoice-dollar" title="No registration payments found" message="Try a different filter." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-slot name="footer">{{ $payments->links() }}</x-slot>
    </x-ui.card>
</x-app-layout>
