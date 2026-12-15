<x-app-layout>
    <x-ui.page-header title="Dashboard" subtitle="Welcome back to your workspace." icon="fa-house" eyebrow="Overview" />
    <x-ui.card>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-600 dark:text-neutral-300">You're logged in as <span class="font-semibold text-slate-900 dark:text-white">{{ auth()->user()->name }}</span>.</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-neutral-400">Use the sidebar to navigate your workspace.</p>
            </div>
            @php
                $role = auth()->user()->role;
                $route = match ($role) {
                    'admin' => route('admin.dashboard'),
                    'teacher' => route('teacher.dashboard'),
                    'superadmin' => route('superadmin.dashboard'),
                    'student' => route('student.dashboard'),
                    default => route('dashboard'),
                };
            @endphp
            <x-ui.button :href="$route" variant="primary" icon="fa-arrow-right">Go to dashboard</x-ui.button>
        </div>
    </x-ui.card>
</x-app-layout>
