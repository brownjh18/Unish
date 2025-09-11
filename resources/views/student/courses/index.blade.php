<x-purity-layout>
    <div class="purity-section">
        <div class="flex justify-between items-center mb-6">
            <h1 class="purity-section-title">
                <i class="fas fa-book mr-3"></i>My Courses
            </h1>
        </div>

        @if($courses->count() > 0)
            <div class="purity-grid purity-grid-2">
                @foreach($courses as $course)
                    <div class="purity-card">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        {{ $course->name }}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        <i class="fas fa-building mr-1"></i>{{ $course->schoolClass->name }}
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-500 mb-3">
                                        <i class="fas fa-chalkboard-teacher mr-1"></i>Teacher: {{ $course->teacher->name ?? 'Not assigned' }}
                                    </p>
                                    @if($course->description)
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ Str::limit($course->description, 120) }}
                                        </p>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <div class="purity-icon-box">
                                        <i class="fas fa-graduation-cap text-white text-lg"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-calendar mr-1"></i>Enrolled
                                </div>
                                <a href="{{ route('student.courses.show', $course) }}"
                                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <i class="fas fa-eye mr-2"></i>View Course
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Course Statistics -->
            <div class="purity-card mt-8">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        <i class="fas fa-chart-bar mr-2"></i>Course Overview
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-indigo-600">
                                {{ $courses->count() }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Total Courses</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-600">
                                {{ $courses->whereNotNull('teacher')->count() }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">With Teachers</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">
                                {{ $courses->unique('schoolClass.id')->count() }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Classes</div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="purity-card">
                <div class="p-12 text-center">
                    <i class="fas fa-book text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No Courses Yet</h3>
                    <p class="text-gray-500 dark:text-gray-400">You are not enrolled in any courses at the moment.</p>
                </div>
            </div>
        @endif
    </div>
</x-purity-layout>