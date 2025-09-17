<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-gray-700 via-gray-800 to-black text-white">
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    System <span class="text-yellow-300">Settings</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Configure and manage system-wide settings, performance optimization, and maintenance options
                </p>
            </div>
        </div>
    </div>

    <!-- System Overview -->
    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <!-- System Status -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-2xl shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-600 text-sm font-medium">System Status</p>
                            <p class="text-2xl font-bold text-green-900">Online</p>
                        </div>
                        <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-green-600 text-sm font-medium">All systems operational</span>
                    </div>
                </div>

                <!-- Server Load -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-2xl shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium">Server Load</p>
                            <p class="text-2xl font-bold text-blue-900">23%</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-green-600 text-sm font-medium">Optimal performance</span>
                    </div>
                </div>

                <!-- Memory Usage -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-600 text-sm font-medium">Memory Usage</p>
                            <p class="text-2xl font-bold text-purple-900">67%</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-yellow-600 text-sm font-medium">Monitor closely</span>
                    </div>
                </div>

                <!-- Uptime -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-6 rounded-2xl shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-600 text-sm font-medium">Uptime</p>
                            <p class="text-2xl font-bold text-orange-900">99.9%</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="text-green-600 text-sm font-medium">Excellent reliability</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Sections -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Application Settings -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Application Settings</h3>
                    </div>

                    <form method="post" action="{{ route('system-settings.update') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Application Name</label>
                            <input type="text" name="app_name" value="{{ $settings['app_name'] ?? '' }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="Unish">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Timezone</label>
                            <select name="timezone" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                <option value="UTC" {{ ($settings['timezone'] ?? '') === 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="America/New_York" {{ ($settings['timezone'] ?? '') === 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                                <option value="Europe/London" {{ ($settings['timezone'] ?? '') === 'Europe/London' ? 'selected' : '' }}>London</option>
                                <option value="Asia/Tokyo" {{ ($settings['timezone'] ?? '') === 'Asia/Tokyo' ? 'selected' : '' }}>Tokyo</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Language</label>
                            <select name="locale" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                <option value="en" {{ ($settings['locale'] ?? '') === 'en' ? 'selected' : '' }}>English</option>
                                <option value="es" {{ ($settings['locale'] ?? '') === 'es' ? 'selected' : '' }}>Spanish</option>
                                <option value="fr" {{ ($settings['locale'] ?? '') === 'fr' ? 'selected' : '' }}>French</option>
                                <option value="de" {{ ($settings['locale'] ?? '') === 'de' ? 'selected' : '' }}>German</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300">
                            Update Settings
                        </button>
                    </form>
                </div>

                <!-- System Maintenance -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">System Maintenance</h3>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h4 class="font-semibold text-green-900">Cache Management</h4>
                                    <p class="text-green-700 text-sm">Clear application cache to improve performance</p>
                                </div>
                                <form method="POST" action="{{ route('system-settings.clear-cache') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-xl font-semibold hover:bg-green-600 transition duration-300">
                                        Clear Cache
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h4 class="font-semibold text-blue-900">System Backup</h4>
                                    <p class="text-blue-700 text-sm">Create a backup of system data and configurations</p>
                                </div>
                                <form method="POST" action="{{ route('system-settings.backup') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-xl font-semibold hover:bg-blue-600 transition duration-300">
                                        Create Backup
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-6 rounded-2xl">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h4 class="font-semibold text-orange-900">Maintenance Mode</h4>
                                    <p class="text-orange-700 text-sm">Temporarily disable the application for maintenance</p>
                                </div>
                                <button class="bg-orange-500 text-white px-4 py-2 rounded-xl font-semibold hover:bg-orange-600 transition duration-300">
                                    Toggle Mode
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">System Information</h2>
                <p class="text-xl text-gray-600">Current system configuration and resource details</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- PHP Information -->
                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-2xl shadow-lg">
                    <h4 class="text-lg font-semibold text-indigo-900 mb-4">PHP Configuration</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-indigo-700">Version</span>
                            <span class="font-semibold text-indigo-900">{{ PHP_VERSION }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-indigo-700">Memory Limit</span>
                            <span class="font-semibold text-indigo-900">{{ $settings['memory_limit'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-indigo-700">Upload Size</span>
                            <span class="font-semibold text-indigo-900">{{ $settings['file_upload_size'] ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Laravel Information -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl shadow-lg">
                    <h4 class="text-lg font-semibold text-purple-900 mb-4">Laravel Framework</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-purple-700">Version</span>
                            <span class="font-semibold text-purple-900">{{ app()->version() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-purple-700">Environment</span>
                            <span class="font-semibold text-purple-900">{{ app()->environment() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-purple-700">Cache Status</span>
                            <span class="font-semibold text-purple-900">{{ $settings['cache_status'] ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Database Information -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-2xl shadow-lg">
                    <h4 class="text-lg font-semibold text-green-900 mb-4">Database</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-green-700">Connection</span>
                            <span class="font-semibold text-green-900">{{ config('database.default') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-green-700">Status</span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Connected
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-green-700">Tables</span>
                            <span class="font-semibold text-green-900">15+</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg z-50">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif
</x-app-layout>