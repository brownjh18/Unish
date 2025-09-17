<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-green-600 via-teal-600 to-cyan-500 text-white">
        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Edit <span class="text-yellow-300">School</span>
                </h1>
                <p class="text-xl text-green-100 max-w-3xl mx-auto">
                    Update school information and manage administrative details
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-gray-50 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('superadmin.dashboard') }}"
                           class="flex items-center text-gray-600 hover:text-gray-900 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Back to Dashboard
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('superadmin.tenants.show', $tenant->id) }}"
                           class="bg-white text-gray-700 px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View Details
                        </a>
                    </div>
                </div>
            </div>

            <!-- School Overview Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4 overflow-hidden">
                                @if($tenant->logo)
                                    <img src="{{ asset('storage/' . $tenant->logo) }}" alt="School Logo" class="w-full h-full object-cover">
                                @else
                                    <span class="text-2xl font-bold text-white">
                                        {{ strtoupper(substr($tenant->data['school_name'] ?? 'School', 0, 2)) }}
                                    </span>
                                @endif
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-white">{{ $tenant->data['school_name'] ?? 'Unnamed School' }}</h1>
                                <p class="text-blue-100">Domain: {{ $tenant->domain }} • ID: {{ $tenant->id }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full
                                {{ ($tenant->data['suspended'] ?? false) ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ ($tenant->data['suspended'] ?? false) ? 'Suspended' : 'Active' }}
                            </span>
                            <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full
                                {{ $tenant->school_level === 'primary' ? 'bg-blue-100 text-blue-800' :
                                   ($tenant->school_level === 'secondary' ? 'bg-green-100 text-green-800' :
                                   'bg-purple-100 text-purple-800') }}">
                                {{ ucfirst($tenant->school_level ?? 'secondary') }} School
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Main Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-green-500 to-teal-600 px-8 py-6">
                            <h2 class="text-xl font-bold text-white flex items-center">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit School Information
                            </h2>
                            <p class="text-green-100 mt-1">Update the school's basic information and contact details</p>
                        </div>

                        <form method="POST" action="{{ route('superadmin.tenants.update', $tenant->id) }}" enctype="multipart/form-data" class="p-8" onsubmit="console.log('Form submitted!'); return true;">
                            @csrf
                            @method('PUT')

                            <!-- Display Success Message -->
                            @if (session('success'))
                                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-green-800">
                                                {{ session('success') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Display Validation Errors -->
                            @if ($errors->any())
                                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-red-800">
                                                There were some problems with your input.
                                            </h3>
                                            <div class="mt-2 text-sm text-red-700">
                                                <ul role="list" class="list-disc pl-5 space-y-1">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Basic Information Card -->
                            <div class="mb-8">
                                <div class="bg-gray-50 rounded-xl p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        Basic Information
                                    </h3>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">School Name</label>
                                            <input type="text" name="school_name" value="{{ $tenant->data['school_name'] ?? '' }}" required
                                                   class="w-full px-4 py-3 border {{ $errors->has('school_name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                                   placeholder="Enter school name">
                                            @error('school_name')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">School Level</label>
                                            <select name="school_level" required
                                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200">
                                                <option value="primary" {{ $tenant->school_level === 'primary' ? 'selected' : '' }}>Primary School</option>
                                                <option value="secondary" {{ $tenant->school_level === 'secondary' ? 'selected' : '' }}>Secondary School</option>
                                                <option value="tertiary" {{ $tenant->school_level === 'tertiary' ? 'selected' : '' }}>Tertiary Institution</option>
                                            </select>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Domain</label>
                                            <input type="text" name="domain" value="{{ $tenant->domain }}" required
                                                   class="w-full px-4 py-3 border {{ $errors->has('domain') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                                   placeholder="school-domain">
                                            @error('domain')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @else
                                                <p class="text-xs text-gray-500 mt-1">This will be used for the school's subdomain</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- School Logo Card -->
                            <div class="mb-8">
                                <div class="bg-gray-50 rounded-xl p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        School Logo
                                    </h3>

                                    <div class="flex items-center space-x-6">
                                        <div class="flex-shrink-0">
                                            <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center overflow-hidden">
                                                @if($tenant->logo)
                                                    <img src="{{ asset('storage/' . $tenant->logo) }}" alt="Current Logo" class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-gray-500 text-sm">{{ strtoupper(substr($tenant->data['school_name'] ?? 'School', 0, 2)) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Upload New Logo</label>
                                                <input type="file" name="logo" accept="image/*"
                                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200">
                                                <p class="text-xs text-gray-500 mt-1">Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB</p>
                                            </div>
                                            @if($tenant->logo)
                                            <div class="flex items-center space-x-4">
                                                <a href="{{ asset('storage/' . $tenant->logo) }}" target="_blank"
                                                   class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                                                    View Current Logo
                                                </a>
                                                <form method="POST" action="{{ route('superadmin.tenants.logo.delete', $tenant->id) }}"
                                                      onsubmit="return confirm('Are you sure you want to delete the current logo?')"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                        Remove Logo
                                                    </button>
                                                </form>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information Card -->
                            <div class="mb-8">
                                <div class="bg-gray-50 rounded-xl p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        Contact Information
                                    </h3>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                            <input type="text" name="address" value="{{ $tenant->data['address'] ?? '' }}"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                                   placeholder="School address">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                            <input type="tel" name="phone" value="{{ $tenant->data['phone'] ?? '' }}"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                                   placeholder="+1 (555) 123-4567">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                            <input type="email" name="email" value="{{ $tenant->data['email'] ?? '' }}"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                                   placeholder="contact@school.com">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                                            <input type="url" name="website" value="{{ $tenant->data['website'] ?? '' }}"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                                   placeholder="https://www.school.com">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="flex rounded-xl p-6 items-center justify-between pt-6 border-t border-gray-200">
                                <div class="text-sm text-gray-600">
                                    <p>Last updated: {{ $tenant->updated_at ? $tenant->updated_at->format('M j, Y \a\t g:i A') : 'Never' }}</p>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('superadmin.tenants.show', $tenant->id) }}"
                                       class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
                                        Cancel
                                    </a>
                                    <button type="submit"
                                            class="px-4 py-2 bg-gradient-to-r from-green-500 to-teal-600 text-white rounded-lg font-semibold hover:from-green-600 hover:to-teal-700 transition duration-300 flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Update School
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">

                    <!-- Status Management Card -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-500 to-pink-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                School Status
                            </h3>
                        </div>

                        <div class="p-6">
                            <div class="text-center mb-6">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full
                                    {{ ($tenant->data['suspended'] ?? false) ? 'bg-red-100' : 'bg-green-100' }} mb-4">
                                    <svg class="w-8 h-8 {{ ($tenant->data['suspended'] ?? false) ? 'text-red-600' : 'text-green-600' }}"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="{{ ($tenant->data['suspended'] ?? false) ? 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' }}"></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                    {{ ($tenant->data['suspended'] ?? false) ? 'School Suspended' : 'School Active' }}
                                </h4>
                                <p class="text-gray-600 text-sm">
                                    {{ ($tenant->data['suspended'] ?? false) ? 'This school is currently suspended and users cannot access it.' : 'This school is active and fully operational.' }}
                                </p>
                            </div>

                            <form method="POST" action="{{ ($tenant->data['suspended'] ?? false) ? route('superadmin.tenants.activate', $tenant->id) : route('superadmin.tenants.suspend', $tenant->id) }}"
                                  onsubmit="return confirm('Are you sure you want to {{ ($tenant->data['suspended'] ?? false) ? 'activate' : 'suspend' }} this school?')"
                                  class="w-full">
                                @csrf
                                @method('POST')
                                <input type="hidden" name="redirect_to" value="{{ route('superadmin.tenants.show', $tenant->id) }}">
                                <button type="submit" class="w-full bg-gradient-to-r
                                    {{ ($tenant->data['suspended'] ?? false) ? 'from-green-500 to-green-600 hover:from-green-600 hover:to-green-700' : 'from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700' }}
                                    text-white py-3 px-6 rounded-lg font-semibold transition duration-300 flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="{{ ($tenant->data['suspended'] ?? false) ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z' }}"></path>
                                    </svg>
                                    {{ ($tenant->data['suspended'] ?? false) ? 'Activate School' : 'Suspend School' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Quick Stats Card -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Quick Stats
                            </h3>
                        </div>

                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Created</span>
                                    <span class="font-semibold text-gray-900">{{ $tenant->created_at ? $tenant->created_at->format('M j, Y') : 'N/A' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Last Updated</span>
                                    <span class="font-semibold text-gray-900">{{ $tenant->updated_at ? $tenant->updated_at->format('M j, Y') : 'N/A' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Domain</span>
                                    <span class="font-semibold text-gray-900">{{ $tenant->domain }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">School Level</span>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        {{ $tenant->school_level === 'primary' ? 'bg-blue-100 text-blue-800' :
                                           ($tenant->school_level === 'secondary' ? 'bg-green-100 text-green-800' :
                                           'bg-purple-100 text-purple-800') }}">
                                        {{ ucfirst($tenant->school_level ?? 'secondary') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Danger Zone Card -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                Danger Zone
                            </h3>
                        </div>

                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="text-lg font-semibold text-red-900 mb-2">Delete School</h4>
                                <p class="text-red-700 text-sm">Permanently delete this school and all associated data. This action cannot be undone.</p>
                            </div>

                            <form method="POST" action="{{ route('superadmin.tenants.delete', $tenant->id) }}"
                                  onsubmit="return confirm('Are you absolutely sure you want to delete this school? This will permanently delete all data associated with this school and cannot be undone.')"
                                  class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-red-600 text-white py-3 px-6 rounded-lg font-semibold hover:from-red-600 hover:to-red-700 transition duration-300 flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Delete School
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>