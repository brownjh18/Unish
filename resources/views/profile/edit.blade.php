<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-purple-600 via-blue-600 to-indigo-600 text-white">
        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    My <span class="text-yellow-300">Profile</span>
                </h1>
                <p class="text-xl text-purple-100 max-w-3xl mx-auto">
                    View your profile information and account status
                </p>
            </div>
        </div>
    </div>

    <!-- Profile Overview -->
    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 p-8 rounded-3xl shadow-lg mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="relative w-24 h-24 mr-6">
                            @if(auth()->user()->profile_picture_url)
                                <img src="{{ auth()->user()->profile_picture_url }}"
                                     alt="Profile Picture"
                                     class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg">
                            @else
                                <div class="w-24 h-24 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-full flex items-center justify-center">
                                    <span class="text-4xl font-bold text-white">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'User', 0, 2)) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-4xl font-bold text-gray-900 mb-2">{{ auth()->user()->name ?? 'User' }}</h2>
                            <p class="text-gray-600 text-xl mb-3">{{ auth()->user()->email }}</p>
                            <div class="flex items-center mb-4">
                                <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full
                                    {{ auth()->user()->role === 'admin' ? 'bg-purple-100 text-purple-800' :
                                       (auth()->user()->role === 'teacher' ? 'bg-green-100 text-green-800' :
                                       (auth()->user()->role === 'student' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')) }}">
                                    <i class="fas fa-user-shield mr-2"></i>
                                    {{ ucfirst(auth()->user()->role ?? 'user') }}
                                </span>
                                @if(auth()->user()->email_verified_at)
                                    <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full bg-green-100 text-green-800 ml-3">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        Email Verified
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <span>Member since {{ auth()->user()->created_at ? auth()->user()->created_at->format('F j, Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        @if(auth()->user()->role === 'student')
                            <a href="{{ route('student.settings.index') }}"
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Profile
                            </a>
                        @elseif(auth()->user()->role === 'teacher')
                            <a href="{{ route('teacher.settings.index') }}"
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Profile
                            </a>
                        @elseif(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.settings.index') }}"
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Profile
                            </a>
                        @elseif(auth()->user()->role === 'superadmin')
                            <a href="{{ route('superadmin.settings.index') }}"
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Profile
                            </a>
                        @else
                            <a href="{{ route('profile.edit') }}"
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-blue-700 transition duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Profile
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Information Edit Form -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- Profile Picture Section -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-purple-500 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Profile Picture</h3>
                    </div>

                    <div class="text-center mb-6">
                        @if(auth()->user()->profile_picture_url)
                            <img src="{{ auth()->user()->profile_picture_url }}"
                                 alt="Profile Picture"
                                 class="w-32 h-32 rounded-full object-cover border-4 border-gray-200 shadow-lg mx-auto mb-4">
                        @else
                            <div class="w-32 h-32 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-4xl font-bold text-white">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'User', 0, 2)) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('profile.picture.upload') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label for="profile_picture" class="block text-sm font-medium text-gray-700 mb-2">
                                Upload New Picture
                            </label>
                            <input type="file" name="profile_picture" id="profile_picture"
                                   accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">Max file size: 2MB. Supported formats: JPEG, PNG, JPG, GIF</p>
                        </div>

                        <div class="flex space-x-3">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-purple-500 to-purple-600 text-white py-2 px-4 rounded-lg font-semibold hover:from-purple-600 hover:to-purple-700 transition duration-300">
                                Upload Picture
                            </button>

                            @if(auth()->user()->profile_picture)
                                <form method="POST" action="{{ route('profile.picture.delete') }}" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-500 text-white py-2 px-4 rounded-lg font-semibold hover:bg-red-600 transition duration-300">
                                        Delete Picture
                                    </button>
                                </form>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Profile Information Form -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Edit Profile Information</h3>
                    </div>

                    <!-- Success/Error Messages -->
                    @if (session('status'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Full Name *
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   required>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address *
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   required>
                            @if(auth()->user()->email_verified_at)
                                <p class="text-xs text-green-600 mt-1">✓ Email verified</p>
                            @else
                                <p class="text-xs text-yellow-600 mt-1">⚠ Email not verified</p>
                            @endif
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">
                                Phone Number
                            </label>
                            <input type="tel" name="phone_number" id="phone_number" value="{{ old('phone_number', auth()->user()->phone_number) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="+256XXXXXXXXX">
                        </div>

                        <!-- Gender -->
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">
                                Gender
                            </label>
                            <select name="gender" id="gender"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', auth()->user()->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', auth()->user()->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', auth()->user()->gender) === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                                Address
                            </label>
                            <textarea name="address" id="address" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                      placeholder="Enter your full address">{{ old('address', auth()->user()->address) }}</textarea>
                        </div>

                        <!-- Timezone -->
                        <div>
                            <label for="timezone" class="block text-sm font-medium text-gray-700 mb-2">
                                Timezone
                            </label>
                            <select name="timezone" id="timezone"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="Africa/Kampala" {{ old('timezone', auth()->user()->timezone ?? 'Africa/Kampala') === 'Africa/Kampala' ? 'selected' : '' }}>
                                    East Africa Time (UTC+3)
                                </option>
                                <option value="UTC" {{ old('timezone', auth()->user()->timezone) === 'UTC' ? 'selected' : '' }}>
                                    UTC
                                </option>
                                <option value="Africa/Nairobi" {{ old('timezone', auth()->user()->timezone) === 'Africa/Nairobi' ? 'selected' : '' }}>
                                    East Africa Time - Nairobi (UTC+3)
                                </option>
                                <option value="Africa/Dar_es_Salaam" {{ old('timezone', auth()->user()->timezone) === 'Africa/Dar_es_Salaam' ? 'selected' : '' }}>
                                    East Africa Time - Dar es Salaam (UTC+3)
                                </option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300 shadow-lg hover:shadow-xl">
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

                <!-- Account Status & Statistics -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Account Status</h3>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Account Type</span>
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                                {{ auth()->user()->role === 'admin' ? 'bg-purple-100 text-purple-800' :
                                   (auth()->user()->role === 'teacher' ? 'bg-green-100 text-green-800' :
                                   (auth()->user()->role === 'student' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucfirst(auth()->user()->role ?? 'user') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Member Since</span>
                            <span class="text-gray-900 font-semibold">{{ auth()->user()->created_at ? auth()->user()->created_at->format('M j, Y') : 'N/A' }}</span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Last Updated</span>
                            <span class="text-gray-900 font-semibold">{{ auth()->user()->updated_at ? auth()->user()->updated_at->format('M j, Y') : 'N/A' }}</span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Profile Picture</span>
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                                {{ auth()->user()->profile_picture ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ auth()->user()->profile_picture ? 'Uploaded' : 'Default' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-3">
                            <span class="text-gray-600 font-medium">Account Status</span>
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Active
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Quick Actions</h2>
                <p class="text-xl text-gray-600">Manage your account settings and preferences</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Edit Profile -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-blue-500 rounded-3xl flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Edit Profile</h3>
                    <p class="text-gray-600 text-center mb-6">Update your personal information, profile picture, and security settings</p>
                    @if(auth()->user()->role === 'student')
                        <a href="{{ route('student.settings.index') }}"
                           class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300 text-center block">
                            Edit Profile
                        </a>
                    @elseif(auth()->user()->role === 'teacher')
                        <a href="{{ route('teacher.settings.index') }}"
                           class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300 text-center block">
                            Edit Profile
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.settings.index') }}"
                           class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300 text-center block">
                            Edit Profile
                        </a>
                    @else
                        <a href="{{ route('profile.edit') }}"
                           class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300 text-center block">
                            Edit Profile
                        </a>
                    @endif
                </div>

                <!-- Account Settings -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-purple-500 rounded-3xl flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Account Settings</h3>
                    <p class="text-gray-600 text-center mb-6">Configure your preferences, notifications, and privacy settings</p>
                    @if(auth()->user()->role === 'student')
                        <a href="{{ route('student.settings.index') }}"
                           class="w-full bg-gradient-to-r from-purple-500 to-purple-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-purple-600 hover:to-purple-700 transition duration-300 text-center block">
                            Open Settings
                        </a>
                    @elseif(auth()->user()->role === 'teacher')
                        <a href="{{ route('teacher.settings.index') }}"
                           class="w-full bg-gradient-to-r from-purple-500 to-purple-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-purple-600 hover:to-purple-700 transition duration-300 text-center block">
                            Open Settings
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.settings.index') }}"
                           class="w-full bg-gradient-to-r from-purple-500 to-purple-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-purple-600 hover:to-purple-700 transition duration-300 text-center block">
                            Open Settings
                        </a>
                    @elseif(auth()->user()->role === 'superadmin')
                        <a href="{{ route('superadmin.settings.index') }}"
                           class="w-full bg-gradient-to-r from-purple-500 to-purple-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-purple-600 hover:to-purple-700 transition duration-300 text-center block">
                            Open Settings
                        </a>
                    @else
                        <a href="{{ route('profile.edit') }}"
                           class="w-full bg-gradient-to-r from-purple-500 to-purple-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-purple-600 hover:to-purple-700 transition duration-300 text-center block">
                            Open Settings
                        </a>
                    @endif
                </div>

                <!-- Security Center -->
                <div class="bg-gradient-to-br from-green-50 to-teal-50 p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-green-500 rounded-3xl flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Security Center</h3>
                    <p class="text-gray-600 text-center mb-6">Change your password and manage security preferences</p>
                    @if(auth()->user()->role === 'student')
                        <a href="{{ route('student.settings.index') }}#password"
                           class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300 text-center block">
                            Change Password
                        </a>
                    @elseif(auth()->user()->role === 'teacher')
                        <a href="{{ route('teacher.settings.index') }}#password"
                           class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300 text-center block">
                            Change Password
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.settings.index') }}#password"
                       class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300 text-center block">
                        Change Password
                    </a>
                @elseif(auth()->user()->role === 'superadmin')
                    <a href="{{ route('superadmin.settings.index') }}#password"
                       class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300 text-center block">
                        Change Password
                    </a>
                @else
                    <a href="{{ route('profile.edit') }}"
                       class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300 text-center block">
                        Change Password
                    </a>
                @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
