<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Unish is the universal school portal for primary, secondary and tertiary institutions — admissions, attendance, timetables, exams, fees and communication in one place.">
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', stored ? stored === 'dark' : prefersDark);
            } catch (e) {}
        })();
    </script>

    <title>Unish — The Universal School Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Hero image preload -->
    <link rel="preload" as="image" href="{{ asset('images/hero-graduation.jpg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root { color-scheme: light; }
        .dark { color-scheme: dark; }

        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }

        html { scroll-padding-top: 5.5rem; }

        .hero-image {
            background-image: url('{{ asset('images/hero-graduation.jpg') }}');
            background-size: cover;
            background-position: center 35%;
        }

        .text-gradient {
            background: linear-gradient(100deg, #a5b4fc 0%, #c4b5fd 45%, #f0abfc 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .glass {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        /* Solid light button that stays light in dark mode (global dark overrides target bg-* utilities) */
        .btn-light {
            background-color: #f8fafc;
            color: #0f172a;
        }
        .btn-light:hover { background-color: #ffffff; }
        .dark .btn-light { background-color: #ffffff; color: #0f172a; }
        .dark .btn-light:hover { background-color: #f1f5f9; }

        #siteNav { background: transparent; border: 0; box-shadow: none; }
        .nav-scrolled {
            background: rgba(255, 255, 255, 0.94) !important;
            box-shadow: 0 10px 30px -18px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .dark .nav-scrolled {
            background: rgba(2, 6, 23, 0.92) !important;
        }

        /* Nav colours when the solid bar is active */
        #siteNav.nav-scrolled .nav-brand { color: #0f172a; }
        #siteNav.nav-scrolled .nav-link { color: #334155; }
        #siteNav.nav-scrolled .nav-link:hover { color: #0f172a; background: rgba(15, 23, 42, 0.06); }
        #siteNav.nav-scrolled .nav-control { color: #334155; border-color: #cbd5e1; }
        #siteNav.nav-scrolled .nav-control:hover { background: rgba(15, 23, 42, 0.06); }
        #siteNav.nav-scrolled .nav-ghost { color: #334155; border-color: #cbd5e1; }
        #siteNav.nav-scrolled .nav-ghost:hover { background: rgba(15, 23, 42, 0.06); }
        .dark #siteNav.nav-scrolled .nav-brand { color: #ffffff; }
        .dark #siteNav.nav-scrolled .nav-link { color: #e2e8f0; }
        .dark #siteNav.nav-scrolled .nav-link:hover { color: #ffffff; background: rgba(255, 255, 255, 0.08); }
        .dark #siteNav.nav-scrolled .nav-control { color: #e2e8f0; border-color: #334155; }
        .dark #siteNav.nav-scrolled .nav-control:hover { background: rgba(255, 255, 255, 0.08); }
        .dark #siteNav.nav-scrolled .nav-ghost { color: #e2e8f0; border-color: #334155; }
        .dark #siteNav.nav-scrolled .nav-ghost:hover { background: rgba(255, 255, 255, 0.08); }

        .reveal { opacity: 0; transform: translateY(28px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.is-visible { opacity: 1; transform: none; }

        .faq summary { list-style: none; cursor: pointer; }
        .faq summary::-webkit-details-marker { display: none; }
        .faq[open] .faq-icon { transform: rotate(45deg); }

        .float-slow { animation: floaty 7s ease-in-out infinite; }
        .float-slower { animation: floaty 9s ease-in-out infinite; }
        @keyframes floaty {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-14px); }
        }

        .grid-pattern {
            background-image:
                linear-gradient(rgba(255,255,255,.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 46px 46px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 75%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 75%);
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            .float-slow, .float-slower { animation: none; }
        }
    </style>
</head>
<body class="antialiased bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-200">

    <!-- ================= NAVBAR ================= -->
    <header id="siteNav" class="fixed inset-x-0 top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="#home" class="flex items-center gap-3 group">
                    <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:scale-105 transition-transform">
                        <i class="fas fa-graduation-cap text-white text-lg"></i>
                    </span>
                    <span class="font-display text-2xl font-extrabold tracking-tight text-white nav-brand transition-colors">Unish</span>
                </a>

                <nav class="hidden lg:flex items-center gap-1">
                    <a href="#features" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-white/85 hover:text-white hover:bg-white/10 transition">Features</a>
                    <a href="#platform" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-white/85 hover:text-white hover:bg-white/10 transition">Platform</a>
                    <a href="#how" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-white/85 hover:text-white hover:bg-white/10 transition">How it works</a>
                    <a href="#contact" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-white/85 hover:text-white hover:bg-white/10 transition">Contact</a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    <button type="button" onclick="toggleTheme()" class="nav-control w-10 h-10 rounded-xl flex items-center justify-center text-white/90 hover:bg-white/10 border border-white/15 transition" aria-label="Toggle dark mode" title="Toggle dark mode">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:inline"></i>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/25 hover:from-indigo-400 hover:to-violet-500 transition">
                            <i class="fas fa-gauge-high"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-ghost hidden sm:inline-flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white border border-white/25 hover:bg-white/10 transition">Sign in</a>
                        <a href="{{ route('register') }}" aria-label="Get started" class="inline-flex items-center gap-2 px-3 sm:px-5 py-2.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/25 hover:from-indigo-400 hover:to-violet-500 transition">
                            <span class="sm:hidden">Join</span>
                            <span class="hidden sm:inline">Get started</span>
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    @endauth

                    <button type="button" id="menuBtn" class="nav-control lg:hidden w-10 h-10 rounded-xl flex items-center justify-center text-white hover:bg-white/10 border border-white/15 transition" aria-label="Open menu" aria-expanded="false">
                        <i class="fas fa-bars" id="menuIcon"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobileMenu" class="lg:hidden hidden border-t border-white/10 bg-slate-950/95 backdrop-blur-xl">
            <div class="px-4 py-4 space-y-1">
                <a href="#features" class="mobile-link block px-4 py-3 rounded-xl text-base font-medium text-slate-100 hover:bg-white/10">Features</a>
                <a href="#platform" class="mobile-link block px-4 py-3 rounded-xl text-base font-medium text-slate-100 hover:bg-white/10">Platform</a>
                <a href="#how" class="mobile-link block px-4 py-3 rounded-xl text-base font-medium text-slate-100 hover:bg-white/10">How it works</a>
                <a href="#contact" class="mobile-link block px-4 py-3 rounded-xl text-base font-medium text-slate-100 hover:bg-white/10">Contact</a>
                <div class="pt-3 mt-3 border-t border-white/10 flex flex-col gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-3 rounded-xl text-center font-semibold btn-light">Go to dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl text-center font-semibold text-white border border-white/25">Sign in</a>
                        <a href="{{ route('register') }}" class="px-4 py-3 rounded-xl text-center font-semibold btn-light">Get started</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- ================= HERO ================= -->
    <section id="home" class="relative min-h-[100svh] flex items-center overflow-hidden">
        <!-- Background image -->
        <div class="hero-image absolute inset-0"></div>
        <!-- Overlays -->
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/75 via-slate-950/55 to-slate-950/90"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-950/55 via-slate-950/20 to-transparent"></div>
        <div class="absolute inset-0 grid-pattern opacity-60"></div>

        <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-20">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                <!-- Copy -->
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass text-xs sm:text-sm font-medium text-indigo-100 reveal">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                        </span>
                        Built for primary, secondary &amp; tertiary institutions
                    </div>

                    <h1 class="font-display mt-6 text-4xl sm:text-5xl lg:text-6xl xl:text-[4.25rem] font-extrabold leading-[1.05] tracking-tight text-white reveal">
                        Run your entire school from <span class="text-gradient">one beautiful portal.</span>
                    </h1>

                    <p class="mt-6 max-w-2xl text-base sm:text-lg text-slate-200/90 leading-relaxed reveal">
                        Unish brings admissions, attendance, timetables, exams, fees and communication together — so your students, teachers and administrators can focus on what actually matters: learning.
                    </p>

                    <div class="mt-9 flex flex-col sm:flex-row gap-3 sm:gap-4 reveal">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl font-semibold bg-gradient-to-r from-indigo-500 to-violet-600 text-white shadow-xl shadow-indigo-900/40 hover:from-indigo-400 hover:to-violet-500 transition">
                                Open my dashboard <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl font-semibold bg-gradient-to-r from-indigo-500 to-violet-600 text-white shadow-xl shadow-indigo-900/40 hover:from-indigo-400 hover:to-violet-500 transition">
                                Get started free <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                            <a href="#features" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl font-semibold glass text-white hover:bg-white/15 transition">
                                <i class="fas fa-play text-xs"></i> Explore features
                            </a>
                        @endauth
                    </div>

                    <p class="mt-5 text-sm text-slate-300/80 reveal">
                        <i class="fas fa-circle-check text-emerald-400 mr-1"></i> No credit card required
                        <span class="mx-2 text-slate-500">•</span>
                        <i class="fas fa-circle-check text-emerald-400 mr-1"></i> Setup in minutes
                        <span class="mx-2 text-slate-500">•</span>
                        <i class="fas fa-circle-check text-emerald-400 mr-1"></i> Cancel anytime
                    </p>

                    <dl class="mt-10 grid grid-cols-3 gap-4 max-w-lg reveal">
                        <div class="border-l border-white/20 pl-4">
                            <dt class="font-display text-2xl sm:text-3xl font-extrabold text-white">3-in-1</dt>
                            <dd class="text-xs sm:text-sm text-slate-300">Role portals</dd>
                        </div>
                        <div class="border-l border-white/20 pl-4">
                            <dt class="font-display text-2xl sm:text-3xl font-extrabold text-white">100%</dt>
                            <dd class="text-xs sm:text-sm text-slate-300">Tenant isolated</dd>
                        </div>
                        <div class="border-l border-white/20 pl-4">
                            <dt class="font-display text-2xl sm:text-3xl font-extrabold text-white">24/7</dt>
                            <dd class="text-xs sm:text-sm text-slate-300">Support</dd>
                        </div>
                    </dl>
                </div>

                <!-- Floating dashboard preview -->
                <div class="lg:col-span-5 hidden lg:block reveal">
                    <div class="relative">
                        <div class="absolute -top-6 -left-8 z-20 float-slower glass rounded-2xl px-4 py-3 text-white shadow-2xl">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center"><i class="fas fa-arrow-trend-up"></i></span>
                                <div>
                                    <div class="text-xs text-slate-300">Fees collected</div>
                                    <div class="text-sm font-semibold">+ $12,480 today</div>
                                </div>
                            </div>
                        </div>

                        <div class="relative z-10 glass rounded-3xl p-6 shadow-2xl">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm text-slate-300">Campus snapshot</div>
                                    <div class="font-display text-xl font-bold text-white">Riverside Academy</div>
                                </div>
                                <span class="inline-flex items-center gap-2 text-xs text-emerald-300 bg-emerald-500/15 px-3 py-1.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Live
                                </span>
                            </div>

                            <div class="mt-6 space-y-5">
                                <div>
                                    <div class="flex justify-between text-sm mb-2"><span class="text-slate-300">Attendance today</span><span class="font-semibold text-white">94%</span></div>
                                    <div class="h-2 rounded-full bg-white/10 overflow-hidden"><div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-400" style="width:94%"></div></div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm mb-2"><span class="text-slate-300">Term fees collected</span><span class="font-semibold text-white">78%</span></div>
                                    <div class="h-2 rounded-full bg-white/10 overflow-hidden"><div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-violet-400" style="width:78%"></div></div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm mb-2"><span class="text-slate-300">Assignments graded</span><span class="font-semibold text-white">61%</span></div>
                                    <div class="h-2 rounded-full bg-white/10 overflow-hidden"><div class="h-full rounded-full bg-gradient-to-r from-fuchsia-400 to-pink-400" style="width:61%"></div></div>
                                </div>
                            </div>

                            <div class="mt-6 pt-5 border-t border-white/10 space-y-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-300 flex items-center justify-center text-xs"><i class="fas fa-file-circle-check"></i></span>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm text-white truncate">Amina submitted Biology assignment</div>
                                        <div class="text-xs text-slate-400">2 minutes ago</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-xs"><i class="fas fa-receipt"></i></span>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm text-white truncate">Invoice #1042 paid</div>
                                        <div class="text-xs text-slate-400">14 minutes ago</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-300 flex items-center justify-center text-xs"><i class="fas fa-calendar-check"></i></span>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm text-white truncate">Grade 10A attendance marked</div>
                                        <div class="text-xs text-slate-400">32 minutes ago</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -bottom-6 -right-6 z-20 float-slow glass rounded-2xl px-4 py-3 text-white shadow-2xl">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-fuchsia-500/20 text-fuchsia-300 flex items-center justify-center"><i class="fas fa-award"></i></span>
                                <div>
                                    <div class="text-xs text-slate-300">New result</div>
                                    <div class="text-sm font-semibold">A+ recorded</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a href="#features" class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/60 hover:text-white transition" aria-label="Scroll to features">
            <i class="fas fa-chevron-down animate-bounce"></i>
        </a>
    </section>

    <!-- ================= TRUST ================= -->
    <section class="relative border-y border-slate-200/70 bg-white py-10 dark:border-slate-800/70 dark:bg-slate-900/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400">Trusted by forward-thinking institutions</p>
            <div class="mt-6 grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ([
                    ['icon' => 'fa-book-open', 'name' => 'Greenhill Primary'],
                    ['icon' => 'fa-globe', 'name' => 'Hillside International'],
                    ['icon' => 'fa-layer-group', 'name' => 'Crestview College'],
                    ['icon' => 'fa-graduation-cap', 'name' => 'Starlight Secondary'],
                    ['icon' => 'fa-building-columns', 'name' => 'Nile Institute'],
                ] as $school)
                    <div class="flex items-center justify-center gap-2 text-slate-400 transition hover:text-slate-700 dark:hover:text-slate-200">
                        <i class="fas {{ $school['icon'] }} text-sm"></i>
                        <span class="font-display text-sm font-bold tracking-tight">{{ $school['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= FEATURES ================= -->
    <section id="features" class="relative py-24 sm:py-28 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase bg-indigo-100 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                    <i class="fas fa-layer-group"></i> Everything in one place
                </span>
                <h2 class="font-display mt-5 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    One portal. Every part of your school.
                </h2>
                <p class="mt-4 text-base sm:text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                    Stop stitching together spreadsheets, chat groups and paper registers. Unish gives every role a purpose-built workspace.
                </p>
            </div>

            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @php
                    $features = [
                        ['icon' => 'fa-user-graduate', 'tone' => 'indigo', 'title' => 'Student portal', 'text' => 'Courses, assignments, grades, library resources and attendance — all in one calm, clear dashboard.'],
                        ['icon' => 'fa-chalkboard-user', 'tone' => 'emerald', 'title' => 'Teacher workspace', 'text' => 'Create assignments and exams, mark attendance, grade submissions and share resources in a few clicks.'],
                        ['icon' => 'fa-shield-halved', 'tone' => 'violet', 'title' => 'Admin control', 'text' => 'Manage users, classes, courses, permissions and institution-wide settings with confidence.'],
                        ['icon' => 'fa-calendar-check', 'tone' => 'amber', 'title' => 'Attendance & timetables', 'text' => 'Daily registers, weekly class timetables and exportable reports that keep everyone accountable.'],
                        ['icon' => 'fa-file-pen', 'tone' => 'sky', 'title' => 'Exams & grading', 'text' => 'Author exams, publish results, apply grading scales and track performance over time.'],
                        ['icon' => 'fa-credit-card', 'tone' => 'rose', 'title' => 'Fees & payments', 'text' => 'Invoices, secure Stripe payments, receipts and finance reporting without the paperwork.'],
                    ];
                @endphp

                @foreach ($features as $feature)
                    <div class="reveal group relative rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-7 shadow-sm hover:shadow-2xl hover:shadow-slate-900/10 dark:hover:shadow-black/40 hover:-translate-y-1.5 transition-all duration-300">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl
                            @if($feature['tone'] === 'indigo') bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300
                            @elseif($feature['tone'] === 'emerald') bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300
                            @elseif($feature['tone'] === 'violet') bg-violet-100 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300
                            @elseif($feature['tone'] === 'amber') bg-amber-100 text-amber-600 dark:bg-amber-500/15 dark:text-amber-300
                            @elseif($feature['tone'] === 'sky') bg-sky-100 text-sky-600 dark:bg-sky-500/15 dark:text-sky-300
                            @else bg-rose-100 text-rose-600 dark:bg-rose-500/15 dark:text-rose-300
                            @endif">
                            <i class="fas {{ $feature['icon'] }}"></i>
                        </div>
                        <h3 class="font-display mt-5 text-lg font-bold text-slate-900 dark:text-white">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $feature['text'] }}</p>
                        <div class="mt-5 flex items-center gap-2 text-sm font-semibold text-indigo-600 dark:text-indigo-400 opacity-0 group-hover:opacity-100 -translate-x-1 group-hover:translate-x-0 transition-all">
                            Learn more <i class="fas fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= PLATFORM ================= -->
    <section id="platform" class="relative py-24 sm:py-28 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-indigo-200/40 dark:bg-indigo-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-fuchsia-200/40 dark:bg-fuchsia-500/10 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-14 lg:gap-20 items-center">
                <div class="relative reveal">
                    <div class="relative rounded-[2rem] overflow-hidden shadow-2xl shadow-slate-900/20 ring-1 ring-slate-900/10 dark:ring-white/10">
                        <img src="{{ asset('images/students-collaborating.jpg') }}" alt="Students collaborating in a library" class="w-full h-[420px] sm:h-[500px] object-cover" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 flex items-center justify-between gap-3">
                            <div class="glass rounded-2xl px-4 py-3 text-white">
                                <div class="text-xs text-slate-200">This week</div>
                                <div class="font-display text-lg font-bold">94% attendance</div>
                            </div>
                            <div class="glass rounded-2xl px-4 py-3 text-white hidden sm:block">
                                <div class="text-xs text-slate-200">Active classes</div>
                                <div class="font-display text-lg font-bold">28</div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -top-5 right-2 sm:-right-6 rounded-2xl px-4 py-3 bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-2xl shadow-slate-900/15 border border-slate-200 dark:border-slate-700 float-slow z-20">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-300 flex items-center justify-center"><i class="fas fa-lock"></i></span>
                            <div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400">Security</div>
                                <div class="text-sm font-semibold">Tenant isolated</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reveal">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase bg-violet-100 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300">
                        <i class="fas fa-wand-magic-sparkles"></i> Built for real schools
                    </span>
                    <h2 class="font-display mt-5 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Designed around the way your school actually works.
                    </h2>
                    <p class="mt-4 text-base sm:text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                        Every school gets its own isolated workspace, its own people and its own data — with the same polished experience from day one.
                    </p>

                    <ul class="mt-8 space-y-4">
                        @foreach ([
                            'Role-based dashboards for admins, teachers and students',
                            'Tenant isolation so every school\'s data stays separate',
                            'Attendance, timetables, exams and grading built in',
                            'Fees, invoices and secure online payments',
                            'Library resources with protected downloads',
                            'Email notifications with per-user preferences',
                        ] as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 w-6 h-6 shrink-0 rounded-full bg-emerald-100 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xs">
                                    <i class="fas fa-check"></i>
                                </span>
                                <span class="text-sm sm:text-base text-slate-700 dark:text-slate-300">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('register') }}" class="mt-9 inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl font-semibold bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:bg-slate-800 dark:hover:bg-slate-100 transition shadow-lg">
                        Create your school <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= TESTIMONIALS ================= -->
    <section class="relative overflow-hidden bg-slate-950 py-24 sm:py-28">
        <div class="absolute -top-24 left-1/4 h-72 w-72 rounded-full bg-indigo-600/20 blur-3xl"></div>
        <div class="absolute -bottom-24 right-1/4 h-72 w-72 rounded-full bg-fuchsia-600/20 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase bg-white/10 text-indigo-200 border border-white/10">
                    <i class="fas fa-quote-left"></i> Loved by school teams
                </span>
                <h2 class="font-display mt-5 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white">
                    Less admin. More teaching.
                </h2>
                <p class="mt-4 text-base sm:text-lg text-slate-400">
                    Administrators, teachers and students get the same calm experience — without the spreadsheet chaos.
                </p>
            </div>

            <div class="mt-14 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['quote' => 'Attendance used to take ten minutes every lesson. Now it is one tap, and the reports are ready before the bell.', 'name' => 'Sarah K.', 'role' => 'Head teacher', 'initials' => 'SK', 'tone' => 'from-indigo-400 to-violet-500'],
                    ['quote' => 'Parents finally see fees, results and notices in one place. The phone calls to the office dropped almost instantly.', 'name' => 'Daniel M.', 'role' => 'School bursar', 'initials' => 'DM', 'tone' => 'from-emerald-400 to-teal-500'],
                    ['quote' => 'I can find my assignments, grades and timetable without asking anyone. It just makes sense.', 'name' => 'Amina T.', 'role' => 'Senior 4 student', 'initials' => 'AT', 'tone' => 'from-fuchsia-400 to-pink-500'],
                ] as $testimonial)
                    <figure class="reveal relative rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur">
                        <div class="flex items-center gap-1 text-amber-300">
                            <i class="fas fa-star text-xs"></i><i class="fas fa-star text-xs"></i><i class="fas fa-star text-xs"></i><i class="fas fa-star text-xs"></i><i class="fas fa-star text-xs"></i>
                        </div>
                        <blockquote class="mt-4 text-sm leading-relaxed text-slate-200">"{{ $testimonial['quote'] }}"</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-white/10 pt-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br {{ $testimonial['tone'] }} text-xs font-bold text-white">{{ $testimonial['initials'] }}</span>
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $testimonial['name'] }}</div>
                                <div class="text-xs text-slate-400">{{ $testimonial['role'] }}</div>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= HOW IT WORKS ================= -->
    <section id="how" class="relative py-24 sm:py-28 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                    <i class="fas fa-rocket"></i> Up and running fast
                </span>
                <h2 class="font-display mt-5 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    From sign-up to a running campus in three steps.
                </h2>
                <p class="mt-4 text-base sm:text-lg text-slate-600 dark:text-slate-400">
                    No servers to configure, no complicated onboarding. Just your school, your people and your day-to-day work.
                </p>
            </div>

            <div class="relative mt-16 grid md:grid-cols-3 gap-6 sm:gap-8">
                <div class="hidden md:block absolute top-10 left-[16.66%] right-[16.66%] h-px bg-gradient-to-r from-indigo-200 via-violet-300 to-fuchsia-200 dark:from-indigo-500/30 dark:via-violet-500/30 dark:to-fuchsia-500/30"></div>

                @foreach ([
                    ['n' => '01', 'icon' => 'fa-school', 'title' => 'Create your school', 'text' => 'Register your institution and get a dedicated, isolated workspace with your own branding.'],
                    ['n' => '02', 'icon' => 'fa-user-plus', 'title' => 'Invite your team', 'text' => 'Add admins, teachers and students with the right role-based access from the start.'],
                    ['n' => '03', 'icon' => 'fa-chart-line', 'title' => 'Run your campus', 'text' => 'Manage academics, attendance, exams, fees and communication — all from one place.'],
                ] as $step)
                    <div class="reveal relative rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-7 text-center shadow-sm">
                        <div class="mx-auto w-20 h-20 rounded-2xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 text-white flex items-center justify-center text-2xl shadow-lg shadow-indigo-500/25">
                            <i class="fas {{ $step['icon'] }}"></i>
                        </div>
                        <div class="mt-5 font-display text-xs font-bold tracking-[0.2em] text-indigo-600 dark:text-indigo-400">STEP {{ $step['n'] }}</div>
                        <h3 class="font-display mt-2 text-lg font-bold text-slate-900 dark:text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $step['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= FAQ ================= -->
    <section class="relative bg-white py-24 sm:py-28 dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
                <div class="reveal">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase bg-sky-100 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300">
                        <i class="fas fa-circle-question"></i> Good to know
                    </span>
                    <h2 class="font-display mt-5 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Questions, answered.
                    </h2>
                    <p class="mt-4 text-base sm:text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                        Everything you need to know before bringing your institution onto Unish.
                    </p>
                    <a href="mailto:brownjh18@gmail.com" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                        Still curious? Talk to our team <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach ([
                        ['q' => 'Which school types does Unish support?', 'a' => 'Primary, secondary and tertiary institutions. Primary works as Local/National (P1–P7) or International (Grade 1–6); secondary as O-Level (S1–S4), A-Level (S5–S6) or both; tertiary classes follow each program you register.'],
                        ['q' => 'What happens after we register?', 'a' => 'Your school is created in a pending state. A superadmin reviews and verifies it, then essential functions activate automatically. You can still sign in and complete your profile while waiting.'],
                        ['q' => 'Can a class be split into streams?', 'a' => 'Yes. School admins can break any class into custom streams such as S4-A and S4-B, rename them at any time, and move students between them.'],
                        ['q' => 'Is our school\'s data separated from other schools?', 'a' => 'Every institution runs in its own isolated tenant workspace. Users only ever see data belonging to their own school, and role-based permissions apply on top of that.'],
                        ['q' => 'How long does setup take?', 'a' => 'Most schools are running the same day. Register the institution, choose your structure, and your classes are created automatically — then invite your teachers and students.'],
                    ] as $faq)
                        <details class="faq reveal group rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-slate-300 dark:border-slate-800 dark:bg-slate-950/40 dark:hover:border-slate-700">
                            <summary class="flex items-center justify-between gap-4 text-sm font-semibold text-slate-900 dark:text-white sm:text-base">
                                <span>{{ $faq['q'] }}</span>
                                <span class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-slate-500 shadow-sm transition-transform duration-200 dark:bg-slate-800 dark:text-slate-300">
                                    <i class="fas fa-plus text-xs"></i>
                                </span>
                            </summary>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- ================= CTA ================= -->
    <section id="contact" class="relative py-24 sm:py-28 bg-slate-50 dark:bg-slate-950 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-[2.5rem] overflow-hidden reveal">
                <div class="hero-image absolute inset-0"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-950/95 via-slate-950/90 to-violet-950/90"></div>
                <div class="absolute inset-0 grid-pattern opacity-40"></div>

                <div class="relative px-6 sm:px-12 lg:px-16 py-14 sm:py-20 text-center">
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white">
                        Ready to give your school a smarter home?
                    </h2>
                    <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-slate-200/90">
                        Join institutions using Unish to save time, reduce paperwork and keep students, teachers and parents connected.
                    </p>

                    <div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl font-semibold btn-light transition shadow-xl">
                                Open my dashboard <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl font-semibold btn-light transition shadow-xl">
                                Get started free <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl font-semibold glass text-white hover:bg-white/15 transition">
                                Sign in
                            </a>
                        @endauth
                    </div>

                    <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-8 text-sm text-slate-300">
                        <a href="mailto:brownjh18@gmail.com" class="inline-flex items-center gap-2 hover:text-white transition">
                            <i class="fas fa-envelope"></i> brownjh18@gmail.com
                        </a>
                        <a href="tel:+256760255970" class="inline-flex items-center gap-2 hover:text-white transition">
                            <i class="fas fa-phone"></i> +256 760 255970
                        </a>
                        <span class="inline-flex items-center gap-2">
                            <i class="fas fa-clock"></i> Support available 24/7
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-slate-950 text-slate-400 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="lg:col-span-2">
                    <a href="#home" class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 flex items-center justify-center shadow-lg">
                            <i class="fas fa-graduation-cap text-white"></i>
                        </span>
                        <span class="font-display text-xl font-extrabold text-white">Unish</span>
                    </a>
                    <p class="mt-4 max-w-md text-sm leading-relaxed">
                        The universal school portal for primary, secondary and tertiary institutions. Manage academics, people and payments from one beautiful place.
                    </p>
                    <div class="mt-6 flex items-center gap-3">
                        <a href="mailto:brownjh18@gmail.com" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center transition" aria-label="Email support"><i class="fas fa-envelope"></i></a>
                        <a href="tel:+256760255970" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center transition" aria-label="Call support"><i class="fas fa-phone"></i></a>
                        <a href="#contact" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center transition" aria-label="Contact"><i class="fas fa-location-dot"></i></a>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">Product</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="#features" class="hover:text-white transition">Features</a></li>
                        <li><a href="#platform" class="hover:text-white transition">Platform</a></li>
                        <li><a href="#how" class="hover:text-white transition">How it works</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Get started</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">Get in touch</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="mailto:brownjh18@gmail.com" class="hover:text-white transition">brownjh18@gmail.com</a></li>
                        <li><a href="tel:+256760255970" class="hover:text-white transition">+256 760 255970</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Sign in</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                <p>&copy; {{ date('Y') }} Unish Portal. All rights reserved.</p>
                <p class="inline-flex items-center gap-1.5">Made with <i class="fas fa-heart text-rose-400"></i> for education</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleTheme() {
            var dark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        }

        // Navbar state on scroll
        (function () {
            var nav = document.getElementById('siteNav');

            function update() {
                nav.classList.toggle('nav-scrolled', window.scrollY > 24);
            }

            update();
            window.addEventListener('scroll', update, { passive: true });
        })();

        // Mobile menu
        (function () {
            var btn = document.getElementById('menuBtn');
            var menu = document.getElementById('mobileMenu');
            var icon = document.getElementById('menuIcon');

            btn.addEventListener('click', function () {
                var open = menu.classList.toggle('hidden');
                icon.className = open ? 'fas fa-bars' : 'fas fa-xmark';
                btn.setAttribute('aria-expanded', open ? 'false' : 'true');
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    menu.classList.add('hidden');
                    icon.className = 'fas fa-bars';
                    btn.setAttribute('aria-expanded', 'false');
                });
            });
        })();

        // Reveal on scroll
        (function () {
            var items = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                items.forEach(function (el) { el.classList.add('is-visible'); });
                return;
            }
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            items.forEach(function (el) { observer.observe(el); });
        })();

        // Close mobile menu on resize to desktop
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                var menu = document.getElementById('mobileMenu');
                if (menu && !menu.classList.contains('hidden')) {
                    menu.classList.add('hidden');
                    document.getElementById('menuIcon').className = 'fas fa-bars';
                }
            }
        });
    </script>
</body>
</html>
