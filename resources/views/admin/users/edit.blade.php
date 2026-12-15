<x-app-layout>
    <x-ui.page-header
        :title="'Edit '.$user->name"
        subtitle="Update this account's details and role."
        icon="fa-user-pen"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.users.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to users</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Account details" icon="fa-id-card">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <x-ui.input name="name" label="Full name" :value="$user->name" required />
                        </div>
                        <div class="sm:col-span-2">
                            <x-ui.input name="email" type="email" label="Email address" :value="$user->email" required />
                        </div>
                        <x-ui.select name="role" label="Role" :options="['student' => 'Student', 'teacher' => 'Teacher', 'admin' => 'Administrator']" :selected="$user->role" required />
                        <x-ui.input name="phone_number" label="Phone (optional)" :value="$user->phone_number" />
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.users.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Account overview" icon="fa-circle-info">
            <div class="flex flex-col items-center pb-4 text-center">
                <x-ui.avatar :name="$user->name" :url="$user->profile_picture_url" size="xl" />
                <p class="mt-3 text-sm font-bold text-slate-900 dark:text-white">{{ $user->name }}</p>
                <p class="text-xs text-slate-500 dark:text-neutral-400">{{ $user->email }}</p>
                <div class="mt-2"><x-ui.badge tone="accent">{{ ucfirst($user->role) }}</x-ui.badge></div>
            </div>
            <dl class="space-y-3 border-t border-slate-100 pt-4 text-sm dark:border-neutral-800">
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Joined</dt>
                    <dd class="font-semibold">{{ $user->created_at?->format('M d, Y') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Verified</dt>
                    <dd class="font-semibold">{{ $user->email_verified_at ? 'Yes' : 'No' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500 dark:text-neutral-400">Phone</dt>
                    <dd class="font-semibold">{{ $user->phone_number ?: '—' }}</dd>
                </div>
            </dl>
        </x-ui.card>
    </div>
</x-app-layout>
