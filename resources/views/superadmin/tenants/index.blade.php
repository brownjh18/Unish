@php
    $statusMeta = function ($tenant) {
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
        title="Schools"
        subtitle="Every tenant on the Unish platform."
        icon="fa-school"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.tenants.pending')" variant="secondary" icon="fa-hourglass-half" size="sm">Verification queue</x-ui.button>
        <x-ui.button :href="route('superadmin.tenants.create')" variant="primary" icon="fa-plus" size="sm">Add school</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-ui.stat label="Total" :value="$stats['total']" icon="fa-school" tone="accent" />
        <x-ui.stat label="Verified" :value="$stats['verified']" icon="fa-circle-check" tone="emerald" />
        <x-ui.stat label="Pending" :value="$stats['pending']" icon="fa-hourglass-half" tone="amber" />
        <x-ui.stat label="Suspended" :value="$stats['suspended']" icon="fa-ban" tone="rose" />
    </div>

    <x-ui.card title="All schools" :subtitle="$tenants->total().' schools'" icon="fa-list" :padded="false">
        <x-slot name="actions">
            <form method="GET" action="{{ route('superadmin.tenants.index') }}" data-auto-filter class="flex flex-wrap items-center gap-2">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name, domain or ID"
                       class="field-input !w-56 !py-2 text-xs" autocomplete="off">
                <select name="status" class="field-input !w-auto !py-2 text-xs">
                    <option value="">All statuses</option>
                    @foreach (['verified' => 'Verified', 'pending' => 'Pending', 'rejected' => 'Rejected', 'suspended' => 'Suspended'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="sort" class="field-input !w-auto !py-2 text-xs">
                    <option value="latest" @selected(request('sort','latest')==='latest')>Newest first</option>
                    <option value="oldest" @selected(request('sort')==='oldest')>Oldest first</option>
                    <option value="name_asc" @selected(request('sort')==='name_asc')>Name A–Z</option>
                    <option value="name_desc" @selected(request('sort')==='name_desc')>Name Z–A</option>
                </select>
                <noscript><button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i> Filter</button></noscript>
                @if(request()->hasAny(['search','status','sort']) && (request('search') || request('status') || (request('sort') && request('sort')!=='latest')))
                    <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-ghost btn-sm" title="Clear"><i class="fas fa-xmark"></i></a>
                @endif
            </form>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Domain</th>
                        <th class="text-center">Users</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tenants as $tenant)
                        @php [$tone, $label] = $statusMeta($tenant); @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="icon-tile h-9 w-9 text-xs"><i class="fas fa-school"></i></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $tenant->school_name }}</p>
                                        <p class="text-[11px] capitalize text-slate-400">{{ $tenant->school_level ?? 'school' }} · {{ $tenant->school_category ?? 'general' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs">{{ $tenant->domain ?: '—' }}</td>
                            <td class="text-center text-sm font-semibold">{{ $tenant->users_count }}</td>
                            <td><x-ui.badge :tone="$tone" dot>{{ $label }}</x-ui.badge></td>
                            <td class="text-xs text-slate-500">{{ $tenant->created_at?->format('M d, Y') }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('superadmin.tenants.show', $tenant->id) }}" class="btn btn-ghost btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('superadmin.tenants.edit', $tenant->id) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    @if ($tenant->verification_status === 'pending')
                                        <form method="POST" action="{{ route('superadmin.tenants.verify', $tenant->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-soft btn-sm" title="Verify"><i class="fas fa-check"></i></button>
                                        </form>
                                    @endif
                                    @if ($tenant->is_suspended)
                                        <form method="POST" action="{{ route('superadmin.tenants.activate', $tenant->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm" title="Activate"><i class="fas fa-play"></i></button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('superadmin.tenants.suspend', $tenant->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm" title="Suspend"><i class="fas fa-pause"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-school" title="No schools found" message="Try a different filter or add a new school." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slot name="footer">
            {{ $tenants->links() }}
        </x-slot>
    </x-ui.card>
</x-app-layout>
