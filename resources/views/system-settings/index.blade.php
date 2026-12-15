<x-app-layout>
    <x-ui.page-header
        title="System settings"
        subtitle="Configure application settings and maintenance actions."
        icon="fa-gear"
        eyebrow="Super Admin"
    />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Status" value="Online" icon="fa-circle-check" tone="emerald" />
        <x-ui.stat label="Environment" :value="app()->environment()" icon="fa-server" tone="accent" />
        <x-ui.stat label="Laravel" :value="app()->version()" icon="fa-code" tone="violet" />
        <x-ui.stat label="PHP" :value="PHP_VERSION" icon="fa-microchip" tone="amber" />
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-ui.card title="Application settings" icon="fa-sliders">
            <form method="post" action="{{ route('system-settings.update') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="field-label">Application name</label>
                    <input type="text" name="app_name" value="{{ $settings['app_name'] ?? '' }}" class="field-input" placeholder="Unish">
                </div>
                <div>
                    <label class="field-label">Timezone</label>
                    <select name="timezone" class="field-select">
                        @foreach (['UTC','America/New_York','Europe/London','Asia/Tokyo'] as $tz)
                            <option value="{{ $tz }}" @selected(($settings['timezone'] ?? '') === $tz)>{{ $tz }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Language</label>
                    <select name="locale" class="field-select">
                        @foreach (['en' => 'English', 'es' => 'Spanish', 'fr' => 'French', 'de' => 'German'] as $val => $label)
                            <option value="{{ $val }}" @selected(($settings['locale'] ?? '') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end">
                    <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Update settings</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        <x-ui.card title="Maintenance" icon="fa-screwdriver-wrench">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 p-4 dark:border-neutral-700">
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">Cache management</p>
                        <p class="text-xs text-slate-500 dark:text-neutral-400">Clear application cache to improve performance.</p>
                    </div>
                    <form method="POST" action="{{ route('system-settings.clear-cache') }}">@csrf
                        <x-ui.button type="submit" variant="secondary" size="sm">Clear cache</x-ui.button>
                    </form>
                </div>
                <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 p-4 dark:border-neutral-700">
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">System backup</p>
                        <p class="text-xs text-slate-500 dark:text-neutral-400">Create a backup of system data and configurations.</p>
                    </div>
                    <form method="POST" action="{{ route('system-settings.backup') }}">@csrf
                        <x-ui.button type="submit" variant="secondary" size="sm">Create backup</x-ui.button>
                    </form>
                </div>
            </div>
        </x-ui.card>
    </div>

    <x-ui.card class="mt-6" title="System information" icon="fa-circle-info">
        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 xl:grid-cols-4">
            <div><dt class="text-slate-500 dark:text-neutral-400">PHP version</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ PHP_VERSION }}</dd></div>
            <div><dt class="text-slate-500 dark:text-neutral-400">Memory limit</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $settings['memory_limit'] ?? 'N/A' }}</dd></div>
            <div><dt class="text-slate-500 dark:text-neutral-400">Upload size</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $settings['file_upload_size'] ?? 'N/A' }}</dd></div>
            <div><dt class="text-slate-500 dark:text-neutral-400">Database</dt><dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ config('database.default') }}</dd></div>
        </dl>
    </x-ui.card>
</x-app-layout>
