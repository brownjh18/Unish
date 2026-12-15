<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Support Center</h1>
            <p class="text-lg text-gray-600">Get help with your Unish portal experience</p>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Contact Support -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">Contact Support</h3>
                </div>
                <p class="text-gray-600 mb-4">Get in touch with our support team for personalized assistance.</p>
                <a href="mailto:brownjh18@gmail.com" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Email Support
                </a>
            </div>

            <!-- Documentation -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">Documentation</h3>
                </div>
                <p class="text-gray-600 mb-4">Browse our comprehensive documentation and guides.</p>
                <a href="{{ route('help.index') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    View Docs
                </a>
            </div>

            <!-- FAQ -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">FAQ</h3>
                </div>
                <p class="text-gray-600 mb-4">Find answers to frequently asked questions.</p>
                <a href="{{ route('faq.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    View FAQ
                </a>
            </div>
        </div>

        <!-- Support Categories -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Getting Started -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Getting Started</h3>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mt-0.5">
                            <span class="text-sm font-medium text-blue-600">1</span>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-gray-900">Account Setup</h4>
                            <p class="text-sm text-gray-600">Learn how to set up your account and get started.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mt-0.5">
                            <span class="text-sm font-medium text-blue-600">2</span>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-gray-900">Navigation Guide</h4>
                            <p class="text-sm text-gray-600">Understand the portal layout and navigation.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mt-0.5">
                            <span class="text-sm font-medium text-blue-600">3</span>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-gray-900">First Steps</h4>
                            <p class="text-sm text-gray-600">Complete your profile and explore features.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Troubleshooting -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Troubleshooting</h3>
                <div class="space-y-4">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">Common Issues</h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Login problems</li>
                            <li>• File upload issues</li>
                            <li>• Assignment submission errors</li>
                            <li>• Payment processing problems</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">System Requirements</h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Modern web browser</li>
                            <li>• Stable internet connection</li>
                            <li>• JavaScript enabled</li>
                            <li>• Cookies enabled</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Contact Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Technical Support</h4>
                    <p class="text-gray-600 mb-2">For technical issues and system problems:</p>
                    <p class="text-sm text-gray-600">
                        <strong>Email:</strong> brownjh18@gmail.com<br>
                        <strong>Phone:</strong> +1 (555) 123-4567<br>
                        <strong>Hours:</strong> Mon-Fri 9AM-6PM EST
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">General Inquiries</h4>
                    <p class="text-gray-600 mb-2">For general questions and feedback:</p>
                    <p class="text-sm text-gray-600">
                        <strong>Email:</strong> brownjh18@gmail.com<br>
                        <strong>Phone:</strong> +1 (555) 987-6543<br>
                        <strong>Hours:</strong> Mon-Fri 8AM-8PM EST
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>