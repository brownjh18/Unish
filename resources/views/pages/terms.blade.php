<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-gray-800 via-gray-900 to-black text-white">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">
                    Terms of <span class="text-yellow-300">Service</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                    Clear guidelines for using Unish platform and understanding our service agreement.
                </p>
                <div class="mt-8 text-sm text-gray-400">
                    Last updated: {{ date('F j, Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="bg-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Table of Contents -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 p-8 rounded-3xl shadow-lg mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Table of Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="#acceptance" class="flex items-center p-3 bg-white rounded-xl hover:shadow-md transition duration-200">
                        <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-semibold">1</span>
                        </div>
                        <span class="text-gray-700 font-medium">Acceptance of Terms</span>
                    </a>
                    <a href="#license" class="flex items-center p-3 bg-white rounded-xl hover:shadow-md transition duration-200">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-semibold">2</span>
                        </div>
                        <span class="text-gray-700 font-medium">Use License</span>
                    </a>
                    <a href="#responsibilities" class="flex items-center p-3 bg-white rounded-xl hover:shadow-md transition duration-200">
                        <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-semibold">3</span>
                        </div>
                        <span class="text-gray-700 font-medium">User Responsibilities</span>
                    </a>
                    <a href="#termination" class="flex items-center p-3 bg-white rounded-xl hover:shadow-md transition duration-200">
                        <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-semibold">4</span>
                        </div>
                        <span class="text-gray-700 font-medium">Termination</span>
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="space-y-12">
                <!-- Acceptance of Terms -->
                <section id="acceptance" class="scroll-mt-8">
                    <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-gray-800 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Acceptance of Terms</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                                By accessing and using Unish, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.
                            </p>

                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 p-6 rounded-2xl">
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Agreement to Terms</h3>
                                <p class="text-gray-700 leading-relaxed mb-4">
                                    These Terms of Service constitute a legally binding agreement between you and Unish.
                                    If you do not agree to these terms, you must not access or use our services.
                                </p>
                                <div class="bg-white p-4 rounded-xl border-l-4 border-gray-800">
                                    <p class="text-gray-600 italic">
                                        "By using Unish, you agree to these terms and conditions, which may be updated periodically."
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Use License -->
                <section id="license" class="scroll-mt-8">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Use License</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                                Subject to your compliance with these Terms, Unish grants you a limited, non-exclusive, non-transferable license to use our services.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-2xl">
                                    <h3 class="text-lg font-semibold text-blue-900 mb-4">Permitted Uses</h3>
                                    <ul class="space-y-3 text-blue-800">
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Educational institution management
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Student data management
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Academic record keeping
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Communication tools
                                        </li>
                                    </ul>
                                </div>

                                <div class="bg-gradient-to-br from-red-50 to-red-100 p-6 rounded-2xl">
                                    <h3 class="text-lg font-semibold text-red-900 mb-4">Prohibited Uses</h3>
                                    <ul class="space-y-3 text-red-800">
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            Illegal activities
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            Data misuse or unauthorized access
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            Copyright infringement
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            System interference
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- User Responsibilities -->
                <section id="responsibilities" class="scroll-mt-8">
                    <div class="bg-gradient-to-r from-green-600 to-green-700 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-green-600 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">User Responsibilities</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                                As a user of Unish, you are responsible for maintaining the security and appropriate use of your account and our services.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="text-center p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl">
                                    <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-green-900 mb-3">Account Security</h3>
                                    <p class="text-green-700 text-sm">Keep your credentials secure and report any suspicious activity</p>
                                </div>

                                <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl">
                                    <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-blue-900 mb-3">Data Accuracy</h3>
                                    <p class="text-blue-700 text-sm">Ensure all information entered is accurate and up-to-date</p>
                                </div>

                                <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl">
                                    <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-purple-900 mb-3">Compliance</h3>
                                    <p class="text-purple-700 text-sm">Adhere to all applicable laws and educational regulations</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Termination -->
                <section id="termination" class="scroll-mt-8">
                    <div class="bg-gradient-to-r from-red-600 to-red-700 p-1 rounded-3xl">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Termination</h2>
                            </div>
                            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                                Either party may terminate this agreement under certain conditions, with specific procedures and consequences.
                            </p>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Termination by User</h3>
                                    <p class="text-gray-700 mb-4">
                                        You may terminate your account at any time by contacting our support team or using the account deletion feature in your settings.
                                    </p>
                                    <ul class="space-y-2 text-gray-600">
                                        <li>• Immediate account deactivation</li>
                                        <li>• Data retention for 30 days</li>
                                        <li>• Option to export your data</li>
                                        <li>• No refunds for partial billing periods</li>
                                    </ul>
                                </div>

                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Termination by Unish</h3>
                                    <p class="text-gray-700 mb-4">
                                        We may terminate or suspend your account for violations of these terms or illegal activity.
                                    </p>
                                    <ul class="space-y-2 text-gray-600">
                                        <li>• Written notice of violation</li>
                                        <li>• Opportunity to cure the breach</li>
                                        <li>• Immediate suspension for serious violations</li>
                                        <li>• Permanent termination if uncured</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="mt-8 bg-gradient-to-r from-red-50 to-red-100 p-6 rounded-2xl">
                                <h3 class="text-lg font-semibold text-red-900 mb-3">Effect of Termination</h3>
                                <p class="text-red-700">
                                    Upon termination, your right to use the service immediately ceases. We will delete your data within 30 days unless legally required to retain it.
                                    Outstanding payments remain due and payable.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Contact Section -->
            <div class="mt-16 bg-gradient-to-r from-gray-800 to-gray-900 text-white p-8 rounded-3xl">
                <div class="text-center">
                    <h2 class="text-2xl font-bold mb-4">Questions About These Terms?</h2>
                    <p class="text-gray-300 mb-6">
                        Our legal team is available to clarify any aspects of our Terms of Service.
                    </p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 bg-white text-gray-900 font-semibold rounded-xl hover:bg-gray-100 transition duration-300">
                        Contact Legal Team
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>