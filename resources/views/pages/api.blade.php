<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h1 class="ml-2 text-2xl font-medium text-gray-900">API Reference</h1>
                    </div>

                    <p class="mt-6 text-gray-500 leading-relaxed">
                        Integrate with Unish using our comprehensive REST API. Access student data, assignments, grades, and more programmatically.
                    </p>
                </div>

                <div class="p-6 lg:p-8">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <div class="flex">
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">API Access Required</h3>
                                <p class="mt-1 text-sm text-yellow-700">API access is available for Pro and Enterprise plans. Contact our sales team to get started.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Authentication</h2>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <pre class="text-sm text-gray-800"><code>POST /api/login
Content-Type: application/json

{
  "email": "admin@school.com",
  "password": "your_password"
}</code></pre>
                            </div>
                        </div>

                        <div>
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Endpoints</h2>
                            <div class="space-y-4">
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-medium text-gray-900">GET /api/students</h3>
                                    <p class="text-gray-600 mt-1">Retrieve list of students</p>
                                </div>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-medium text-gray-900">GET /api/assignments</h3>
                                    <p class="text-gray-600 mt-1">Retrieve assignments data</p>
                                </div>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-medium text-gray-900">POST /api/grades</h3>
                                    <p class="text-gray-600 mt-1">Submit or update grades</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>