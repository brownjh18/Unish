<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <script>
            (function () {
                try {
                    var stored = localStorage.getItem('theme');
                    var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                    var dark = stored ? stored === 'dark' : prefersDark;
                    document.documentElement.classList.toggle('dark', dark);
                } catch (e) {}
            })();
        </script>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <title>{{ config('app.name', 'Unish') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Inter'] antialiased text-gray-900 dark:text-slate-100">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10 bg-gradient-to-br from-slate-100 via-indigo-50 to-blue-100 dark:from-slate-950 dark:via-indigo-950 dark:to-blue-900 relative overflow-hidden transition-colors duration-200">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(99,102,241,0.15),transparent_45%),radial-gradient(circle_at_bottom_right,rgba(59,130,246,0.12),transparent_35%)] dark:bg-[radial-gradient(circle_at_top,rgba(99,102,241,0.25),transparent_45%),radial-gradient(circle_at_bottom_right,rgba(59,130,246,0.2),transparent_35%)]"></div>
            <div class="absolute top-4 right-4 z-20">
                <button type="button" onclick="(function(){var d=document.documentElement.classList.toggle('dark');try{localStorage.setItem('theme',d?'dark':'light')}catch(e){}})()" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/80 dark:bg-slate-800/80 border border-gray-200 dark:border-slate-700 text-gray-700 dark:text-slate-200 shadow-sm hover:shadow transition" aria-label="Toggle theme">
                    <i class="fas fa-moon dark:hidden"></i>
                    <i class="fas fa-sun hidden dark:inline"></i>
                </button>
            </div>
            <div class="relative mb-8 text-center">
                <a href="/" class="inline-flex items-center gap-3 text-slate-900 dark:text-white">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600/10 dark:bg-white/10 border border-indigo-200 dark:border-white/20 flex items-center justify-center backdrop-blur">
                        <i class="fas fa-graduation-cap text-xl text-indigo-600 dark:text-indigo-200"></i>
                    </div>
                    <div class="text-left">
                        <div class="text-2xl font-bold tracking-tight">Unish</div>
                        <div class="text-sm text-indigo-600 dark:text-indigo-200">School Portal System</div>
                    </div>
                </a>
            </div>
            <div class="relative w-full sm:max-w-md px-6 py-6 bg-white/95 dark:bg-slate-900/95 backdrop-blur shadow-2xl border border-white/20 dark:border-slate-700/50 rounded-2xl">
                {{ $slot }}
            </div>
            <p class="relative mt-8 text-sm text-slate-500 dark:text-indigo-200/80">&copy; {{ date('Y') }} Unish. All rights reserved.</p>
        </div>
    </body>
</html>
