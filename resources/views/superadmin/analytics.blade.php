<x-app-layout>
    <x-ui.page-header
        title="System analytics"
        subtitle="Platform-wide performance, growth and school health."
        icon="fa-chart-line"
        eyebrow="Super Admin"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Total schools" :value="$totalTenants ?? 0" icon="fa-school" tone="accent" />
        <x-ui.stat label="Active schools" :value="$activeTenants ?? 0" icon="fa-circle-check" tone="emerald" />
        <x-ui.stat label="Total users" :value="$totalUsers ?? 0" icon="fa-users" tone="violet" />
        <x-ui.stat label="Revenue" :value="'$'.number_format((float) ($totalRevenue ?? 0), 2)" icon="fa-sack-dollar" tone="amber" />
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Students" :value="$totalStudents ?? 0" icon="fa-user-graduate" tone="emerald" />
        <x-ui.stat label="Teachers" :value="$totalTeachers ?? 0" icon="fa-chalkboard-user" tone="violet" />
        <x-ui.stat label="Classes" :value="$totalClasses ?? 0" icon="fa-chalkboard" tone="info" />
        <x-ui.stat label="Pending payments" :value="$pendingPayments ?? 0" icon="fa-file-invoice-dollar" tone="amber" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="School status" icon="fa-chart-pie">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-xl bg-slate-50 p-4 dark:bg-neutral-800/60">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Active</p>
                        <p class="font-display mt-1 text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $activeTenants ?? 0 }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4 dark:bg-neutral-800/60">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Pending</p>
                        <p class="font-display mt-1 text-2xl font-extrabold text-amber-600 dark:text-amber-400">{{ $pendingTenants ?? 0 }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4 dark:bg-neutral-800/60">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Suspended</p>
                        <p class="font-display mt-1 text-2xl font-extrabold text-rose-600 dark:text-rose-400">{{ $suspendedTenants ?? 0 }}</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Recent schools" subtitle="Latest tenant registrations" icon="fa-building-columns" :padded="false">
                <div class="overflow-x-auto">
                    <table class="table-premium">
                        <thead><tr><th>School</th><th>Domain</th><th>Status</th><th>Created</th></tr></thead>
                        <tbody>
                            @forelse (($recentTenants ?? collect()) as $tenant)
                                @php $isSuspended = (bool) ($tenant->data['suspended'] ?? false); @endphp
                                <tr>
                                    <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $tenant->data['school_name'] ?? 'Unnamed school' }}</td>
                                    <td class="text-xs text-slate-500">{{ $tenant->domains->first()->domain ?? $tenant->domain ?? '—' }}</td>
                                    <td>
                                        <x-ui.badge :tone="$isSuspended ? 'danger' : ($tenant->verification_status === 'verified' ? 'success' : 'warning')">
                                            {{ $isSuspended ? 'Suspended' : ucfirst($tenant->verification_status ?? 'pending') }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="text-xs text-slate-500">{{ $tenant->created_at ? $tenant->created_at->format('M j, Y') : '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4"><x-ui.empty-state icon="fa-school" title="No schools yet" message="Recent schools will appear here." /></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="User breakdown" icon="fa-users">
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between"><span class="text-slate-500 dark:text-neutral-400">Admins</span><span class="font-semibold text-slate-900 dark:text-white">{{ $totalAdmins ?? 0 }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500 dark:text-neutral-400">Teachers</span><span class="font-semibold text-slate-900 dark:text-white">{{ $totalTeachers ?? 0 }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500 dark:text-neutral-400">Students</span><span class="font-semibold text-slate-900 dark:text-white">{{ $totalStudents ?? 0 }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500 dark:text-neutral-400">Courses</span><span class="font-semibold text-slate-900 dark:text-white">{{ $totalCourses ?? 0 }}</span></div>
                </div>
            </x-ui.card>

            <x-ui.card title="School levels" icon="fa-layer-group">
                <div class="space-y-3">
                    @forelse (($levelBreakdown ?? collect()) as $level)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600 dark:text-neutral-300">{{ ucfirst($level->school_level ?? 'unknown') }}</span>
                            <x-ui.badge tone="accent">{{ $level->total }}</x-ui.badge>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 dark:text-neutral-400">No level data available.</p>
                    @endforelse
                </div>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
