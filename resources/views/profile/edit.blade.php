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
                    Manage your account information, security settings, and personal preferences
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
                        <div class="relative w-20 h-20 mr-6">
                            @if(auth()->user()->profile_picture_url)
                                <img src="{{ auth()->user()->profile_picture_url }}"
                                     alt="Profile Picture"
                                     class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
                            @else
                                <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-full flex items-center justify-center">
                                    <span class="text-3xl font-bold text-white">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'User', 0, 2)) }}
                                    </span>
                                </div>
                            @endif
                            <!-- Profile Picture Upload Overlay -->
                            <div class="absolute inset-0 bg-black bg-opacity-50 rounded-full opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-center justify-center cursor-pointer"
                                 onclick="document.getElementById('profilePictureInput').click()">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900">{{ auth()->user()->name ?? 'User' }}</h2>
                            <p class="text-gray-600 text-lg">{{ auth()->user()->email }}</p>
                            <div class="flex items-center mt-2">
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                                    {{ auth()->user()->role === 'admin' ? 'bg-purple-100 text-purple-800' :
                                       (auth()->user()->role === 'teacher' ? 'bg-green-100 text-green-800' :
                                       (auth()->user()->role === 'student' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')) }}">
                                    {{ ucfirst(auth()->user()->role ?? 'user') }}
                                </span>
                                @if(auth()->user()->email_verified_at)
                                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800 ml-3">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        Verified
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Member since</p>
                        <p class="text-lg font-semibold text-gray-900">{{ auth()->user()->created_at ? auth()->user()->created_at->format('M j, Y') : 'N/A' }}</p>
                        <p class="text-sm text-gray-600 mt-2">Last login: {{ auth()->user()->updated_at ? auth()->user()->updated_at->format('M j, Y') : 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Picture Management -->
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-3xl shadow-lg">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Profile Picture</h3>
                </div>

                <div class="flex items-center space-x-8 mb-6">
                    <!-- Current Profile Picture -->
                    <div class="relative">
                        @if(auth()->user()->profile_picture_url)
                            <img src="{{ auth()->user()->profile_picture_url }}"
                                 alt="Current Profile Picture"
                                 class="w-32 h-32 rounded-2xl object-cover border-4 border-gray-200 shadow-lg">
                        @else
                            <div class="w-32 h-32 bg-gradient-to-br from-gray-300 to-gray-400 rounded-2xl flex items-center justify-center border-4 border-gray-200">
                                <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <!-- Upload/Replace Section -->
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">
                            {{ auth()->user()->profile_picture ? 'Replace Profile Picture' : 'Upload Profile Picture' }}
                        </h4>

                        <form method="POST" action="{{ route('profile.picture.upload') }}" enctype="multipart/form-data" class="mb-4">
                            @csrf
                            <div class="flex items-center space-x-4">
                                <input type="file" name="profile_picture" id="profilePictureInput"
                                       accept="image/*" class="hidden">
                                <label for="profilePictureInput"
                                       class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300 cursor-pointer">
                                    Choose File
                                </label>
                                <button type="submit"
                                        class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300">
                                    {{ auth()->user()->profile_picture ? 'Replace Picture' : 'Upload Picture' }}
                                </button>
                            </div>
                            <p class="text-sm text-gray-500 mt-2">
                                Supported formats: JPEG, PNG, JPG, GIF. Maximum size: 2MB
                            </p>
                        </form>

                        @if(auth()->user()->profile_picture)
                            <form method="POST" action="{{ route('profile.picture.delete') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-red-600 hover:to-red-700 transition duration-300"
                                        onclick="return confirm('Are you sure you want to delete your profile picture?')">
                                    Delete Picture
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- File Input for Click Upload -->
                <input type="file" name="profile_picture" id="profilePictureInputHidden"
                       accept="image/*" class="hidden" onchange="handleFileSelect(this)">

                <script>
                    function handleFileSelect(input) {
                        if (input.files && input.files[0]) {
                            // Auto-submit the form when a file is selected
                            const form = input.closest('form');
                            if (form) {
                                form.submit();
                            }
                        }
                    }
                </script>
            </div>
        </div>
    </div>

    <!-- Profile Management Sections -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Profile Information -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Profile Information</h3>
                    </div>

                    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                        @csrf
                        @method('patch')

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="Enter your full name" required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="Enter your email" required>
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                                <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <p class="text-sm text-yellow-800 mb-2">
                                        Your email address is unverified.
                                    </p>
                                    <form method="POST" action="{{ route('verification.send') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-sm text-yellow-600 hover:text-yellow-800 font-medium underline">
                                            Click here to re-send the verification email.
                                        </button>
                                    </form>

                                    @if (session('status') === 'verification-link-sent')
                                        <p class="mt-2 text-sm text-green-600 font-medium">
                                            A new verification link has been sent to your email address.
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition duration-300">
                            Update Profile
                        </button>

                        @if (session('status') === 'profile-updated')
                            <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-sm text-green-800 font-medium">Profile updated successfully!</p>
                            </div>
                        @endif
                    </form>
                </div>

                <!-- Security Settings -->
                <div class="bg-white p-8 rounded-3xl shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Security Settings</h3>
                    </div>

                    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                        @csrf
                        @method('put')

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Current Password</label>
                            <input type="password" name="current_password"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                   placeholder="Enter current password" required>
                            @error('current_password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                            <input type="password" name="password"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                   placeholder="Enter new password" required>
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                   placeholder="Confirm new password" required>
                            @error('password_confirmation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition duration-300">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Management -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Account Management</h2>
                <p class="text-xl text-gray-600">Manage your account settings and preferences</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Account Statistics -->
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 p-6 rounded-2xl shadow-lg">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Account Statistics</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Account Type</span>
                            <span class="font-semibold text-indigo-600">{{ ucfirst(auth()->user()->role ?? 'user') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Member Since</span>
                            <span class="font-semibold text-indigo-600">{{ auth()->user()->created_at ? auth()->user()->created_at->format('M Y') : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Last Login</span>
                            <span class="font-semibold text-indigo-600">{{ auth()->user()->updated_at ? auth()->user()->updated_at->format('M j') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Privacy Settings -->
                <div class="bg-gradient-to-br from-green-50 to-teal-50 p-6 rounded-2xl shadow-lg">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Privacy Settings</h4>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Profile Visibility</span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Public
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Email Notifications</span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Enabled
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Data Sharing</span>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                Disabled
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Account Actions -->
                <div class="bg-gradient-to-br from-orange-50 to-red-50 p-6 rounded-2xl shadow-lg">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Account Actions</h4>
                    <div class="space-y-3">
                        <button class="w-full text-left px-4 py-2 text-gray-700 hover:bg-orange-100 rounded-lg transition duration-200">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export Data
                        </button>
                        <button class="w-full text-left px-4 py-2 text-gray-700 hover:bg-orange-100 rounded-lg transition duration-200">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Account Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-red-600 p-6">
                    <h3 class="text-2xl font-bold text-white">Danger Zone</h3>
                    <p class="text-red-100 mt-2">Irreversible actions that will permanently affect your account</p>
                </div>

                <div class="p-8">
                    <div class="bg-gradient-to-r from-red-50 to-pink-50 p-6 rounded-2xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-lg font-semibold text-red-900 mb-2">Delete Account</h4>
                                <p class="text-red-700">Permanently delete your account and all associated data. This action cannot be undone.</p>
                            </div>
                            <button onclick="document.getElementById('deleteModal').classList.remove('hidden')"
                                    class="bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-red-600 hover:to-red-700 transition duration-300">
                                Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Account Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-3xl bg-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Delete Account</h3>
                <button onclick="document.getElementById('deleteModal').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="mb-6">
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-400 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h4 class="text-red-800 font-semibold">Warning</h4>
                            <p class="text-red-700 text-sm mt-1">
                                This action is permanent and cannot be undone. All your data, including profile information,
                                assignments, grades, and any other content will be permanently deleted.
                            </p>
                        </div>
                    </div>
                </div>

                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Type "DELETE" to confirm
                        </label>
                        <input type="text" name="password" id="deleteConfirmation"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-200"
                               placeholder="Type DELETE to confirm" required>
                        <p class="text-xs text-gray-500 mt-1">This is required to prevent accidental deletion</p>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <button type="button" onclick="document.getElementById('deleteModal').classList.add('hidden')"
                                class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition duration-200">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl font-semibold hover:from-red-600 hover:to-red-700 transition duration-300">
                            Permanently Delete Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
