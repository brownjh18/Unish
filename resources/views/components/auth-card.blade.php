@props(['logo'])

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-slate-950 transition-colors">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-slate-900 shadow-md overflow-hidden sm:rounded-lg border border-gray-200 dark:border-slate-700">
        {{ $logo }}

        {{ $slot }}
    </div>
</div>