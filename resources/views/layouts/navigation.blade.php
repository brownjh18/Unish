<nav x-data="{ open: false }" class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-lg shadow-lg border-b border-white/20 dark:border-slate-700/50 sticky top-0 z-50 transition-colors duration-200">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 transform group-hover:scale-110">
                            <i class="fas fa-graduation-cap text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            Unish
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        {{ __('Dashboard') }}
                    </a>

                    @if(auth()->user()->role === 'superadmin')
                        <a href="{{ route('superadmin.analytics') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('superadmin.analytics') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-chart-bar mr-2"></i>
                            Analytics
                        </a>
                        <a href="{{ route('superadmin.dashboard') }}#schools-management"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->is('superadmin/dashboard*') && parse_url(request()->fullUrl(), PHP_URL_FRAGMENT) === 'schools-management' ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-building mr-2"></i>
                            Schools
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.users.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-users mr-2"></i>
                            Users
                        </a>
                        <a href="{{ route('admin.classes.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.classes.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-building mr-2"></i>
                            Classes
                        </a>
                        <a href="{{ route('admin.courses.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.courses.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-book mr-2"></i>
                            Courses
                        </a>
                    @elseif(auth()->user()->role === 'teacher')
                        <a href="{{ route('teacher.assignments.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('teacher.assignments.*') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-green-600 dark:hover:text-green-400 hover:bg-green-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-tasks mr-2"></i>
                            Assignments
                        </a>
                        <a href="{{ route('teacher.exams.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('teacher.exams.*') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-green-600 dark:hover:text-green-400 hover:bg-green-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-file-alt mr-2"></i>
                            Exams
                        </a>
                    @elseif(auth()->user()->role === 'student')
                        <a href="{{ route('student.assignments.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('student.assignments.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-tasks mr-2"></i>
                            My Work
                        </a>
                        <a href="{{ route('student.library.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('student.library.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 dark:text-slate-200 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-slate-800' }}">
                            <i class="fas fa-book-open mr-2"></i>
                            Library
                        </a>
                    @endif
                </div>
            </div>

            <!-- User Menu -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 sm:gap-2">
                <button type="button" onclick="window.toggleTheme && window.toggleTheme()" class="theme-toggle text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800" aria-label="Toggle dark mode" title="Toggle dark mode">
                    <i class="fas fa-moon dark:hidden"></i>
                    <i class="fas fa-sun hidden dark:inline"></i>
                </button>
                <div class="relative">
                    <button @click="open = !open" class="flex items-center space-x-3 text-sm rounded-lg focus:outline-none focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 transition-all duration-200 hover:bg-white/50 dark:hover:bg-slate-800 p-2">
                        @if(Auth::user()->profile_picture_url)
                            <img src="{{ Auth::user()->profile_picture_url }}"
                                 alt="Profile Picture"
                                 class="w-8 h-8 rounded-full object-cover border-2 border-white dark:border-slate-600">
                        @else
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        <div class="text-left">
                            <div class="text-gray-800 dark:text-slate-100 font-medium">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-slate-400 capitalize">{{ Auth::user()->role }}</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 dark:text-slate-400 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-lg shadow-lg ring-1 ring-black/5 dark:ring-white/10 py-1 z-50 border border-gray-100 dark:border-slate-700" style="display: none;">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-gray-900 dark:hover:text-white transition-colors duration-200">
                            <i class="fas fa-user mr-3 text-gray-400 dark:text-slate-400"></i>
                            Profile
                        </a>
                        <hr class="my-1 border-gray-200 dark:border-slate-700">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-gray-900 dark:hover:text-white transition-colors duration-200">
                                <i class="fas fa-sign-out-alt mr-3 text-gray-400 dark:text-slate-400"></i>
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden gap-2">
                <button type="button" onclick="window.toggleTheme && window.toggleTheme()" class="theme-toggle text-gray-500 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800" aria-label="Toggle dark mode">
                    <i class="fas fa-moon dark:hidden"></i>
                    <i class="fas fa-sun hidden dark:inline"></i>
                </button>
                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-400 dark:text-slate-300 hover:text-gray-500 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500 transition-all duration-200">
                    <svg class="h-6 w-6" :class="{'hidden': open, 'block': !open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg class="h-6 w-6" :class="{'block': open, 'hidden': !open}" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2" class="sm:hidden bg-white/95 dark:bg-slate-900/95 backdrop-blur-lg border-t border-white/20 dark:border-slate-700/50" style="display: none;">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
            </a>

            @if(auth()->user()->role === 'superadmin')
                <a href="{{ route('superadmin.analytics') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('superadmin.analytics') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-chart-bar mr-2"></i>Analytics
                </a>
                <a href="{{ route('superadmin.dashboard') }}#schools-management" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->is('superadmin/dashboard*') && parse_url(request()->fullUrl(), PHP_URL_FRAGMENT) === 'schools-management' ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-building mr-2"></i>Schools
                </a>
            @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-users mr-2"></i>Users
                </a>
                <a href="{{ route('admin.classes.index') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.classes.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-building mr-2"></i>Classes
                </a>
                <a href="{{ route('admin.courses.index') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.courses.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-book mr-2"></i>Courses
                </a>
            @elseif(auth()->user()->role === 'teacher')
                <a href="{{ route('teacher.assignments.index') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('teacher.assignments.*') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-green-600 dark:hover:text-green-400 hover:bg-green-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-tasks mr-2"></i>Assignments
                </a>
                <a href="{{ route('teacher.exams.index') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('teacher.exams.*') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-green-600 dark:hover:text-green-400 hover:bg-green-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-file-alt mr-2"></i>Exams
                </a>
            @elseif(auth()->user()->role === 'student')
                <a href="{{ route('student.assignments.index') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('student.assignments.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-tasks mr-2"></i>My Work
                </a>
                <a href="{{ route('student.library.index') }}" class="block px-3 py-2 text-base font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('student.library.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white' : 'text-gray-700 dark:text-slate-200 hover:text-purple-600 dark:hover:text-purple-400 hover:bg-purple-50 dark:hover:bg-slate-800' }}">
                    <i class="fas fa-book-open mr-2"></i>Library
                </a>
            @endif
        </div>

        <!-- Mobile User Menu -->
        <div class="pt-4 pb-3 border-t border-gray-200 dark:border-slate-700">
            <div class="flex items-center px-5">
                @if(Auth::user()->profile_picture_url)
                    <img src="{{ Auth::user()->profile_picture_url }}"
                         alt="Profile Picture"
                         class="w-10 h-10 rounded-full object-cover border-2 border-white dark:border-slate-600 mr-3">
                @else
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                        <span class="text-white font-semibold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    </div>
                @endif
                <div>
                    <div class="text-base font-medium text-gray-800 dark:text-slate-100">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-gray-500 dark:text-slate-400 capitalize">{{ Auth::user()->role }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-200 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-slate-800 rounded-lg transition-colors duration-200">
                    <i class="fas fa-user mr-3 text-gray-400 dark:text-slate-400"></i>Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2 text-base font-medium text-gray-700 dark:text-slate-200 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-slate-800 rounded-lg transition-colors duration-200">
                        <i class="fas fa-sign-out-alt mr-3 text-gray-400 dark:text-slate-400"></i>Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
