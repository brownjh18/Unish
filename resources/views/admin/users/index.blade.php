@php
    $roleTone = ['student' => 'success', 'teacher' => 'violet', 'admin' => 'warning', 'superadmin' => 'info'];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Users"
        subtitle="Manage every student, teacher and administrator in your school."
        icon="fa-users"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.users.create')" variant="primary" icon="fa-user-plus" size="sm">Add user</x-ui.button>
    </x-ui.page-header>

    <div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-ui.stat label="All users" :value="number_format($stats['total'])" icon="fa-users" tone="accent" />
        <x-ui.stat label="Students" :value="number_format($stats['students'])" icon="fa-user-graduate" tone="emerald" />
        <x-ui.stat label="Teachers" :value="number_format($stats['teachers'])" icon="fa-chalkboard-user" tone="violet" />
        <x-ui.stat label="Administrators" :value="number_format($stats['admins'])" icon="fa-user-shield" tone="amber" />
    </div>

    <x-ui.card title="Directory" :subtitle="$users->total().' accounts'" icon="fa-address-book" :padded="false">
        <x-slot name="actions">
            <form method="GET" action="{{ route('admin.users.index') }}" data-auto-filter class="flex flex-wrap items-center gap-2">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or email"
                       class="field-input !w-56 !py-2 text-xs" autocomplete="off">
                <select name="role" class="field-input !w-auto !py-2 text-xs">
                    <option value="">All roles</option>
                    @foreach (['student' => 'Students', 'teacher' => 'Teachers', 'admin' => 'Administrators'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="sort" class="field-input !w-auto !py-2 text-xs">
                    <option value="latest" @selected(request('sort','latest')==='latest')>Newest first</option>
                    <option value="oldest" @selected(request('sort')==='oldest')>Oldest first</option>
                    <option value="name_asc" @selected(request('sort')==='name_asc')>Name A–Z</option>
                    <option value="name_desc" @selected(request('sort')==='name_desc')>Name Z–A</option>
                </select>
                <noscript><button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i> Filter</button></noscript>
                @if(request('search') || request('role') || (request('sort') && request('sort')!=='latest'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm" title="Clear"><i class="fas fa-xmark"></i></a>
                @endif
            </form>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <x-ui.avatar :name="$user->name" :url="$user->profile_picture_url" size="sm" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $user->phone_number ?: 'No phone' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs text-slate-500">{{ $user->email }}</td>
                            <td><x-ui.badge :tone="$roleTone[$user->role] ?? 'neutral'">{{ ucfirst($user->role) }}</x-ui.badge></td>
                            <td class="text-xs text-slate-500">{{ $user->created_at?->format('M d, Y') }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-ui.empty-state icon="fa-users" title="No users found" message="Try a different search, or add your first user." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slot name="footer">{{ $users->links() }}</x-slot>
    </x-ui.card>
</x-app-layout>
