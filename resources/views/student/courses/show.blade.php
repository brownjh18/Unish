<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
                            <p class="mt-1 text-sm text-gray-600">{{ $course->schoolClass->name ?? 'N/A' }}</p>
                        </div>
                        <a href="{{ route('student.courses.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
                            Back to Courses
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Course Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-blue-500 truncate">
                                            Total Assignments
                                        </dt>
                                        <dd>
                                            <div class="text-lg font-medium text-blue-900">
                                                {{ $course->assignments->count() }}
                                            </div>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>

                        <div class="bg-green-50 p-6 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-green-500 truncate">
                                            Completed
                                        </dt>
                                        <dd>
                                            <div class="text-lg font-medium text-green-900">
                                                {{ $course->assignments->where('submissions.student_id', auth()->id())->whereNotNull('submissions.grade')->count() }}
                                            </div>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>

                        <div class="bg-orange-50 p-6 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-orange-500 truncate">
                                            Pending
                                        </dt>
                                        <dd>
                                            <div class="text-lg font-medium text-orange-900">
                                                {{ $course->assignments->where('due_date', '>', now())->whereDoesntHave('submissions', function($query) { $query->where('student_id', auth()->id()); })->count() }}
                                            </div>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course Description -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Course Description</h3>
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <p class="text-gray-700 whitespace-pre-line">{{ $course->description ?? 'No description provided for this course.' }}</p>
                        </div>
                    </div>

                    <!-- Assignments Section -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Assignments</h3>
                        @if($course->assignments->count() > 0)
                            <div class="space-y-4">
                                @foreach($course->assignments as $assignment)
                                    <div class="bg-gray-50 p-6 rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <h4 class="text-lg font-medium text-gray-900">{{ $assignment->title }}</h4>
                                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($assignment->description, 100) }}</p>
                                                <div class="flex items-center mt-2 text-sm text-gray-500">
                                                    <span class="mr-4">
                                                        <i class="fas fa-calendar mr-1"></i>
                                                        Due: {{ $assignment->due_date ? $assignment->due_date->format('M d, Y') : 'No due date' }}
                                                    </span>
                                                    @php
                                                        $submission = $assignment->submissions->where('student_id', auth()->id())->first();
                                                    @endphp
                                                    @if($submission)
                                                        <span class="text-green-600">
                                                            <i class="fas fa-check-circle mr-1"></i>
                                                            Submitted {{ $submission->submitted_at ? $submission->submitted_at->format('M d') : '' }}
                                                        </span>
                                                    @else
                                                        <span class="text-orange-600">
                                                            <i class="fas fa-clock mr-1"></i>
                                                            Not submitted
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <a href="{{ route('student.assignments.show', $assignment) }}"
                                                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold text-sm">
                                                    View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No assignments</h3>
                                <p class="mt-1 text-sm text-gray-500">This course doesn't have any assignments yet.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Teacher Information -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-blue-900">Course Teacher</h3>
                                <div class="mt-1 text-sm text-blue-700">
                                    <p>{{ $course->teacher->name ?? 'N/A' }}</p>
                                    <p class="text-blue-600">{{ $course->teacher->email ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>