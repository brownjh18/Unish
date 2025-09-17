<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">My Grades</h1>
                            <p class="mt-1 text-sm text-gray-600">Check your academic performance and progress</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Grade Summary -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-blue-500 truncate">
                                            Average Grade
                                        </dt>
                                        <dd>
                                            <div class="text-lg font-medium text-blue-900">
                                                {{ $averageGrade ?? 'N/A' }}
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
                                            Graded Assignments
                                        </dt>
                                        <dd>
                                            <div class="text-lg font-medium text-green-900">
                                                {{ $gradedSubmissions->count() ?? 0 }}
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
                                            Pending Grades
                                        </dt>
                                        <dd>
                                            <div class="text-lg font-medium text-orange-900">
                                                {{ $pendingSubmissions->count() ?? 0 }}
                                            </div>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Grades by Course -->
                    @if($courses->count() > 0)
                        <div class="space-y-6">
                            <h3 class="text-lg font-medium text-gray-900">Grades by Course</h3>
                            @foreach($courses as $course)
                                <div class="bg-gray-50 rounded-lg p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-lg font-medium text-gray-900">{{ $course->name }}</h4>
                                        <span class="text-sm text-gray-600">{{ $course->schoolClass->name ?? 'N/A' }}</span>
                                    </div>

                                    @php
                                        $courseSubmissions = $gradedSubmissions->where('assignment.course_id', $course->id);
                                        $courseAverage = $courseSubmissions->avg('grade');
                                    @endphp

                                    @if($courseSubmissions->count() > 0)
                                        <div class="mb-4">
                                            <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                                                <span>Course Average:</span>
                                                <span class="font-medium">{{ number_format($courseAverage, 1) }}%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $courseAverage }}%"></div>
                                            </div>
                                        </div>

                                        <div class="space-y-3">
                                            @foreach($courseSubmissions as $submission)
                                                <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                                                    <div>
                                                        <h5 class="text-sm font-medium text-gray-900">{{ $submission->assignment->title }}</h5>
                                                        <p class="text-xs text-gray-500">
                                                            Submitted: {{ $submission->submitted_at ? $submission->submitted_at->format('M d, Y') : 'N/A' }}
                                                        </p>
                                                    </div>
                                                    <div class="text-right">
                                                        <div class="text-lg font-bold text-blue-600">{{ $submission->grade }}%</div>
                                                        @if($submission->feedback)
                                                            <div class="text-xs text-gray-500 mt-1 max-w-xs truncate" title="{{ $submission->feedback }}">
                                                                Feedback available
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <p class="text-sm text-gray-500">No graded assignments yet</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No grades available</h3>
                            <p class="mt-1 text-sm text-gray-500">Your grades will appear here once assignments are graded.</p>
                        </div>
                    @endif

                    <!-- Pending Grades Section -->
                    @if($pendingSubmissions->count() > 0)
                        <div class="mt-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Pending Grades</h3>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-clock text-yellow-400 text-lg"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-yellow-800">Waiting for Grades</h4>
                                        <div class="mt-2 text-sm text-yellow-700">
                                            <p>You have {{ $pendingSubmissions->count() }} assignment{{ $pendingSubmissions->count() !== 1 ? 's' : '' }} waiting to be graded by your teacher{{ $pendingSubmissions->count() !== 1 ? 's' : '' }}.</p>
                                        </div>
                                        <div class="mt-3">
                                            <div class="space-y-2">
                                                @foreach($pendingSubmissions->take(3) as $submission)
                                                    <div class="text-sm text-yellow-700">
                                                        • {{ $submission->assignment->title }} ({{ $submission->assignment->course->name }})
                                                    </div>
                                                @endforeach
                                                @if($pendingSubmissions->count() > 3)
                                                    <div class="text-sm text-yellow-700">
                                                        • And {{ $pendingSubmissions->count() - 3 }} more...
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>