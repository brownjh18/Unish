<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-lg shadow-lg border-b border-white/20 sticky top-0 z-50">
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
                       class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        {{ __('Dashboard') }}
                    </a>

                    @if(auth()->user()->role === 'superadmin')
                        <a href="{{ route('superadmin.analytics') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('superadmin.analytics') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}">
                            <i class="fas fa-chart-bar mr-2"></i>
                            Analytics
                        </a>
                        <a href="{{ route('superadmin.schools') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('superadmin.schools') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}">
                            <i class="fas fa-building mr-2"></i>
                            Schools
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.users.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}">
                            <i class="fas fa-users mr-2"></i>
                            Users
                        </a>
                        <a href="{{ route('admin.classes.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.classes.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}">
                            <i class="fas fa-building mr-2"></i>
                            Classes
                        </a>
                        <a href="{{ route('admin.courses.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('admin.courses.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}">
                            <i class="fas fa-book mr-2"></i>
                            Courses
                        </a>
                    @elseif(auth()->user()->role === 'teacher')
                        <a href="{{ route('teacher.assignments.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('teacher.assignments.*') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:text-green-600 hover:bg-green-50' }}">
                            <i class="fas fa-tasks mr-2"></i>
                            Assignments
                        </a>
                        <a href="{{ route('teacher.exams.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('teacher.exams.*') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:text-green-600 hover:bg-green-50' }}">
                            <i class="fas fa-file-alt mr-2"></i>
                            Exams
                        </a>
                    @elseif(auth()->user()->role === 'student')
                        <a href="{{ route('student.assignments.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('student.assignments.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-purple-600 hover:bg-purple-50' }}">
                            <i class="fas fa-tasks mr-2"></i>
                            My Work
                        </a>
                        <a href="{{ route('student.fees.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('student.fees.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-purple-600 hover:bg-purple-50' }}">
                            <i class="fas fa-credit-card mr-2"></i>
                            Payments
                        </a>
                        <a href="{{ route('student.library.index') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('student.library.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg' : 'text-gray-700 hover:text-purple-600 hover:bg-purple-50' }}">
                            <i class="fas fa-book-open mr-2"></i>
                            Library
                        </a>
                    @endif
                </div>
            </div>

            <!-- Search Bar -->
            <div class="hidden md:flex items-center space-x-4">
                <div class="relative" x-data="{ searchOpen: false, searchQuery: '', searchResults: [], isSearching: false, searchError: false }">
                    <div class="relative">
                        <input
                            x-model="searchQuery"
                            @focus="searchOpen = true"
                            @blur="setTimeout(() => { searchOpen = false; searchError = false; }, 200)"
                            @input.debounce.300ms="performSearch"
                            type="text"
                            placeholder="Search courses, assignments, users..."
                            class="w-72 pl-10 pr-10 py-2 text-sm bg-white/80 backdrop-blur-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <div x-show="isSearching" class="animate-spin rounded-full h-4 w-4 border-2 border-blue-500 border-t-transparent"></div>
                        </div>
                    </div>

                    <!-- Search Results Dropdown -->
                    <div
                        x-show="searchOpen && (searchResults.length > 0 || isSearching || searchError)"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-96 bg-white rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 py-2 z-50 max-h-96 overflow-y-auto"
                    >
                        <!-- Loading State -->
                        <div x-show="isSearching" class="px-4 py-8 text-center">
                            <div class="animate-spin rounded-full h-8 w-8 border-2 border-blue-500 border-t-transparent mx-auto mb-2"></div>
                            <p class="text-sm text-gray-600">Searching...</p>
                        </div>

                        <!-- Error State -->
                        <div x-show="searchError && !isSearching" class="px-4 py-8 text-center">
                            <i class="fas fa-exclamation-triangle text-red-500 text-2xl mb-2"></i>
                            <p class="text-sm text-gray-600">Search failed. Please try again.</p>
                        </div>

                        <!-- No Results -->
                        <div x-show="!isSearching && !searchError && searchQuery.length >= 2 && Object.keys(searchResults).length === 0" class="px-4 py-8 text-center">
                            <i class="fas fa-search text-gray-400 text-2xl mb-2"></i>
                            <p class="text-sm text-gray-600">No results found for "<span x-text="searchQuery"></span>"</p>
                            <p class="text-xs text-gray-400 mt-1">Try different keywords or check spelling</p>
                        </div>

                        <!-- Results -->
                        <template x-for="(categoryResults, category) in searchResults" :key="category">
                            <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100" x-text="category.replace('_', ' ')"></div>
                            <template x-for="result in categoryResults" :key="result.id">
                                <a :href="result.url" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors duration-200 group">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center" :class="`bg-${result.color}-100`">
                                            <i :class="result.icon" :class="`text-${result.color}-600`"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <div class="text-sm font-medium text-gray-900 group-hover:text-blue-600" x-text="result.title"></div>
                                        <div class="text-sm text-gray-500" x-text="result.subtitle"></div>
                                    </div>
                                    <div class="flex-shrink-0 ml-2">
                                        <i class="fas fa-chevron-right text-gray-300 group-hover:text-blue-400"></i>
                                    </div>
                                </a>
                            </template>
                        </template>

                        <!-- View All Results Link -->
                        <div x-show="Object.keys(searchResults).length > 0" class="px-4 py-3 border-t border-gray-100">
                            <a x-bind:href="'{{ route('search.results') }}?q=' + encodeURIComponent(searchQuery)"
                               class="text-sm text-blue-600 hover:text-blue-800 flex items-center transition-colors duration-200">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                View all search results
                                <span class="ml-auto text-xs text-gray-500" x-text="Object.keys(searchResults).length + ' categories'"></span>
                            </a>
                        </div>
                    </div>

                    <script>
                        function performSearch() {
                            if (this.searchQuery.length < 2) {
                                this.searchResults = [];
                                this.searchError = false;
                                return;
                            }

                            this.isSearching = true;
                            this.searchError = false;

                            fetch(`/search?q=${encodeURIComponent(this.searchQuery)}`, {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error(`HTTP error! status: ${response.status}`);
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    this.searchResults = data.results || {};
                                    this.isSearching = false;
                                    this.searchError = false;
                                })
                                .catch(error => {
                                    console.error('Search error:', error);
                                    this.isSearching = false;
                                    this.searchError = true;
                                    this.searchResults = {};
                                });
                        }
                    </script>
                </div>
            </div>

            <!-- Notifications & User Menu -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">
                <!-- Notifications -->
                <div class="relative" x-data="{ notificationsOpen: false, notifications: [], unreadCount: 0 }" x-init="fetchNotifications()">
                    <button
                        @click="notificationsOpen = !notificationsOpen"
                        class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-white/50 rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <i class="fas fa-bell text-xl"></i>
                        <span
                            x-show="unreadCount > 0"
                            x-text="unreadCount > 99 ? '99+' : unreadCount"
                            class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center min-w-[20px]"
                        ></span>
                    </button>

                    <!-- Notifications Dropdown -->
                    <div
                        x-show="notificationsOpen"
                        @click.away="notificationsOpen = false"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 py-1 z-50 max-h-96 overflow-y-auto"
                    >
                        <div class="px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-900">Notifications</h3>
                                <button
                                    @click="markAllAsRead()"
                                    class="text-xs text-blue-600 hover:text-blue-800"
                                >
                                    Mark all read
                                </button>
                            </div>
                        </div>

                        <div x-show="notifications.length === 0" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-bell-slash text-3xl mb-2"></i>
                            <p>No notifications yet</p>
                        </div>

                        <template x-for="notification in notifications" :key="notification.id">
                            <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 transition-colors duration-200">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center" :class="getNotificationIconClass(notification.type)">
                                            <i :class="getNotificationIcon(notification.type)"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-sm font-medium text-gray-900" x-text="notification.title"></p>
                                        <p class="text-sm text-gray-600 mt-1" x-text="notification.message"></p>
                                        <p class="text-xs text-gray-400 mt-1" x-text="notification.created_at"></p>
                                    </div>
                                    <div class="flex-shrink-0 ml-3">
                                        <div x-show="!notification.read" class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div class="px-4 py-3 border-t border-gray-200">
                            <a href="{{ route('notifications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                                View all notifications
                            </a>
                        </div>
                    </div>

                    <script>
                        function fetchNotifications() {
                            fetch('/notifications/unread-count')
                                .then(response => response.json())
                                .then(data => {
                                    this.unreadCount = data.count;
                                });

                            fetch('/notifications/latest')
                                .then(response => response.json())
                                .then(data => {
                                    this.notifications = data.notifications;
                                });
                        }

                        function markAllAsRead() {
                            fetch('/notifications/mark-all-read', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Content-Type': 'application/json',
                                },
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    this.unreadCount = 0;
                                    this.notifications.forEach(notification => {
                                        notification.read = true;
                                    });
                                }
                            });
                        }

                        function getNotificationIcon(type) {
                            const icons = {
                                'assignment': 'fas fa-tasks',
                                'exam': 'fas fa-file-alt',
                                'grade': 'fas fa-star',
                                'info': 'fas fa-info-circle',
                                'warning': 'fas fa-exclamation-triangle',
                                'success': 'fas fa-check-circle'
                            };
                            return icons[type] || 'fas fa-bell';
                        }

                        function getNotificationIconClass(type) {
                            const classes = {
                                'assignment': 'bg-orange-100 text-orange-600',
                                'exam': 'bg-purple-100 text-purple-600',
                                'grade': 'bg-green-100 text-green-600',
                                'info': 'bg-blue-100 text-blue-600',
                                'warning': 'bg-yellow-100 text-yellow-600',
                                'success': 'bg-green-100 text-green-600'
                            };
                            return classes[type] || 'bg-gray-100 text-gray-600';
                        }

                        function performMobileSearch() {
                            if (this.mobileSearchQuery.length < 2) {
                                this.mobileSearchResults = [];
                                this.mobileSearchError = false;
                                return;
                            }

                            this.mobileIsSearching = true;
                            this.mobileSearchError = false;

                            fetch(`/search?q=${encodeURIComponent(this.mobileSearchQuery)}`, {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error(`HTTP error! status: ${response.status}`);
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    this.mobileSearchResults = data.results || {};
                                    this.mobileIsSearching = false;
                                    this.mobileSearchError = false;
                                })
                                .catch(error => {
                                    console.error('Mobile search error:', error);
                                    this.mobileIsSearching = false;
                                    this.mobileSearchError = true;
                                    this.mobileSearchResults = {};
                                });
                        }
                    </script>
                </div>

                <!-- User Menu -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-3 text-sm rounded-lg focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-200 hover:bg-white/50 p-2">
                        @if(Auth::user()->profile_picture_url)
                            <img src="{{ Auth::user()->profile_picture_url }}"
                                  alt="Profile Picture"
                                  class="w-8 h-8 rounded-full object-cover border-2 border-white">
                        @else
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        <div class="text-left">
                            <div class="text-gray-800 font-medium">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</div>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 py-1 z-50">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200">
                            <i class="fas fa-user mr-3 text-gray-400"></i>
                            Profile
                        </a>
                        <a href="{{ route('notifications.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200">
                            <i class="fas fa-bell mr-3 text-gray-400"></i>
                            Notifications
                        </a>
                        @if(auth()->user()->role === 'student')
                            <a href="{{ route('student.settings.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200">
                                <i class="fas fa-cog mr-3 text-gray-400"></i>
                                Account Settings
                            </a>
                        @elseif(auth()->user()->role === 'teacher')
                            <a href="{{ route('teacher.settings.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200">
                                <i class="fas fa-cog mr-3 text-gray-400"></i>
                                Account Settings
                            </a>
                        @elseif(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200">
                                <i class="fas fa-cog mr-3 text-gray-400"></i>
                                Account Settings
                            </a>
                        @elseif(auth()->user()->role === 'superadmin')
                            <a href="{{ route('superadmin.settings.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200">
                                <i class="fas fa-cog mr-3 text-gray-400"></i>
                                Account Settings
                            </a>
                        @endif
                        <a href="{{ route('payments.history') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200">
                            <i class="fas fa-history mr-3 text-gray-400"></i>
                            Payment History
                        </a>
                        <hr class="my-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200">
                                <i class="fas fa-sign-out-alt mr-3 text-gray-400"></i>
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500 transition-all duration-200">
                    <svg class="h-6 w-6" :class="{'hidden': open, 'block': !open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg class="h-6 w-6" :class="{'block': open, 'hidden': !open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2" class="sm:hidden bg-white/95 backdrop-blur-lg border-t border-white/20">
        <!-- Mobile Search Bar -->
        <div class="px-4 py-3 border-b border-gray-200">
            <div class="relative" x-data="{ mobileSearchQuery: '', mobileSearchResults: [], mobileIsSearching: false, mobileSearchError: false }">
                <input
                    x-model="mobileSearchQuery"
                    @input.debounce.300ms="performMobileSearch"
                    type="text"
                    placeholder="Search courses, assignments..."
                    class="w-full pl-10 pr-10 py-2 text-sm bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <div x-show="mobileIsSearching" class="animate-spin rounded-full h-4 w-4 border-2 border-blue-500 border-t-transparent"></div>
                </div>
            </div>

            <!-- Mobile Search Results -->
            <div x-show="mobileSearchQuery.length >= 2" class="mt-3 max-h-60 overflow-y-auto">
                <div x-show="mobileIsSearching" class="px-3 py-4 text-center">
                    <div class="animate-spin rounded-full h-6 w-6 border-2 border-blue-500 border-t-transparent mx-auto mb-2"></div>
                    <p class="text-sm text-gray-600">Searching...</p>
                </div>

                <div x-show="mobileSearchError && !mobileIsSearching" class="px-3 py-4 text-center">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl mb-2"></i>
                    <p class="text-sm text-gray-600">Search failed</p>
                </div>

                <div x-show="!mobileIsSearching && !mobileSearchError && Object.keys(mobileSearchResults).length === 0" class="px-3 py-4 text-center">
                    <i class="fas fa-search text-gray-400 text-xl mb-2"></i>
                    <p class="text-sm text-gray-600">No results found</p>
                </div>

                <template x-for="(categoryResults, category) in mobileSearchResults" :key="category">
                    <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider" x-text="category.replace('_', ' ')"></div>
                    <template x-for="result in categoryResults" :key="result.id">
                        <a :href="result.url" class="flex items-center px-3 py-2 hover:bg-gray-50 rounded-lg">
                            <div class="flex-shrink-0">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center" :class="`bg-${result.color}-100`">
                                    <i :class="result.icon" :class="`text-${result.color}-600 text-xs`"></i>
                                </div>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="text-sm font-medium text-gray-900" x-text="result.title"></div>
                                <div class="text-xs text-gray-500" x-text="result.subtitle"></div>
                            </div>
                        </a>
                    </template>
                </template>

                <!-- Mobile View All Results Link -->
                <div x-show="Object.keys(mobileSearchResults).length > 0" class="px-3 py-3 border-t border-gray-100 mt-3">
                    <a x-bind:href="'{{ route('search.results') }}?q=' + encodeURIComponent(mobileSearchQuery)"
                       class="text-sm text-blue-600 hover:text-blue-800 flex items-center transition-colors duration-200">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        View all results
                        <span class="ml-auto text-xs text-gray-500" x-text="Object.keys(mobileSearchResults).length + ' categories'"></span>
                    </a>
                </div>
            </div>
        </div>

        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : '' }}">
                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
            </a>

            @if(auth()->user()->role === 'superadmin')
                <a href="{{ route('superadmin.analytics') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 {{ request()->routeIs('superadmin.analytics') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : '' }}">
                    <i class="fas fa-chart-bar mr-2"></i>Analytics
                </a>
                <a href="{{ route('superadmin.schools') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 {{ request()->routeIs('superadmin.schools') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : '' }}">
                    <i class="fas fa-building mr-2"></i>Schools
                </a>
            @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : '' }}">
                    <i class="fas fa-users mr-2"></i>Users
                </a>
                <a href="{{ route('admin.classes.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.classes.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : '' }}">
                    <i class="fas fa-building mr-2"></i>Classes
                </a>
                <a href="{{ route('admin.courses.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.courses.*') ? 'bg-gradient-to-r from-blue-500 to-purple-600 text-white' : '' }}">
                    <i class="fas fa-book mr-2"></i>Courses
                </a>
            @elseif(auth()->user()->role === 'teacher')
                <a href="{{ route('teacher.assignments.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all duration-200 {{ request()->routeIs('teacher.assignments.*') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white' : '' }}">
                    <i class="fas fa-tasks mr-2"></i>Assignments
                </a>
                <a href="{{ route('teacher.exams.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all duration-200 {{ request()->routeIs('teacher.exams.*') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white' : '' }}">
                    <i class="fas fa-file-alt mr-2"></i>Exams
                </a>
            @elseif(auth()->user()->role === 'student')
                <a href="{{ route('student.assignments.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-all duration-200 {{ request()->routeIs('student.assignments.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white' : '' }}">
                    <i class="fas fa-tasks mr-2"></i>My Work
                </a>
                <a href="{{ route('student.fees.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-all duration-200 {{ request()->routeIs('student.fees.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white' : '' }}">
                    <i class="fas fa-credit-card mr-2"></i>Payments
                </a>
                <a href="{{ route('student.library.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-all duration-200 {{ request()->routeIs('student.library.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white' : '' }}">
                    <i class="fas fa-book-open mr-2"></i>Library
                </a>
            @endif
        </div>

        <!-- Mobile User Menu -->
        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="flex items-center px-5">
                @if(Auth::user()->profile_picture_url)
                    <img src="{{ Auth::user()->profile_picture_url }}"
                          alt="Profile Picture"
                          class="w-10 h-10 rounded-full object-cover border-2 border-white mr-3">
                @else
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                        <span class="text-white font-semibold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    </div>
                @endif
                <div>
                    <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-gray-500 capitalize">{{ Auth::user()->role }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-user mr-3 text-gray-400"></i>Profile
                </a>
                <a href="{{ route('notifications.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-bell mr-3 text-gray-400"></i>Notifications
                </a>
                @if(auth()->user()->role === 'student')
                    <a href="{{ route('student.settings.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                        <i class="fas fa-cog mr-3 text-gray-400"></i>Account Settings
                    </a>
                @elseif(auth()->user()->role === 'teacher')
                    <a href="{{ route('teacher.settings.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                        <i class="fas fa-cog mr-3 text-gray-400"></i>Account Settings
                    </a>
                @elseif(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.settings.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                        <i class="fas fa-cog mr-3 text-gray-400"></i>Account Settings
                    </a>
                @elseif(auth()->user()->role === 'superadmin')
                    <a href="{{ route('superadmin.settings.index') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                        <i class="fas fa-cog mr-3 text-gray-400"></i>Account Settings
                    </a>
                @endif
                <a href="{{ route('payments.history') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-history mr-3 text-gray-400"></i>Payment History
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                        <i class="fas fa-sign-out-alt mr-3 text-gray-400"></i>Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
