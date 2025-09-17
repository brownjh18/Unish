<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Account Settings</h1>
                            <p class="mt-1 text-sm text-gray-600">Manage your account preferences and profile information</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Settings Tabs -->
                    <div class="mb-6">
                        <div class="border-b border-gray-200">
                            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                                <button type="button" onclick="showTab('profile')" class="tab-button border-blue-500 text-blue-600 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm" id="profile-tab">
                                    Profile Information
                                </button>
                                <button type="button" onclick="showTab('password')" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm" id="password-tab">
                                    Change Password
                                </button>
                                <button type="button" onclick="showTab('picture')" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm" id="picture-tab">
                                    Profile Picture
                                </button>
                                <button type="button" onclick="showTab('preferences')" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm" id="preferences-tab">
                                    Preferences
                                </button>
                            </nav>
                        </div>
                    </div>

                    <!-- Profile Information Tab -->
                    <div id="profile-content" class="tab-content">
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Profile Information</h3>
                            <form method="POST" action="{{ route('student.settings.update') }}">
                                @csrf
                                @method('PUT')

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                        <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}"
                                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                        <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}"
                                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <div>
                                        <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone Number</label>
                                        <input type="tel" name="phone_number" id="phone_number" value="{{ old('phone_number', $student->phone_number) }}"
                                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    </div>


                                    <div>
                                        <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                                        <select name="gender" id="gender" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender', $student->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                                        <textarea name="address" id="address" rows="3"
                                                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('address', $student->address) }}</textarea>
                                    </div>

                                </div>

                                <div class="mt-6">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                        Update Profile
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Change Password Tab -->
                    <div id="password-content" class="tab-content hidden">
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                            <form method="POST" action="{{ route('student.settings.password.update') }}">
                                @csrf

                                <div class="space-y-4">
                                    <div>
                                        <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                                        <input type="password" name="current_password" id="current_password"
                                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <div>
                                        <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                                        <input type="password" name="password" id="password"
                                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <div>
                                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>
                                </div>

                                <div class="mt-6">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                        Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Profile Picture Tab -->
                    <div id="picture-content" class="tab-content hidden">
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Profile Picture</h3>

                            <!-- Current Profile Picture -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Profile Picture</label>
                                <div class="flex items-center space-x-4">
                                    <div class="w-20 h-20 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden">
                                        @if($student->profile_picture_url)
                                            <img src="{{ $student->profile_picture_url }}" alt="Profile Picture" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-user text-gray-400 text-2xl"></i>
                                        @endif
                                    </div>
                                    @if($student->profile_picture_url)
                                        <form method="POST" action="{{ route('student.settings.picture.delete') }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm"
                                                    onclick="return confirm('Are you sure you want to remove your profile picture?')">
                                                Remove Picture
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <!-- Upload New Picture -->
                            <form method="POST" action="{{ route('student.settings.picture.upload') }}" enctype="multipart/form-data">
                                @csrf

                                <div>
                                    <label for="profile_picture" class="block text-sm font-medium text-gray-700">Upload New Picture</label>
                                    <input type="file" name="profile_picture" id="profile_picture" accept="image/*"
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <p class="mt-1 text-sm text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                </div>

                                <div class="mt-6">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                        Upload Picture
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Preferences Tab -->
                    <div id="preferences-content" class="tab-content hidden">
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Account Preferences</h3>
                            <form method="POST" action="{{ route('student.settings.preferences.update') }}">
                                @csrf

                                <div class="space-y-6">
                                    <!-- Email Notifications -->
                                    <div>
                                        <h4 class="text-md font-medium text-gray-900 mb-3">Email Notifications</h4>
                                        <div class="space-y-3">
                                            <div class="flex items-center">
                                                <input type="checkbox" id="email_notifications" name="email_notifications"
                                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                                       {{ old('email_notifications', $student->email_notifications ?? false) ? 'checked' : '' }}>
                                                <label for="email_notifications" class="ml-2 block text-sm text-gray-900">
                                                    Receive email notifications for assignments, grades, and announcements
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Privacy Settings -->
                                    <div>
                                        <h4 class="text-md font-medium text-gray-900 mb-3">Privacy Settings</h4>
                                        <div class="space-y-3">
                                            <div class="flex items-center">
                                                <input type="checkbox" id="profile_visibility" name="profile_visibility"
                                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                                       {{ old('profile_visibility', $student->profile_visibility ?? false) ? 'checked' : '' }}>
                                                <label for="profile_visibility" class="ml-2 block text-sm text-gray-900">
                                                    Make profile visible to teachers and administrators
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Display Settings -->
                                    <div>
                                        <h4 class="text-md font-medium text-gray-900 mb-3">Display Settings</h4>
                                        <div class="space-y-3">
                                            <div>
                                                <label for="timezone" class="block text-sm font-medium text-gray-700">Timezone</label>
                                                <select name="timezone" id="timezone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                                    <option value="UTC" {{ old('timezone', $student->timezone) == 'UTC' ? 'selected' : '' }}>UTC</option>
                                                    <option value="America/New_York" {{ old('timezone', $student->timezone) == 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                                                    <option value="America/Chicago" {{ old('timezone', $student->timezone) == 'America/Chicago' ? 'selected' : '' }}>Central Time</option>
                                                    <option value="America/Denver" {{ old('timezone', $student->timezone) == 'America/Denver' ? 'selected' : '' }}>Mountain Time</option>
                                                    <option value="America/Los_Angeles" {{ old('timezone', $student->timezone) == 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time</option>
                                                    <option value="Europe/London" {{ old('timezone', $student->timezone) == 'Europe/London' ? 'selected' : '' }}>London</option>
                                                    <option value="Europe/Paris" {{ old('timezone', $student->timezone) == 'Europe/Paris' ? 'selected' : '' }}>Paris</option>
                                                    <option value="Asia/Tokyo" {{ old('timezone', $student->timezone) == 'Asia/Tokyo' ? 'selected' : '' }}>Tokyo</option>
                                                    <option value="Australia/Sydney" {{ old('timezone', $student->timezone) == 'Australia/Sydney' ? 'selected' : '' }}>Sydney</option>
                                                    <option value="Africa/Kampala" {{ old('timezone', $student->timezone ?? 'Africa/Kampala') == 'Africa/Kampala' ? 'selected' : '' }}>Kampala</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                        Save Preferences
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.add('hidden'));

            // Remove active classes from all tabs
            const tabs = document.querySelectorAll('.tab-button');
            tabs.forEach(tab => {
                tab.classList.remove('border-blue-500', 'text-blue-600');
                tab.classList.add('border-transparent', 'text-gray-500');
            });

            // Show selected tab content
            document.getElementById(tabName + '-content').classList.remove('hidden');

            // Add active class to selected tab
            document.getElementById(tabName + '-tab').classList.remove('border-transparent', 'text-gray-500');
            document.getElementById(tabName + '-tab').classList.add('border-blue-500', 'text-blue-600');
        }

        // Initialize first tab as active
        document.addEventListener('DOMContentLoaded', function() {
            showTab('profile');
        });
    </script>
</x-app-layout>