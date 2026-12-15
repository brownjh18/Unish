<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        (function(){try{var s=localStorage.getItem('theme');var d=s?s==='dark':(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches);document.documentElement.classList.toggle('dark',d);}catch(e){}})();
    </script>

    <title>{{ config('app.name', 'Unish') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom Purity UI Styles -->
    <style>
        :root {
            --purity-teal: #319795;
            --purity-teal-light: #4fd1c5;
            --purity-gray-50: #f7fafc;
            --purity-gray-100: #edf2f7;
            --purity-gray-200: #e2e8f0;
            --purity-gray-300: #cbd5e0;
            --purity-gray-400: #a0aec0;
            --purity-gray-500: #718096;
            --purity-gray-600: #4a5568;
            --purity-gray-700: #2d3748;
            --purity-gray-800: #1a202c;
            --purity-gray-900: #171923;
            --purity-white: #ffffff;
            --purity-orange: #ed8936;
            --purity-blue: #3182ce;
            --purity-purple: #805ad5;
        }

        .purity-card {
            background: var(--purity-white);
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid var(--purity-gray-200);
        }

        .purity-card-dark {
            background: var(--purity-gray-800);
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid var(--purity-gray-700);
        }

        .purity-icon-box {
            width: 3rem;
            height: 3rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--purity-teal);
            color: var(--purity-white);
        }

        .purity-stat-label {
            font-size: 0.875rem;
            color: var(--purity-gray-500);
            font-weight: 500;
            padding-bottom: 0.25rem;
        }

        .purity-stat-number {
            font-size: 1.125rem;
            color: var(--purity-gray-900);
            font-weight: 600;
        }

        .purity-stat-number-dark {
            color: var(--purity-white);
        }

        .purity-percentage-positive {
            color: var(--purity-teal);
            font-weight: 600;
            font-size: 0.875rem;
        }

        .purity-percentage-negative {
            color: var(--purity-orange);
            font-weight: 600;
            font-size: 0.875rem;
        }

        .purity-grid {
            display: grid;
            gap: 1.5rem;
        }

        .purity-grid-4 {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }

        .purity-grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        }

        .purity-grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        }

        .purity-section {
            margin-bottom: 2rem;
        }

        .purity-section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--purity-gray-900);
            margin-bottom: 1.5rem;
        }

        .purity-section-title-dark {
            color: var(--purity-white);
        }

        .purity-bg-light {
            background: var(--purity-gray-50);
        }

        .purity-bg-card {
            background: var(--purity-white);
        }

        .purity-text-primary {
            color: var(--purity-gray-900);
        }

        .purity-text-secondary {
            color: var(--purity-gray-600);
        }

        .purity-text-muted {
            color: var(--purity-gray-500);
        }

        .purity-border {
            border-color: var(--purity-gray-200);
        }

        .purity-hover {
            transition: all 0.2s ease-in-out;
        }

        .purity-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .purity-grid-4 {
                grid-template-columns: 1fr;
            }

            .purity-grid-2 {
                grid-template-columns: 1fr;
            }

            .purity-grid-3 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="antialiased bg-gray-50 dark:bg-gray-900">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white dark:bg-gray-800 shadow-lg border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-white text-sm"></i>
                            </div>
                            <span class="ml-2 text-xl font-bold text-gray-900 dark:text-white">Unish</span>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden md:block ml-10">
                            <div class="flex items-baseline space-x-4">
                                <a href="{{ route('dashboard') }}" class="text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-100 dark:bg-indigo-900' : '' }}">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                </a>

                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.users.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                        <i class="fas fa-users mr-2"></i>Users
                                    </a>
                                    <a href="{{ route('admin.classes.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                        <i class="fas fa-building mr-2"></i>Classes
                                    </a>
                                    <a href="{{ route('admin.analytics') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                        <i class="fas fa-chart-bar mr-2"></i>Analytics
                                    </a>
                                @elseif(auth()->user()->role === 'teacher')
                                    <a href="{{ route('teacher.assignments.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                        <i class="fas fa-tasks mr-2"></i>Assignments
                                    </a>
                                    <a href="{{ route('teacher.exams.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                        <i class="fas fa-file-alt mr-2"></i>Exams
                                    </a>
                                @elseif(auth()->user()->role === 'student')
                                     <a href="{{ route('student.assignments.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                         <i class="fas fa-tasks mr-2"></i>My Assignments
                                     </a>
                                     <a href="{{ route('student.grades.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                         <i class="fas fa-chart-line mr-2"></i>My Grades
                                     </a>
                                     <a href="{{ route('student.courses.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                         <i class="fas fa-book mr-2"></i>My Courses
                                     </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="flex items-center">
                        <div class="ml-3 relative">
                            <div class="flex items-center space-x-4">
                                <button type="button" onclick="(function(){var d=document.documentElement.classList.toggle('dark');try{localStorage.setItem('theme',d?'dark':'light')}catch(e){}})()" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400" aria-label="Toggle theme">
                                    <i class="fas fa-moon dark:hidden"></i><i class="fas fa-sun hidden dark:inline"></i>
                                </button>
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ auth()->user()->name }}</span>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>