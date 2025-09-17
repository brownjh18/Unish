<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 text-white">
        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    School <span class="text-yellow-300">Details</span>
                </h1>
                <p class="text-xl text-indigo-100 max-w-3xl mx-auto">
                    Comprehensive overview of {{ $tenant->data['school_name'] ?? 'this school' }} and its management
                </p>
            </div>
        </div>
    </div>

    <!-- School Overview -->
    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 p-8 rounded-3xl shadow-lg mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 overflow-hidden">
                            @if($tenant->logo)
                                <img src="{{ asset('storage/' . $tenant->logo) }}" alt="School Logo" class="w-full h-full object-cover">
                            @else
                                <span class="text-2xl font-bold text-white">
                                    {{ strtoupper(substr($tenant->data['school_name'] ?? 'School', 0, 2)) }}
                                </span>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900">{{ $tenant->data['school_name'] ?? 'Unnamed School' }}</h2>
                            <p class="text-gray-600">ID: {{ $tenant->id }} • Domain: {{ $tenant->domain }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full
                            {{ ($tenant->data['suspended'] ?? false) ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ ($tenant->data['suspended'] ?? false) ? 'Suspended' : 'Active' }}
                        </span>
                        <div class="flex space-x-2">
                            <a href="{{ route('superadmin.tenants.edit', $tenant->id) }}"
                               class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300">
                                Edit School
                            </a>
                            <a href="{{ route('superadmin.dashboard') }}"
                               class="bg-gray-500 text-white px-4 py-2 rounded-xl font-semibold hover:bg-gray-600 transition duration-300">
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Total Users</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $stats['users_count'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Classes</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $stats['classes_count'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Courses</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $stats['courses_count'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- School Information -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Basic Information -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Basic Information</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">School Name</span>
                            <span class="text-gray-900">{{ $tenant->data['school_name'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">School Level</span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                                {{ $tenant->school_level === 'primary' ? 'bg-blue-100 text-blue-800' :
                                   ($tenant->school_level === 'secondary' ? 'bg-green-100 text-green-800' :
                                   'bg-purple-100 text-purple-800') }}">
                                {{ ucfirst($tenant->school_level ?? 'secondary') }} School
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">Domain</span>
                            <span class="text-gray-900">{{ $tenant->domain }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">Status</span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                                {{ ($tenant->data['suspended'] ?? false) ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ ($tenant->data['suspended'] ?? false) ? 'Suspended' : 'Active' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">Created</span>
                            <span class="text-gray-900">{{ $tenant->created_at ? $tenant->created_at->format('M j, Y') : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3">
                            <span class="font-medium text-gray-600">Last Updated</span>
                            <span class="text-gray-900">{{ $tenant->updated_at ? $tenant->updated_at->format('M j, Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                    <div class="space-y-4">
                        @if(isset($tenant->data['school_name']))
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">School Name</span>
                            <span class="text-gray-900">{{ $tenant->data['school_name'] }}</span>
                        </div>
                        @endif

                        @if(isset($tenant->data['address']))
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">Address</span>
                            <span class="text-gray-900">{{ $tenant->data['address'] }}</span>
                        </div>
                        @endif

                        @if(isset($tenant->data['phone']))
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">Phone</span>
                            <span class="text-gray-900">{{ $tenant->data['phone'] }}</span>
                        </div>
                        @endif

                        @if(isset($tenant->data['email']))
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="font-medium text-gray-600">Email</span>
                            <span class="text-gray-900">{{ $tenant->data['email'] }}</span>
                        </div>
                        @endif

                        @if(isset($tenant->data['website']))
                        <div class="flex justify-between items-center py-3">
                            <span class="font-medium text-gray-600">Website</span>
                            <span class="text-gray-900">{{ $tenant->data['website'] }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Management -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Users Management</h2>
                    <p class="text-gray-600 mt-2">Manage all users associated with this school</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-4 py-2 rounded-xl">
                        <span class="text-sm text-gray-600">Total Users:</span>
                        <span class="font-bold text-indigo-600 ml-2">{{ $stats['users_count'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($tenantUsers ?? [] as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white font-semibold text-sm">
                                                {{ strtoupper(substr($user->name ?? 'User', 0, 2)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name ?? 'Unnamed User' }}</div>
                                            <div class="text-sm text-gray-500">ID: {{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' :
                                           ($user->role === 'teacher' ? 'bg-green-100 text-green-800' :
                                           ($user->role === 'student' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')) }}">
                                        {{ ucfirst($user->role ?? 'user') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $user->created_at ? $user->created_at->format('M j, Y') : 'N/A' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                        <h3 class="text-lg font-medium text-gray-900 mb-2">No users found</h3>
                                        <p class="text-gray-500">This school doesn't have any registered users yet.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('superadmin.tenants.edit', $tenant->id) }}"
                   class="bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-4 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300 text-center">
                    Edit School Information
                </a>
                <form method="POST" action="{{ ($tenant->data['suspended'] ?? false) ? route('superadmin.tenants.activate', $tenant->id) : route('superadmin.tenants.suspend', $tenant->id) }}"
                      onsubmit="return confirm('Are you sure you want to {{ ($tenant->data['suspended'] ?? false) ? 'activate' : 'suspend' }} this school?')"
                      class="inline">
                    @csrf
                    @method('POST')
                    <button type="submit" class="bg-gradient-to-r from-{{ ($tenant->data['suspended'] ?? false) ? 'green' : 'yellow' }}-500 to-{{ ($tenant->data['suspended'] ?? false) ? 'green' : 'yellow' }}-600 text-white px-8 py-4 rounded-xl font-semibold hover:from-{{ ($tenant->data['suspended'] ?? false) ? 'green' : 'yellow' }}-600 hover:to-{{ ($tenant->data['suspended'] ?? false) ? 'green' : 'yellow' }}-700 transition duration-300">
                        {{ ($tenant->data['suspended'] ?? false) ? 'Activate School' : 'Suspend School' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('superadmin.tenants.delete', $tenant->id) }}"
                      onsubmit="return confirm('Are you sure you want to permanently delete this school? This action cannot be undone.')"
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-8 py-4 rounded-xl font-semibold hover:from-red-600 hover:to-red-700 transition duration-300">
                        Delete School
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>