@php
    $superadmin = auth()->user();
    $firstName = explode(' ', trim($superadmin->name))[0] ?? $superadmin->name;
    $greeting = now()->hour < 12 ? 'Good morning' : (now()->hour < 17 ? 'Good afternoon' : 'Good evening');

    $statusTone = function ($tenant) {
        if ($tenant->is_suspended) {
            return ['danger', 'Suspended'];
        }

        return match ($tenant->verification_status) {
            'verified' => ['success', 'Verified'],
            'pending' => ['warning', 'Pending'],
            'rejected' => ['danger', 'Rejected'],
            default => ['neutral', ucfirst($tenant->verification_status ?? 'Unknown')],
        };
    };
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$greeting.', '.$firstName"
        subtitle="Platform-wide control over every school, account and subscription on Unish."
        icon="fa-shield-halved"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.tenants.pending')" variant="secondary" icon="fa-hourglass-half" size="sm">Verification queue</x-ui.button>
        <x-ui.button :href="route('superadmin.tenants.create')" variant="primary" icon="fa-plus" size="sm">Add school</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Schools" :value="$totalTenants" icon="fa-school" tone="accent" :hint="$activeTenants.' active'" />
        <x-ui.stat label="Pending verification" :value="$pendingTenants" icon="fa-hourglass-half" :tone="$pendingTenants > 0 ? 'amber' : 'slate'" hint="Awaiting review" />
        <x-ui.stat label="Total users" :value="number_format($totalUsers)" icon="fa-users" tone="violet" :hint="$totalStudents.' students'" />
        <x-ui.stat label="Platform revenue" :value="'$'.number_format($totalRevenue ?? 0, 0)" icon="fa-sack-dollar" tone="emerald" hint="Completed payments" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="accent-gradient relative overflow-hidden rounded-2xl p-6 text-white shadow-lg shadow-slate-900/10 xl:col-span-2">
            <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-20 right-20 h-56 w-56 rounded-full bg-white/10"></div>
            <div class="relative flex h-full flex-col justify-between gap-6">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-white/70">Platform health</p>
                    <h3 class="font-display mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $activeTenants }} of {{ $totalTenants }} schools are live</h3>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-white/80">{{ $totalTeachers }} teachers and {{ number_format($totalStudents) }} learners are currently served across the platform.</p>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-white/12 px-4 py-3 backdrop-blur-sm ring-1 ring-white/10">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-white/70">Verified</p>
                        <p class="mt-1 font-display text-2xl font-bold">{{ $activeTenants }}</p>
                    </div>
                    <div class="rounded-xl bg-white/12 px-4 py-3 backdrop-blur-sm ring-1 ring-white/10">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-white/70">Pending</p>
                        <p class="mt-1 font-display text-2xl font-bold">{{ $pendingTenants }}</p>
                    </div>
                    <div class="rounded-xl bg-white/12 px-4 py-3 backdrop-blur-sm ring-1 ring-white/10">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-white/70">Suspended</p>
                        <p class="mt-1 font-display text-2xl font-bold">{{ $suspendedTenants }}</p>
                    </div>
                </div>
            </div>
        </div>

        <x-ui.card title="Platform mix" subtitle="Accounts by role" icon="fa-chart-pie">
            <div class="space-y-4">
                <x-ui.progress :value="$totalStudents" :max="max($totalUsers, 1)" label="Students" :hint="$totalStudents.' accounts'" />
                <x-ui.progress :value="$totalTeachers" :max="max($totalUsers, 1)" label="Teachers" :hint="$totalTeachers.' accounts'" />
                <x-ui.progress :value="max($totalUsers - $totalStudents - $totalTeachers, 0)" :max="max($totalUsers, 1)" label="Administrators" :hint="max($totalUsers - $totalStudents - $totalTeachers, 0).' accounts'" />
            </div>
            <x-slot name="footer">
                <a href="{{ route('superadmin.analytics') }}" class="text-xs font-semibold accent-text hover:underline">Open full analytics <i class="fas fa-arrow-right ml-1 text-[10px]"></i></a>
            </x-slot>
        </x-ui.card>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Recently onboarded schools" subtitle="Latest tenants on the platform" icon="fa-school" :padded="false">
            <x-slot name="actions">
                <x-ui.button :href="route('superadmin.tenants.index')" variant="ghost" size="sm">View all</x-ui.button>
            </x-slot>

            <div class="overflow-x-auto">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th>School</th>
                            <th>Domain</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tenants as $tenant)
                            @php [$tone, $label] = $statusTone($tenant); @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-school"></i></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $tenant->school_name }}</p>
                                            <p class="truncate text-[11px] text-slate-400">{{ ucfirst($tenant->school_level ?? 'school') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-xs text-slate-500">{{ $tenant->domain ?: '—' }}</td>
                                <td><x-ui.badge :tone="$tone" dot>{{ $label }}</x-ui.badge></td>
                                <td class="text-xs text-slate-500">{{ $tenant->created_at?->format('M d, Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('superadmin.tenants.show', $tenant->id) }}" class="text-xs font-semibold accent-text hover:underline">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-ui.empty-state icon="fa-school" title="No schools yet" message="Add your first school to get started." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div class="space-y-6">
            <x-ui.card title="Quick actions" icon="fa-bolt">
                <div class="grid grid-cols-2 gap-3">
                    @foreach ([
                        ['superadmin.tenants.index', 'fa-school', 'All schools'],
                        ['superadmin.tenants.create', 'fa-plus', 'Add school'],
                        ['superadmin.activity', 'fa-wave-square', 'Activity log'],
                        ['system-settings.index', 'fa-sliders', 'Settings'],
                    ] as [$route, $icon, $label])
                        <a href="{{ route($route) }}" class="surface-hover group flex flex-col items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/50 px-2 py-4 text-xs font-semibold text-slate-700 dark:border-neutral-700 dark:bg-neutral-800/40 dark:text-neutral-200">
                            <span class="icon-tile h-10 w-10 text-sm transition group-hover:scale-105"><i class="fas {{ $icon }}"></i></span>
                            <span class="text-center">{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>

            <x-ui.card title="Latest payments" icon="fa-receipt">
                <div class="space-y-3">
                    @forelse ($recentPayments as $payment)
                        <div class="flex items-center justify-between gap-3 rounded-xl px-1 py-1">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $payment->tenant->school_name ?? 'School' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $payment->created_at?->format('M d, Y') }}</p>
                            </div>
                            <span class="shrink-0 text-sm font-bold text-slate-700 dark:text-neutral-200">${{ number_format($payment->amount ?? 0, 2) }}</span>
                        </div>
                    @empty
                        <x-ui.empty-state icon="fa-receipt" title="No payments" message="Registration payments will appear here." />
                    @endforelse
                </div>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>

