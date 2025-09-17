<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <h1 class="ml-2 text-2xl font-medium text-gray-900">Documentation</h1>
                    </div>

                    <p class="mt-6 text-gray-500 leading-relaxed">
                        Complete technical documentation for Unish platform integration, API usage, and system administration.
                    </p>
                </div>

                <div class="p-6 lg:p-8">
                    <!-- Quick Navigation -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                        <a href="#getting-started" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg border border-blue-200 transition-colors">
                            <h3 class="font-semibold text-blue-900">Getting Started</h3>
                            <p class="text-sm text-blue-700 mt-1">Platform overview and setup</p>
                        </a>
                        <a href="#api-reference" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg border border-green-200 transition-colors">
                            <h3 class="font-semibold text-green-900">API Reference</h3>
                            <p class="text-sm text-green-700 mt-1">Complete API documentation</p>
                        </a>
                        <a href="#user-guides" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg border border-purple-200 transition-colors">
                            <h3 class="font-semibold text-purple-900">User Guides</h3>
                            <p class="text-sm text-purple-700 mt-1">Step-by-step tutorials</p>
                        </a>
                        <a href="#troubleshooting" class="bg-red-50 hover:bg-red-100 p-4 rounded-lg border border-red-200 transition-colors">
                            <h3 class="font-semibold text-red-900">Troubleshooting</h3>
                            <p class="text-sm text-red-700 mt-1">Common issues and solutions</p>
                        </a>
                    </div>

                    <!-- Documentation Sections -->
                    <div class="space-y-12">
                        <!-- Getting Started -->
                        <section id="getting-started" class="scroll-mt-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">Getting Started</h2>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <div class="space-y-6">
                                    <div class="bg-gray-50 p-6 rounded-lg">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-3">System Requirements</h3>
                                        <ul class="space-y-2 text-gray-700">
                                            <li>• Modern web browser (Chrome, Firefox, Safari, Edge)</li>
                                            <li>• Stable internet connection (minimum 5 Mbps)</li>
                                            <li>• JavaScript enabled</li>
                                            <li>• Cookies and local storage enabled</li>
                                            <li>• Screen resolution 1024x768 or higher</li>
                                        </ul>
                                    </div>

                                    <div class="bg-gray-50 p-6 rounded-lg">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Account Setup</h3>
                                        <ol class="space-y-2 text-gray-700">
                                            <li>1. Visit the Unish registration page</li>
                                            <li>2. Enter your school information</li>
                                            <li>3. Create admin account credentials</li>
                                            <li>4. Verify email address</li>
                                            <li>5. Complete profile setup</li>
                                        </ol>
                                    </div>
                                </div>

                                <div class="space-y-6">
                                    <div class="bg-gray-50 p-6 rounded-lg">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-3">First Login</h3>
                                        <p class="text-gray-700 mb-4">After account creation, you'll receive login credentials via email.</p>
                                        <div class="bg-white p-4 rounded border">
                                            <p class="text-sm text-gray-600 mb-2">Default login URL:</p>
                                            <code class="text-blue-600">https://your-school.unish.com/login</code>
                                        </div>
                                    </div>

                                    <div class="bg-gray-50 p-6 rounded-lg">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Navigation Overview</h3>
                                        <ul class="space-y-2 text-gray-700">
                                            <li>• <strong>Dashboard:</strong> Overview and quick actions</li>
                                            <li>• <strong>Students:</strong> Student management</li>
                                            <li>• <strong>Teachers:</strong> Staff management</li>
                                            <li>• <strong>Courses:</strong> Academic content</li>
                                            <li>• <strong>Reports:</strong> Analytics and insights</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- API Reference -->
                        <section id="api-reference" class="scroll-mt-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">API Reference</h2>

                            <div class="bg-gray-50 p-6 rounded-lg mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Authentication</h3>
                                <p class="text-gray-700 mb-4">All API requests require authentication using Bearer tokens.</p>
                                <div class="bg-white p-4 rounded border">
                                    <pre class="text-sm"><code>Authorization: Bearer your_api_token_here</code></pre>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <h4 class="font-semibold text-gray-900 mb-2">GET /api/students</h4>
                                    <p class="text-gray-600 text-sm mb-3">Retrieve student information</p>
                                    <div class="text-xs text-gray-500">Response: Student object array</div>
                                </div>

                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <h4 class="font-semibold text-gray-900 mb-2">POST /api/students</h4>
                                    <p class="text-gray-600 text-sm mb-3">Create new student record</p>
                                    <div class="text-xs text-gray-500">Body: Student data object</div>
                                </div>

                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <h4 class="font-semibold text-gray-900 mb-2">GET /api/courses</h4>
                                    <p class="text-gray-600 text-sm mb-3">Retrieve course information</p>
                                    <div class="text-xs text-gray-500">Response: Course object array</div>
                                </div>

                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <h4 class="font-semibold text-gray-900 mb-2">GET /api/grades</h4>
                                    <p class="text-gray-600 text-sm mb-3">Retrieve grade information</p>
                                    <div class="text-xs text-gray-500">Response: Grade object array</div>
                                </div>
                            </div>
                        </section>

                        <!-- User Guides -->
                        <section id="user-guides" class="scroll-mt-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">User Guides</h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <div class="flex items-center mb-4">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Student Guide</h4>
                                            <p class="text-sm text-gray-600">Complete guide for students</p>
                                        </div>
                                    </div>
                                    <ul class="space-y-1 text-sm text-gray-600 ml-13">
                                        <li>• Account setup and login</li>
                                        <li>• Viewing courses and assignments</li>
                                        <li>• Submitting work</li>
                                        <li>• Checking grades</li>
                                    </ul>
                                </div>

                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <div class="flex items-center mb-4">
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Teacher Guide</h4>
                                            <p class="text-sm text-gray-600">Complete guide for teachers</p>
                                        </div>
                                    </div>
                                    <ul class="space-y-1 text-sm text-gray-600 ml-13">
                                        <li>• Creating and managing courses</li>
                                        <li>• Assignment creation and grading</li>
                                        <li>• Student progress tracking</li>
                                        <li>• Communication tools</li>
                                    </ul>
                                </div>
                            </div>
                        </section>

                        <!-- Troubleshooting -->
                        <section id="troubleshooting" class="scroll-mt-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">Troubleshooting</h2>

                            <div class="space-y-6">
                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <h4 class="font-semibold text-gray-900 mb-3">Login Issues</h4>
                                    <div class="space-y-3">
                                        <div>
                                            <h5 class="font-medium text-gray-800">Forgot Password</h5>
                                            <p class="text-sm text-gray-600">Use the "Forgot Password" link on the login page to reset your password.</p>
                                        </div>
                                        <div>
                                            <h5 class="font-medium text-gray-800">Account Locked</h5>
                                            <p class="text-sm text-gray-600">Contact your administrator if your account has been locked due to multiple failed login attempts.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <h4 class="font-semibold text-gray-900 mb-3">File Upload Issues</h4>
                                    <div class="space-y-3">
                                        <div>
                                            <h5 class="font-medium text-gray-800">File Size Limits</h5>
                                            <p class="text-sm text-gray-600">Maximum file size is 10MB. Compress large files or contact support for assistance.</p>
                                        </div>
                                        <div>
                                            <h5 class="font-medium text-gray-800">File Types</h5>
                                            <p class="text-sm text-gray-600">Supported formats: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, PNG, GIF, MP4, AVI.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>