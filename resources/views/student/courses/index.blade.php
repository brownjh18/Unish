<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">My Courses</h1>
                            <p class="mt-1 text-sm text-gray-600">Access your course materials and content</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($courses->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($courses as $course)
                                <div class="bg-gray-50 overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow duration-300">
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex-shrink-0">
                                                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-book text-white"></i>
                                                </div>
                                            </div>
                                            <div class="ml-4 flex-1">
                                                <h3 class="text-lg font-medium text-gray-900">{{ $course->name }}</h3>
                                                <p class="text-sm text-gray-600">{{ $course->schoolClass->name ?? 'N/A' }}</p>
                                            </div>
                                        </div>

                                        <p class="text-sm text-gray-600 mb-4">{{ Str::limit($course->description, 100) }}</p>

                                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                            <span>
                                                <i class="fas fa-tasks mr-1"></i>
                                                {{ $course->assignments->count() }} Assignment{{ $course->assignments->count() !== 1 ? 's' : '' }}
                                            </span>
                                            <span>
                                                <i class="fas fa-file-alt mr-1"></i>
                                                {{ $course->assignments->where('due_date', '>', now())->count() }} Pending
                                            </span>
                                        </div>

                                        <a href="{{ route('student.courses.show', $course) }}"
                                           class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-semibold text-center block transition duration-300">
                                            View Course
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No courses enrolled</h3>
                            <p class="mt-1 text-sm text-gray-500">You are not enrolled in any courses yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>