<x-app-layout>
    <x-ui.page-header
        title="Add a user"
        subtitle="Create a new account for a student, teacher or administrator."
        icon="fa-user-plus"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.users.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to users</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Account details" subtitle="The user can sign in immediately after creation." icon="fa-id-card">
                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <x-ui.input name="name" label="Full name" :value="old('name')" required placeholder="e.g. Amina Okello" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-ui.input name="email" type="email" label="Email address" :value="old('email')" required placeholder="name@school.ac.ug" />
                        </div>
                        <x-ui.select name="role" label="Role" :options="['student' => 'Student', 'teacher' => 'Teacher', 'admin' => 'Administrator']" :selected="old('role')" required />
                        <x-ui.input name="phone_number" label="Phone (optional)" :value="old('phone_number')" placeholder="+256 ..." />
                        <x-ui.input name="password" type="password" label="Password" required hint="At least 8 characters" />
                        <x-ui.input name="password_confirmation" type="password" label="Confirm password" required />
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.users.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Create user</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Role guide" icon="fa-circle-info">
            <div class="space-y-3">
                @foreach ([
                    ['success', 'fa-user-graduate', 'Student', 'Learns, submits assignments and views results.'],
                    ['violet', 'fa-chalkboard-user', 'Teacher', 'Runs classes, marks work and posts resources.'],
                    ['warning', 'fa-user-shield', 'Administrator', 'Manages the whole school workspace.'],
                ] as [$tone, $icon, $label, $description])
                    <div class="flex items-start gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                        <span class="icon-tile h-9 w-9 shrink-0 text-xs"><i class="fas {{ $icon }}"></i></span>
                        <div>
                            <x-ui.badge :tone="$tone">{{ $label }}</x-ui.badge>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-500 dark:text-neutral-400">{{ $description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
