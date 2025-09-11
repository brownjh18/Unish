<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-indigo-700 via-purple-700 to-pink-600 text-white">
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">
                    Privacy <span class="text-yellow-300">Policy</span>
                </h1>
                <p class="text-xl md:text-2xl text-indigo-100 max-w-3xl mx-auto leading-relaxed">
                    Your privacy matters to us. Learn how we protect and handle your data.
                </p>
                <div class="mt-8 text-sm text-indigo-200">
                    Last updated: {{ date('F j, Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="bg-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Table of Contents -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 p-8 rounded-3xl shadow-lg mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Table of Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="#information-collection" class="flex items-center p-3 bg-white rounded-xl hover:shadow-md transition duration-200">
                        <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-semibold">1</span>
                        </div>
                        <span class="text-gray-700 font-medium">Information We Collect</span>
                    </a>
                    <a href="#data-usage" class="flex items-center p-3 bg-white rounded-xl hover:shadow-md transition duration-200">
                        <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-semibold">2</span>
                        </div>
                        <span class="text-gray-700 font-medium">How We Use Your Data</span>
                    </a>
                    <a href="#data-sharing" class="flex items-center p-3 bg-white rounded-xl hover:shadow-md transition duration-200">
                        <div class="w-8 h-8 bg-pink-500 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-semibold">3</span>
                        </div>
                        <span class="text-gray-700 font-medium">Data Sharing</span>
                    </a>
                    <a href="#data-security" class="flex items-center p-3 bg-white rounded-xl hover:shadow-md transition duration-200">
                        <div class="w-8 h-8 bg-red-500 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-semibold">4</span>
                        </div>
                        <span class="text-gray-700 font-medium">Data Security</span>
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="space-y-12">
                <!-- Information Collection -->
                <section id="information-collection" class="scroll-mt-8">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-indigo-500 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Information We Collect</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                                We collect information you provide directly to us, as well as data generated through your use of our platform.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-2xl">
                                    <h3 class="text-xl font-semibold text-indigo-900 mb-4">Personal Information</h3>
                                    <ul class="space-y-3 text-indigo-800">
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-indigo-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Name and contact details
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-indigo-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Educational institution data
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-indigo-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Account credentials
                                        </li>
                                    </ul>
                                </div>

                                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl">
                                    <h3 class="text-xl font-semibold text-purple-900 mb-4">Usage Data</h3>
                                    <ul class="space-y-3 text-purple-800">
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-purple-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Platform interaction logs
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-purple-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Performance analytics
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-purple-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Device and browser information
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Data Usage -->
                <section id="data-usage" class="scroll-mt-8">
                    <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-purple-500 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">How We Use Your Data</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                                We use collected information to provide, maintain, and improve our services while ensuring compliance with privacy regulations.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl">
                                    <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-purple-900 mb-3">Service Delivery</h3>
                                    <p class="text-purple-700 text-sm">Provide and maintain our educational platform services</p>
                                </div>

                                <div class="text-center p-6 bg-gradient-to-br from-pink-50 to-pink-100 rounded-2xl">
                                    <div class="w-16 h-16 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-pink-900 mb-3">Communication</h3>
                                    <p class="text-pink-700 text-sm">Send important updates and respond to your inquiries</p>
                                </div>

                                <div class="text-center p-6 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-2xl">
                                    <div class="w-16 h-16 bg-indigo-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-indigo-900 mb-3">Analytics</h3>
                                    <p class="text-indigo-700 text-sm">Analyze usage patterns to improve our services</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Data Sharing -->
                <section id="data-sharing" class="scroll-mt-8">
                    <div class="bg-gradient-to-r from-pink-500 to-red-600 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-pink-500 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Data Sharing & Third Parties</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                                We do not sell your personal information. We may share data only in specific circumstances and with appropriate safeguards.
                            </p>

                            <div class="bg-gradient-to-r from-red-50 to-pink-50 p-6 rounded-2xl">
                                <h3 class="text-xl font-semibold text-red-900 mb-4">When We Share Information</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="bg-white p-4 rounded-xl">
                                        <h4 class="font-semibold text-gray-900 mb-2">Service Providers</h4>
                                        <p class="text-gray-600 text-sm">Trusted partners who help us operate our platform (hosting, analytics, customer support)</p>
                                    </div>
                                    <div class="bg-white p-4 rounded-xl">
                                        <h4 class="font-semibold text-gray-900 mb-2">Legal Requirements</h4>
                                        <p class="text-gray-600 text-sm">When required by law or to protect our rights and safety</p>
                                    </div>
                                    <div class="bg-white p-4 rounded-xl">
                                        <h4 class="font-semibold text-gray-900 mb-2">Business Transfers</h4>
                                        <p class="text-gray-600 text-sm">In case of merger, acquisition, or sale of assets</p>
                                    </div>
                                    <div class="bg-white p-4 rounded-xl">
                                        <h4 class="font-semibold text-gray-900 mb-2">With Your Consent</h4>
                                        <p class="text-gray-600 text-sm">Only when you explicitly agree to share your information</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Data Security -->
                <section id="data-security" class="scroll-mt-8">
                    <div class="bg-gradient-to-r from-red-500 to-orange-600 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-red-500 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Data Security & Your Rights</h2>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Security Measures</h3>
                                    <ul class="space-y-3">
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-gray-700">End-to-end encryption for data transmission</span>
                                        </li>
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-gray-700">Regular security audits and penetration testing</span>
                                        </li>
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-gray-700">Multi-factor authentication for admin accounts</span>
                                        </li>
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-gray-700">Automated data backup and disaster recovery</span>
                                        </li>
                                    </ul>
                                </div>

                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Your Privacy Rights</h3>
                                    <div class="space-y-4">
                                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-xl">
                                            <h4 class="font-semibold text-blue-900 mb-2">Access Your Data</h4>
                                            <p class="text-blue-700 text-sm">Request a copy of all personal information we have about you</p>
                                        </div>
                                        <div class="bg-gradient-to-r from-green-50 to-teal-50 p-4 rounded-xl">
                                            <h4 class="font-semibold text-green-900 mb-2">Data Portability</h4>
                                            <p class="text-green-700 text-sm">Export your data in a structured, machine-readable format</p>
                                        </div>
                                        <div class="bg-gradient-to-r from-orange-50 to-red-50 p-4 rounded-xl">
                                            <h4 class="font-semibold text-orange-900 mb-2">Data Deletion</h4>
                                            <p class="text-orange-700 text-sm">Request deletion of your personal information (subject to legal requirements)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Contact Section -->
            <div class="mt-16 bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 rounded-3xl">
                <div class="text-center">
                    <h2 class="text-2xl font-bold mb-4">Questions About Your Privacy?</h2>
                    <p class="text-indigo-100 mb-6">
                        Our privacy team is here to help you understand how we protect your data.
                    </p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 transition duration-300">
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