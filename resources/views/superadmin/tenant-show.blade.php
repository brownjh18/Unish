@php
    $schoolName = $tenant->data['school_name'] ?? 'Unnamed school';
    $isSuspended = (bool) ($tenant->data['suspended'] ?? false);
    $planKey = $tenant->data['payment_plan'] ?? null;
    $selectedPlan = $planKey ? config('registration.plans.'.$planKey) : null;
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="$schoolName"
        :subtitle="'Tenant ID: '.$tenant->id.' · Domain: '.$tenant->domain"
        icon="fa-school"
        eyebrow="Super Admin"
    >
        <x-ui.button :href="route('superadmin.tenants.index')" variant="secondary" icon="fa-arrow-left" size="sm">All schools</x-ui.button>
        <x-ui.button :href="route('superadmin.tenants.edit', $tenant->id)" variant="primary" icon="fa-pen-to-square" size="sm">Edit school</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Users" :value="$stats['users_count'] ?? 0" icon="fa-users" tone="accent" />
        <x-ui.stat label="Classes" :value="$stats['classes_count'] ?? 0" icon="fa-chalkboard" tone="emerald" />
        <x-ui.stat label="Courses" :value="$stats['courses_count'] ?? 0" icon="fa-book-open" tone="violet" />
        <x-ui.stat label="Assignments" :value="$stats['assignments_count'] ?? 0" icon="fa-tasks" tone="amber" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="School information" icon="fa-circle-info">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-slate-500 dark:text-neutral-400">School name</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $schoolName }}</dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">School level</dt><dd class="mt-1"><x-ui.badge tone="info">{{ ucfirst($tenant->school_level ?? 'secondary') }}</x-ui.badge></dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Domain</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $tenant->domain }}</dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Status</dt><dd class="mt-1"><x-ui.badge :tone="$isSuspended ? 'danger' : 'success'" dot>{{ $isSuspended ? 'Suspended' : 'Active' }}</x-ui.badge></dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Registration payment</dt><dd class="mt-1"><x-ui.badge :tone="$tenant->hasPaidRegistrationFee() ? 'success' : 'warning'">{{ ucfirst($tenant->payment_status ?? 'unpaid') }}</x-ui.badge></dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Verification</dt><dd class="mt-1"><x-ui.badge :tone="$tenant->verification_status === 'verified' ? 'success' : ($tenant->verification_status === 'rejected' ? 'danger' : 'warning')">{{ ucfirst($tenant->verification_status ?? 'pending') }}</x-ui.badge></dd></div>
                    @if ($selectedPlan)
                        <div><dt class="text-slate-500 dark:text-neutral-400">Plan</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $selectedPlan['name'] }} · Demo</dd></div>
                    @endif
                    @if ($tenant->latestRegistrationPayment)
                        <div><dt class="text-slate-500 dark:text-neutral-400">Amount paid</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $tenant->latestRegistrationPayment->currency }} {{ number_format((float) $tenant->latestRegistrationPayment->amount, 2) }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-slate-500 dark:text-neutral-400">Payment reference</dt><dd class="mt-1 font-mono text-xs text-slate-700 dark:text-neutral-300">{{ $tenant->latestRegistrationPayment->reference }}</dd></div>
                    @endif
                    <div><dt class="text-slate-500 dark:text-neutral-400">Created</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $tenant->created_at ? $tenant->created_at->format('M j, Y') : 'N/A' }}</dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Last updated</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $tenant->updated_at ? $tenant->updated_at->format('M j, Y') : 'N/A' }}</dd></div>
                </dl>
            </x-ui.card>

            <x-ui.card title="Contact information" icon="fa-address-card">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-slate-500 dark:text-neutral-400">Address</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $tenant->data['address'] ?? '—' }}</dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Phone</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $tenant->data['phone'] ?? '—' }}</dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Email</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $tenant->data['email'] ?? '—' }}</dd></div>
                    <div><dt class="text-slate-500 dark:text-neutral-400">Website</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $tenant->data['website'] ?? '—' }}</dd></div>
                </dl>
            </x-ui.card>

            <x-ui.card title="Users" :subtitle="($stats['users_count'] ?? 0).' users'" icon="fa-users" :padded="false">
                <div class="overflow-x-auto">
                    <table class="table-premium">
                        <thead><tr><th>User</th><th>Role</th><th>Email</th><th>Joined</th></tr></thead>
                        <tbody>
                            @forelse ($tenantUsers ?? [] as $user)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-2.5">
                                            <x-ui.avatar :name="$user->name ?? 'User'" size="sm" />
                                            <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $user->name ?? 'Unnamed user' }}</span>
                                        </div>
                                    </td>
                                    <td><x-ui.badge tone="accent">{{ ucfirst($user->role ?? 'user') }}</x-ui.badge></td>
                                    <td class="text-xs text-slate-500">{{ $user->email }}</td>
                                    <td class="text-xs text-slate-500">{{ $user->created_at ? $user->created_at->format('M j, Y') : 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4"><x-ui.empty-state icon="fa-users" title="No users found" message="This school doesn't have registered users yet." /></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            @php $nameReq = $tenant->data['name_change_request'] ?? null; @endphp
            @if ($nameReq && ($nameReq['status'] ?? '') === 'pending')
                <x-ui.card title="Name change appeal" icon="fa-file-signature">
                    <div class="space-y-3 text-sm">
                        <div><dt class="text-slate-500 dark:text-neutral-400">Current name</dt><dd class="font-semibold text-slate-900 dark:text-white">{{ $schoolName }}</dd></div>
                        <div><dt class="text-slate-500 dark:text-neutral-400">Requested name</dt><dd class="font-semibold text-slate-900 dark:text-white">{{ $nameReq['requested_name'] ?? '' }}</dd></div>
                        <div><dt class="text-slate-500 dark:text-neutral-400">Reason</dt><dd class="text-slate-700 dark:text-neutral-300">{{ $nameReq['reason'] ?? '' }}</dd></div>
                        <div><dt class="text-slate-500 dark:text-neutral-400">Requested by</dt><dd class="text-slate-700 dark:text-neutral-300">{{ $nameReq['requested_by_name'] ?? 'School admin' }} ? {{ !empty($nameReq['requested_at']) ? \Illuminate\Support\Carbon::parse($nameReq['requested_at'])->format('M j, Y H:i') : '' }}</dd></div>
                        <div class="flex gap-2 pt-2">
                            <form method="POST" action="{{ route('superadmin.tenants.name-change.approve', $tenant->id) }}">
                                @csrf
                                <input type="hidden" name="redirect_to" value="{{ url()->current() }}">
                                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-check"></i> Approve</button>
                            </form>
                            <form method="POST" action="{{ route('superadmin.tenants.name-change.reject', $tenant->id) }}" onsubmit="return confirm('Reject this name change request?')">
                                @csrf
                                <input type="hidden" name="redirect_to" value="{{ url()->current() }}">
                                <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-xmark"></i> Reject</button>
                            </form>
                        </div>
                    </div>
                </x-ui.card>
            @endif

            <x-ui.card title="Actions" icon="fa-bolt">
                <div class="space-y-3">
                    @if ($tenant->verification_status !== 'verified')
                        @if ($tenant->requiresPaymentBeforeVerification())
                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
                                <i class="fas fa-triangle-exclamation mr-1"></i> Payment required before verification.
                            </div>
                        @endif
                        <form method="POST" action="{{ route('superadmin.tenants.verify', $tenant->id) }}">
                            @csrf
                            <input type="hidden" name="redirect_to" value="{{ url()->current() }}">
                            <button type="submit" @disabled($tenant->requiresPaymentBeforeVerification()) class="btn btn-primary w-full justify-center disabled:cursor-not-allowed disabled:opacity-50"><i class="fas fa-circle-check"></i> Verify school</button>
                        </form>
                        <form method="POST" action="{{ route('superadmin.tenants.reject', $tenant->id) }}" onsubmit="return confirm('Reject this school verification?')">
                            @csrf
                            <input type="hidden" name="redirect_to" value="{{ url()->current() }}">
                            <button type="submit" class="btn btn-secondary w-full justify-center"><i class="fas fa-circle-xmark"></i> Reject verification</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ $isSuspended ? route('superadmin.tenants.activate', $tenant->id) : route('superadmin.tenants.suspend', $tenant->id) }}" onsubmit="return confirm('Are you sure you want to {{ $isSuspended ? 'activate' : 'suspend' }} this school?')">
                        @csrf
                        @method('POST')
                        <input type="hidden" name="redirect_to" value="{{ route('superadmin.tenants.show', $tenant->id) }}">
                        <button type="submit" class="btn {{ $isSuspended ? 'btn-primary' : 'btn-secondary' }} w-full justify-center">
                            <i class="fas {{ $isSuspended ? 'fa-play' : 'fa-pause' }}"></i> {{ $isSuspended ? 'Activate school' : 'Suspend school' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('superadmin.tenants.delete', $tenant->id) }}" onsubmit="return confirm('Move this school to the recycle bin? Its data will be preserved and its email addresses can be reused for new accounts.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-full justify-center"><i class="fas fa-trash-can"></i> Move to recycle bin</button>
                    </form>
                </div>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
