@php
    $data = $tenant->data ?? [];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Verification queue"
        subtitle="Review newly registered schools before they go live."
        icon="fa-hourglass-half"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.tenants.index')" variant="secondary" icon="fa-arrow-left" size="sm">All schools</x-ui.button>
    </x-ui.page-header>

    <div class="space-y-4">
        @forelse ($tenants as $tenant)
            <x-ui.card>
                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex items-start gap-4">
                        <span class="accent-gradient flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-xl text-white shadow-lg">
                            <i class="fas fa-school"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white">{{ $tenant->school_name }}</h3>
                                <x-ui.badge tone="warning" dot>Pending verification</x-ui.badge>
                            </div>
                            <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">
                                {{ ucfirst($tenant->school_level ?? 'school') }} · {{ $tenant->school_category ?? 'general' }} · registered {{ $tenant->created_at?->diffForHumans() }}
                            </p>
                            <div class="mt-3 grid grid-cols-1 gap-x-6 gap-y-1.5 text-xs text-slate-500 dark:text-neutral-400 sm:grid-cols-2">
                                <p><i class="fas fa-globe mr-1.5 text-slate-400"></i>{{ $tenant->domain ?: 'No domain' }}</p>
                                <p><i class="fas fa-envelope mr-1.5 text-slate-400"></i>{{ $data['email'] ?? 'No email' }}</p>
                                <p><i class="fas fa-phone mr-1.5 text-slate-400"></i>{{ $data['phone'] ?? 'No phone' }}</p>
                                <p><i class="fas fa-users mr-1.5 text-slate-400"></i>{{ $tenant->users_count }} user accounts</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 lg:flex-col lg:items-stretch">
                        <form method="POST" action="{{ route('superadmin.tenants.verify', $tenant->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm w-full"><i class="fas fa-check"></i> Verify school</button>
                        </form>
                        <form method="POST" action="{{ route('superadmin.tenants.reject', $tenant->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm w-full text-rose-600 dark:text-rose-400"><i class="fas fa-xmark"></i> Reject</button>
                        </form>
                        <a href="{{ route('superadmin.tenants.show', $tenant->id) }}" class="btn btn-ghost btn-sm w-full"><i class="fas fa-eye"></i> Review details</a>
                    </div>
                </div>
            </x-ui.card>
        @empty
            <x-ui.card>
                <x-ui.empty-state icon="fa-circle-check" title="Queue is clear" message="There are no schools waiting for verification right now." />
            </x-ui.card>
        @endforelse
    </div>

    @if ($tenants->hasPages())
        <div class="mt-6">{{ $tenants->links() }}</div>
    @endif
</x-app-layout>
