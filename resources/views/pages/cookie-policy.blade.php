<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-orange-600 via-red-600 to-pink-600 text-white">
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">
                    Cookie <span class="text-yellow-300">Policy</span>
                </h1>
                <p class="text-xl md:text-2xl text-orange-100 max-w-3xl mx-auto leading-relaxed">
                    Understand how we use cookies and similar technologies to enhance your experience.
                </p>
                <div class="mt-8 text-sm text-orange-200">
                    Last updated: {{ date('F j, Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="bg-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Introduction -->
            <div class="bg-gradient-to-r from-orange-50 to-red-50 p-8 rounded-3xl shadow-lg mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">What Are Cookies?</h2>
                <p class="text-gray-700 text-lg leading-relaxed">
                    Cookies are small text files that are stored on your device when you visit our website.
                    They help us provide you with a better browsing experience by remembering your preferences
                    and understanding how you use our platform.
                </p>
                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-xl text-center">
                        <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold text-lg">🍪</span>
                        </div>
                        <h3 class="font-semibold text-gray-900">Essential Cookies</h3>
                        <p class="text-sm text-gray-600">Required for basic functionality</p>
                    </div>
                    <div class="bg-white p-4 rounded-xl text-center">
                        <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold text-lg">📊</span>
                        </div>
                        <h3 class="font-semibold text-gray-900">Analytics Cookies</h3>
                        <p class="text-sm text-gray-600">Help us improve our services</p>
                    </div>
                    <div class="bg-white p-4 rounded-xl text-center">
                        <div class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-white font-bold text-lg">🎯</span>
                        </div>
                        <h3 class="font-semibold text-gray-900">Marketing Cookies</h3>
                        <p class="text-sm text-gray-600">Personalize your experience</p>
                    </div>
                </div>
            </div>

            <!-- Cookie Categories -->
            <div class="space-y-12">
                <!-- Essential Cookies -->
                <section>
                    <div class="bg-gradient-to-r from-green-600 to-green-700 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-green-600 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Essential Cookies</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                                These cookies are necessary for the website to function and cannot be switched off in our systems.
                            </p>

                            <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-2xl">
                                <h3 class="text-xl font-semibold text-green-900 mb-4">Purpose & Function</h3>
                                <ul class="space-y-3 text-green-800">
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-green-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span><strong>Authentication:</strong> Keep you logged in during your session</span>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-green-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span><strong>Security:</strong> Protect against cross-site request forgery</span>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-green-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span><strong>Session Management:</strong> Remember your preferences during browsing</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Analytics Cookies -->
                <section>
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Analytics Cookies</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                                These cookies help us understand how visitors interact with our website by collecting and reporting information anonymously.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-2xl">
                                    <h3 class="text-lg font-semibold text-blue-900 mb-4">What We Track</h3>
                                    <ul class="space-y-3 text-blue-800">
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Page views and navigation
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Time spent on pages
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Device and browser information
                                        </li>
                                    </ul>
                                </div>

                                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-2xl">
                                    <h3 class="text-lg font-semibold text-indigo-900 mb-4">How We Use It</h3>
                                    <ul class="space-y-3 text-indigo-800">
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-indigo-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Improve website performance
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-indigo-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Optimize user experience
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-indigo-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Identify popular content
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Marketing Cookies -->
                <section>
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-purple-600 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Marketing Cookies</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                                These cookies are used to deliver advertisements that are more relevant to you and your interests.
                            </p>

                            <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-6 rounded-2xl">
                                <h3 class="text-xl font-semibold text-purple-900 mb-4">Marketing Purposes</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <h4 class="font-semibold text-purple-800 mb-3">Personalized Content</h4>
                                        <p class="text-purple-700 text-sm">Show you relevant educational content and features based on your interests.</p>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-purple-800 mb-3">Targeted Communications</h4>
                                        <p class="text-purple-700 text-sm">Send you information about products and services that may interest you.</p>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-purple-800 mb-3">Retargeting</h4>
                                        <p class="text-purple-700 text-sm">Show you relevant ads when you visit other websites.</p>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-purple-800 mb-3">Conversion Tracking</h4>
                                        <p class="text-purple-700 text-sm">Measure the effectiveness of our marketing campaigns.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Cookie Control -->
                <section>
                    <div class="bg-gradient-to-r from-orange-600 to-orange-700 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-orange-600 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Managing Your Cookie Preferences</h2>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Browser Settings</h3>
                                    <p class="text-gray-700 mb-4">
                                        You can control cookies through your browser settings. Here's how:
                                    </p>
                                    <ul class="space-y-2 text-gray-600">
                                        <li>• <strong>Chrome:</strong> Settings → Privacy → Cookies</li>
                                        <li>• <strong>Firefox:</strong> Preferences → Privacy → Cookies</li>
                                        <li>• <strong>Safari:</strong> Preferences → Privacy → Manage Website Data</li>
                                        <li>• <strong>Edge:</strong> Settings → Cookies and site permissions</li>
                                    </ul>
                                </div>

                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Our Cookie Settings</h3>
                                    <p class="text-gray-700 mb-4">
                                        You can manage your cookie preferences directly on our platform:
                                    </p>
                                    <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-4 rounded-xl">
                                        <h4 class="font-semibold text-orange-900 mb-2">Cookie Consent Banner</h4>
                                        <p class="text-orange-700 text-sm">Appears when you first visit our site, allowing you to accept or customize cookie preferences.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 bg-gradient-to-r from-red-50 to-red-100 p-6 rounded-2xl">
                                <h3 class="text-lg font-semibold text-red-900 mb-3">Important Note</h3>
                                <p class="text-red-700">
                                    Disabling certain cookies may affect the functionality of our website and limit your user experience.
                                    Essential cookies cannot be disabled as they are required for basic site operation.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Contact Section -->
            <div class="mt-16 bg-gradient-to-r from-orange-600 to-red-600 text-white p-8 rounded-3xl">
                <div class="text-center">
                    <h2 class="text-2xl font-bold mb-4">Questions About Cookies?</h2>
                    <p class="text-orange-100 mb-6">
                        Our privacy team is here to help you understand our cookie practices.
                    </p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 bg-white text-orange-600 font-semibold rounded-xl hover:bg-orange-50 transition duration-300">
                        Contact Privacy Team
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>