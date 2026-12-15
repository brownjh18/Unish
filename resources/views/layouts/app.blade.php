<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('components.theme-init')
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <title>@isset($title){{ $title }} ? @endisset{{ config('app.name', 'Unish') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|plus-jakarta-sans:500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak]{display:none !important}</style>
    </head>
    <body data-role="{{ auth()->user()->role ?? 'student' }}" class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased dark:bg-neutral-950 dark:text-neutral-100">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen">
            <div class="print:hidden">@include('layouts.partials.sidebar')</div>

            <div class="min-h-screen lg:pl-72 print:pl-0">
                <div class="print:hidden">@include('layouts.partials.topbar')</div>

                <main class="{{ ($fullWidth ?? false) ? 'px-0 py-0 sm:px-0 lg:px-0' : 'px-4 py-6 sm:px-6 lg:px-8' }} print:p-0">
                    <div class="mx-auto w-full {{ $fullWidth ?? false ? 'max-w-none space-y-0' : 'max-w-[1600px] space-y-6' }} print:max-w-none print:space-y-4">
                        @if (session('success'))
                            <div class="print:hidden alert-auto-hide flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-200">
                                <i class="fas fa-circle-check mt-0.5 text-emerald-500"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert-auto-hide flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-200">
                                <i class="fas fa-circle-exclamation mt-0.5 text-rose-500"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="print:hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-200">
                                <p class="font-semibold"><i class="fas fa-triangle-exclamation mr-1.5 text-rose-500"></i>Please fix the following</p>
                                <ul class="mt-2 list-inside list-disc space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @isset($header)
                            <div>{{ $header }}</div>
                        @endisset

                        {{ $slot }}
                    </div>
                </main>

                <footer class="{{ ($fullWidth ?? false) ? 'px-2 pb-4 sm:px-2 lg:px-2' : 'px-4 pb-6 sm:px-6 lg:px-8' }} print:hidden">
                    <div class="mx-auto {{ $fullWidth ?? false ? 'max-w-none' : 'max-w-[1600px]' }} border-t border-slate-200 pt-5 text-center text-xs text-slate-400 dark:border-neutral-800 dark:text-neutral-500">
                        &copy; {{ now()->format('Y') }} Unish ? School Portal System
                    </div>
                </footer>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                setTimeout(function () {
                    document.querySelectorAll('.alert-auto-hide').forEach(function (alert) {
                        alert.style.transition = 'opacity .3s ease';
                        alert.style.opacity = '0';
                        setTimeout(function () { alert.remove(); }, 350);
                    });
                }, 6000);

                // Auto-apply search/sort/filter forms (no button click required).
                document.querySelectorAll('form[data-auto-filter]').forEach(function (form) {
                    var timer = null;
                    var submit = function (delay) {
                        clearTimeout(timer);
                        timer = setTimeout(function () {
                            if (form.dataset.submitting === '1') return;
                            form.dataset.submitting = '1';
                            if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
                        }, typeof delay === 'number' ? delay : 350);
                    };

                    form.querySelectorAll('select, input[type="date"], input[type="checkbox"], input[type="radio"]').forEach(function (el) {
                        el.addEventListener('change', function () { submit(0); });
                    });

                    form.querySelectorAll('input[type="search"], input[data-autosearch]').forEach(function (el) {
                        el.addEventListener('input', function () { submit(450); });
                        el.addEventListener('search', function () { submit(0); }); // clear button
                    });
                });
            });
        </script>
        @stack('scripts')
    </body>
</html>
