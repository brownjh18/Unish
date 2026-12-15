<x-app-layout>
    <x-ui.page-header
        title="Add a school"
        subtitle="Create a tenant, its domain and the first administrator account."
        icon="fa-plus"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.tenants.index')" variant="secondary" icon="fa-arrow-left" size="sm">All schools</x-ui.button>
    </x-ui.page-header>

    <form method="POST" action="{{ route('superadmin.tenants.store') }}" class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        @csrf

        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="School details" icon="fa-school">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-ui.input name="school_name" label="School name" :value="old('school_name')" required placeholder="e.g. Greenhill Primary School" />
                    </div>
                    <x-ui.select name="school_level" label="School level" :options="['primary' => 'Primary', 'secondary' => 'Secondary', 'tertiary' => 'Tertiary']" :selected="old('school_level')" :placeholder="null" required />
                    <x-ui.input name="school_category" label="Category" :value="old('school_category')" placeholder="e.g. local, international" />
                    <div class="sm:col-span-2">
                        <x-ui.input name="school_address" label="Address" :value="old('school_address')" required />
                    </div>
                    <x-ui.input name="school_phone" label="Phone" :value="old('school_phone')" required />
                    <x-ui.input name="school_email" type="email" label="School email" :value="old('school_email')" required />
                    <div class="sm:col-span-2">
                        <x-ui.input name="school_website" type="url" label="Website" :value="old('school_website')" placeholder="https://" />
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="First administrator" subtitle="This account can manage the school immediately." icon="fa-user-shield">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <x-ui.input name="admin_first_name" label="First name" :value="old('admin_first_name')" required />
                    <x-ui.input name="admin_last_name" label="Last name" :value="old('admin_last_name')" required />
                    <x-ui.input name="admin_email" type="email" label="Email address" :value="old('admin_email')" required />
                    <x-ui.input name="admin_phone" label="Phone" :value="old('admin_phone')" required />
                    <x-ui.select name="admin_gender" label="Gender" :options="['male' => 'Male', 'female' => 'Female', 'other' => 'Other']" :selected="old('admin_gender')" :placeholder="null" required />
                    <x-ui.input name="admin_address" label="Address" :value="old('admin_address')" required />
                    <x-ui.input name="password" type="password" label="Password" required hint="At least 8 characters" />
                    <x-ui.input name="password_confirmation" type="password" label="Confirm password" required />
                </div>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Domain" subtitle="The school's unique web address." icon="fa-globe">
                <x-ui.input name="domain" label="Domain" :value="old('domain')" required placeholder="greenhill.unish.test" hint="Must be unique across the platform." />
                <div class="mt-4 rounded-xl bg-slate-50 p-3 text-xs leading-relaxed text-slate-500 dark:bg-neutral-800/60 dark:text-neutral-400">
                    <p class="font-semibold text-slate-700 dark:text-neutral-200">What happens next?</p>
                    <p class="mt-1">The school is created as verified with a paid demo plan. The administrator can sign in immediately with the email and password you set.</p>
                </div>
            </x-ui.card>

            <x-ui.card title="Ready to create" icon="fa-rocket">
                <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">Double-check the school name, domain and administrator email before continuing.</p>
                <div class="mt-4 space-y-2">
                    <button type="submit" class="btn btn-primary w-full"><i class="fas fa-plus"></i> Create school</button>
                    <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-secondary w-full">Cancel</a>
                </div>
            </x-ui.card>
        </div>
    </form>
</x-app-layout>
