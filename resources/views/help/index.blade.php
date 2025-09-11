<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Help & Documentation</h1>
            <p class="text-lg text-gray-600">Comprehensive guides and documentation for Unish portal</p>
        </div>

        <!-- Quick Search -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" placeholder="Search documentation..." class="flex-1 border-0 focus:ring-0 text-lg">
                <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    Search
                </button>
            </div>
        </div>

        <!-- Documentation Categories -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Getting Started -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">Getting Started</h3>
                </div>
                <p class="text-gray-600 mb-4">Learn the basics of using the Unish portal.</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Account Setup Guide</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Navigation Overview</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Profile Configuration</a></li>
                </ul>
            </div>

            <!-- For Students -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">For Students</h3>
                </div>
                <p class="text-gray-600 mb-4">Student-specific guides and tutorials.</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Submitting Assignments</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Taking Exams Online</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Viewing Grades</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Accessing Library</a></li>
                </ul>
            </div>

            <!-- For Teachers -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">For Teachers</h3>
                </div>
                <p class="text-gray-600 mb-4">Teacher guides for managing classes and content.</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Creating Assignments</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Managing Exams</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Grading Submissions</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Class Management</a></li>
                </ul>
            </div>

            <!-- For Admins -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-orange-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">For Admins</h3>
                </div>
                <p class="text-gray-600 mb-4">Administrative guides and system management.</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• User Management</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• System Configuration</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Financial Management</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Analytics & Reporting</a></li>
                </ul>
            </div>

            <!-- Technical Guides -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-red-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">Technical Guides</h3>
                </div>
                <p class="text-gray-600 mb-4">Technical documentation and troubleshooting.</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• API Documentation</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• File Upload Guide</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Troubleshooting</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• System Requirements</a></li>
                </ul>
            </div>

            <!-- Best Practices -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="bg-indigo-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="ml-4 text-lg font-semibold text-gray-900">Best Practices</h3>
                </div>
                <p class="text-gray-600 mb-4">Tips and best practices for optimal usage.</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Security Guidelines</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Performance Tips</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Data Management</a></li>
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">• Accessibility</a></li>
                </ul>
            </div>
        </div>

        <!-- Popular Articles -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Popular Articles</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border-l-4 border-blue-500 pl-4">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">How to Submit Assignments</h4>
                    <p class="text-gray-600 mb-3">Step-by-step guide for students to submit assignments through the portal.</p>
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Read more →</a>
                </div>
                <div class="border-l-4 border-green-500 pl-4">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Creating Effective Assignments</h4>
                    <p class="text-gray-600 mb-3">Best practices for teachers when creating and managing assignments.</p>
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Read more →</a>
                </div>
                <div class="border-l-4 border-purple-500 pl-4">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Understanding Your Grades</h4>
                    <p class="text-gray-600 mb-3">How to interpret grades, view progress, and understand grading scales.</p>
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Read more →</a>
                </div>
                <div class="border-l-4 border-orange-500 pl-4">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Managing Class Schedules</h4>
                    <p class="text-gray-600 mb-3">Guide for teachers on creating and managing class timetables.</p>
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Read more →</a>
                </div>
            </div>
        </div>

        <!-- Video Tutorials -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Video Tutorials</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="bg-gray-200 w-full h-32 rounded-lg mb-3 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l.707.707A1 1 0 0012.414 11H13m-3 3a1 1 0 100 2 1 1 0 000-2m4 0a1 1 0 100 2 1 1 0 000-2m4 0a1 1 0 100 2 1 1 0 000-2"></path>
                        </svg>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">Getting Started</h4>
                    <p class="text-sm text-gray-600">5-minute overview of the portal</p>
                </div>
                <div class="text-center">
                    <div class="bg-gray-200 w-full h-32 rounded-lg mb-3 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l.707.707A1 1 0 0012.414 11H13m-3 3a1 1 0 100 2 1 1 0 000-2m4 0a1 1 0 100 2 1 1 0 000-2m4 0a1 1 0 100 2 1 1 0 000-2"></path>
                        </svg>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">Assignment Submission</h4>
                    <p class="text-sm text-gray-600">How to submit assignments</p>
                </div>
                <div class="text-center">
                    <div class="bg-gray-200 w-full h-32 rounded-lg mb-3 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a1 1 0 01.707.293l.707.707A1 1 0 0012.414 11H13m-3 3a1 1 0 100 2 1 1 0 000-2m4 0a1 1 0 100 2 1 1 0 000-2m4 0a1 1 0 100 2 1 1 0 000-2"></path>
                        </svg>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">Grade Management</h4>
                    <p class="text-sm text-gray-600">Understanding grades and progress</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>