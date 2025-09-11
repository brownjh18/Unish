<x-purity-layout>
    <div class="purity-section">
        <div class="flex justify-between items-center mb-6">
            <h1 class="purity-section-title">
                <i class="fas fa-tasks mr-3"></i>My Assignments
            </h1>
        </div>

        @if($assignments->count() > 0)
            <div class="purity-grid purity-grid-2">
                @foreach($assignments as $assignment)
                    <div class="purity-card">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        {{ $assignment->title }}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        <i class="fas fa-book mr-1"></i>{{ $assignment->course->name }}
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-500 mb-3">
                                        {{ Str::limit($assignment->description, 100) }}
                                    </p>
                                </div>
                                <div class="ml-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($assignment->due_date > now()) bg-green-100 text-green-800
                                        @elseif($assignment->due_date > now()->subDays(1)) bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800 @endif">
                                        @if($assignment->due_date > now())
                                            <i class="fas fa-clock mr-1"></i>Due {{ $assignment->due_date->format('M j') }}
                                        @elseif($assignment->due_date > now()->subDays(1))
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Due Today
                                        @else
                                            <i class="fas fa-times-circle mr-1"></i>Overdue
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-calendar mr-1"></i>Due: {{ $assignment->due_date->format('M j, Y g:i A') }}
                                </div>
                                <a href="{{ route('student.assignments.show', $assignment) }}"
                                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <i class="fas fa-eye mr-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="purity-card">
                <div class="p-12 text-center">
                    <i class="fas fa-tasks text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No Assignments Yet</h3>
                    <p class="text-gray-500 dark:text-gray-400">You don't have any assignments at the moment.</p>
                </div>
            </div>
        @endif
    </div>
</x-purity-layout>