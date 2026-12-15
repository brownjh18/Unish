<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', stored ? stored === 'dark' : prefersDark);
            } catch (e) {}
        })();
    </script>
    <title>@yield('title', 'Unish')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }

        .auth-visual {
            background-image: url('{{ asset('images/hero-graduation.jpg') }}');
            background-size: cover;
            background-position: center 30%;
        }

        .auth-grid {
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(ellipse at 30% 20%, black 20%, transparent 78%);
            -webkit-mask-image: radial-gradient(ellipse at 30% 20%, black 20%, transparent 78%);
        }

        .text-gradient {
            background: linear-gradient(100deg, #c7d2fe 0%, #d8b4fe 45%, #f5d0fe 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .glass {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .aurora {
            position: absolute;
            border-radius: 9999px;
            filter: blur(70px);
            opacity: 0.55;
            animation: drift 18s ease-in-out infinite alternate;
        }
        @keyframes drift {
            from { transform: translate3d(0, 0, 0) scale(1); }
            to { transform: translate3d(24px, -26px, 0) scale(1.08); }
        }

        .field {
            width: 100%;
            border-radius: 0.9rem;
            border: 1px solid rgb(226 232 240);
            background-color: rgb(248 250 252);
            padding: 0.8rem 1rem;
            color: rgb(15 23 42);
            font-size: 0.925rem;
            transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
        }
        .field::placeholder { color: rgb(148 163 184); }
        .field:focus {
            outline: none;
            border-color: rgb(99 102 241);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgb(99 102 241 / 0.14);
        }
        .field.has-icon { padding-left: 2.85rem; }
        .field-error { border-color: rgb(248 113 113) !important; }
        .field-error:focus { box-shadow: 0 0 0 4px rgb(248 113 113 / 0.14) !important; }

        .dark .field {
            border-color: rgb(51 65 85);
            background-color: rgb(15 23 42);
            color: rgb(241 245 249);
        }
        .dark .field:focus {
            border-color: rgb(129 140 248);
            background-color: rgb(2 6 23);
            box-shadow: 0 0 0 4px rgb(99 102 241 / 0.22);
        }
        .dark .auth-visual { opacity: 0.85; }

        @media (prefers-reduced-motion: reduce) {
            .aurora { animation: none; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">
        <!-- ================= BRAND PANEL ================= -->
        <aside class="relative hidden flex-col justify-between overflow-hidden p-10 lg:flex xl:p-14">
            <div class="auth-visual absolute inset-0"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950/95 via-indigo-950/85 to-violet-950/90"></div>
            <div class="auth-grid absolute inset-0 opacity-70"></div>
            <div class="aurora -left-16 top-24 h-72 w-72 bg-indigo-500/40"></div>
            <div class="aurora -right-10 bottom-10 h-80 w-80 bg-fuchsia-500/30" style="animation-delay:-6s"></div>

            <a href="{{ route('welcome') }}" class="relative flex items-center gap-3 text-white">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 shadow-lg shadow-indigo-900/40">
                    <i class="fas fa-graduation-cap text-lg"></i>
                </span>
                <span class="font-display text-2xl font-extrabold tracking-tight">Unish</span>
            </a>

            <div class="relative max-w-xl py-8">
                @yield('aside')
            </div>

            <div class="relative flex items-center justify-between text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Unish. All rights reserved.</p>
                <p class="inline-flex items-center gap-2">
                    <i class="fas fa-shield-halved text-emerald-400"></i> Secure &amp; tenant isolated
                </p>
            </div>
        </aside>

        <!-- ================= FORM PANEL ================= -->
        <main class="relative flex min-h-screen flex-col bg-slate-50 dark:bg-slate-950">
            <header class="flex items-center justify-between gap-3 px-5 py-5 sm:px-8 lg:px-10">
                <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2.5 lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-500/30">
                        <i class="fas fa-graduation-cap text-sm"></i>
                    </span>
                    <span class="font-display text-xl font-extrabold tracking-tight">Unish</span>
                </a>

                <div class="ml-auto flex items-center gap-2 sm:gap-3">
                    @yield('toplinks')
                    <button type="button" onclick="toggleAuthTheme()" aria-label="Toggle dark mode" title="Toggle dark mode"
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:inline"></i>
                    </button>
                </div>
            </header>

            <div class="flex flex-1 items-start justify-center px-5 pb-10 pt-2 sm:px-8 sm:pt-4 lg:items-center lg:px-10">
                <div class="w-full @yield('panel-width', 'max-w-md')">
                    @yield('content')
                </div>
            </div>

            <footer class="px-5 pb-6 text-center text-xs text-slate-400 dark:text-slate-500 sm:px-8">
                <p>
                    Need help?
                    <a href="mailto:brownjh18@gmail.com" class="font-medium text-slate-500 underline decoration-slate-300 underline-offset-4 transition hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400">brownjh18@gmail.com</a>
                </p>
            </footer>
        </main>
    </div>

    <script>
        function toggleAuthTheme() {
            var dark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        }
    </script>
    @stack('scripts')
</body>
</html>
