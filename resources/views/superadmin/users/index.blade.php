<x-app-layout>
    <x-ui.page-header
        title="All users"
        subtitle="Every account across all schools on the platform."
        icon="fa-users"
        eyebrow="Super Admin"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Total users" :value="number_format($stats['total'])" icon="fa-users" tone="accent" />
        <x-ui.stat label="Students" :value="number_format($stats['students'])" icon="fa-user-graduate" tone="emerald" />
        <x-ui.stat label="Teachers" :value="number_format($stats['teachers'])" icon="fa-chalkboard-user" tone="violet" />
        <x-ui.stat label="Admins" :value="number_format($stats['admins'])" icon="fa-user-shield" tone="amber" />
    </div>

    <x-ui.card class="mb-6" title="Filter users" icon="fa-filter">
        <form method="GET" data-auto-filter class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-6 xl:items-end">
            <div class="xl:col-span-2">
                <label for="search" class="field-label">Search</label>
                <input id="search" type="search" name="search" value="{{ request('search') }}" placeholder="Name or email" class="field-input" autocomplete="off">
            </div>
            <div>
                <label for="role" class="field-label">Role</label>
                <select id="role" name="role" class="field-select">
                    <option value="">All roles</option>
                    @foreach (['superadmin' => 'Super Admin', 'admin' => 'Admin', 'teacher' => 'Teacher', 'student' => 'Student'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tenant_id" class="field-label">School</label>
                <select id="tenant_id" name="tenant_id" class="field-select">
                    <option value="">All schools</option>
                    @foreach ($tenants as $tenant)
                        @php $name = $tenant->data['school_name'] ?? $tenant->id; @endphp
                        <option value="{{ $tenant->id }}" @selected(request('tenant_id') == $tenant->id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort" class="field-label">Sort</label>
                <select id="sort" name="sort" class="field-select">
                    <option value="latest" @selected(request('sort','latest')==='latest')>Newest first</option>
                    <option value="oldest" @selected(request('sort')==='oldest')>Oldest first</option>
                    <option value="name_asc" @selected(request('sort')==='name_asc')>Name A–Z</option>
                    <option value="name_desc" @selected(request('sort')==='name_desc')>Name Z–A</option>
                </select>
            </div>
            <div class="flex gap-2">
                <x-ui.button :href="route('superadmin.users.index')" variant="secondary" icon="fa-rotate-left" class="w-full">Reset</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <x-ui.card title="Users" :subtitle="$users->total().' accounts'" icon="fa-users" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>School</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        @php
                            $school = $u->tenant->data['school_name'] ?? ($u->tenant_id ? $u->tenant_id : 'Platform');
                            $roleTone = match ($u->role) { 'superadmin' => 'info', 'admin' => 'warning', 'teacher' => 'violet', 'student' => 'success', default => 'neutral' };
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$u->name" :url="$u->profile_picture_url ?? null" size="sm" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $u->name }}</p>
                                        <p class="truncate text-[11px] text-slate-400">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td><x-ui.badge :tone="$roleTone">{{ ucfirst($u->role) }}</x-ui.badge></td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $school }}</td>
                            <td class="text-xs text-slate-500">{{ $u->created_at?->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-ui.empty-state icon="fa-users" title="No users found" message="Try adjusting your filters." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-neutral-800 sm:px-6">{{ $users->links() }}</div>
        @endif
    </x-ui.card>
</x-app-layout>
