<x-purity-layout>
    <div class="purity-section">
        <div class="flex justify-between items-center mb-6">
            <h1 class="purity-section-title">
                <i class="fas fa-chart-line mr-3"></i>My Grades
            </h1>
        </div>

        @if($submissions->count() > 0)
            <div class="purity-grid purity-grid-2">
                @foreach($submissions as $submission)
                    <div class="purity-card">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        {{ $submission->assignment->title }}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        <i class="fas fa-book mr-1"></i>{{ $submission->assignment->course->name }}
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-500 mb-3">
                                        Submitted: {{ $submission->submitted_at ? $submission->submitted_at->format('M j, Y g:i A') : 'N/A' }}
                                    </p>
                                </div>
                                <div class="ml-4">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold
                                            @if($submission->grade >= 90) text-green-600
                                            @elseif($submission->grade >= 80) text-blue-600
                                            @elseif($submission->grade >= 70) text-yellow-600
                                            @elseif($submission->grade >= 60) text-orange-600
                                            @else text-red-600 @endif">
                                            {{ $submission->grade }}%
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            @if($submission->grade >= 90) Excellent
                                            @elseif($submission->grade >= 80) Good
                                            @elseif($submission->grade >= 70) Satisfactory
                                            @elseif($submission->grade >= 60) Needs Improvement
                                            @else Failing @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($submission->feedback)
                                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg mb-4">
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2">
                                        <i class="fas fa-comment mr-1"></i>Teacher Feedback
                                    </h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ $submission->feedback }}
                                    </p>
                                </div>
                            @endif

                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-calendar mr-1"></i>Graded: {{ $submission->graded_at ? $submission->graded_at->format('M j, Y') : 'N/A' }}
                                </div>
                                <a href="{{ route('student.assignments.show', $submission->assignment) }}"
                                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <i class="fas fa-eye mr-2"></i>View Assignment
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Grade Summary -->
            <div class="purity-card mt-8">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        <i class="fas fa-chart-bar mr-2"></i>Grade Summary
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-indigo-600">
                                {{ number_format($submissions->avg('grade'), 1) }}%
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Average Grade</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-600">
                                {{ $submissions->where('grade', '>=', 90)->count() }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">A Grades (90%+)</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">
                                {{ $submissions->count() }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Total Graded</div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="purity-card">
                <div class="p-12 text-center">
                    <i class="fas fa-chart-line text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No Grades Yet</h3>
                    <p class="text-gray-500 dark:text-gray-400">You don't have any graded assignments at the moment.</p>
                </div>
            </div>
        @endif
    </div>
</x-purity-layout>