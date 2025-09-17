<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $assignment->title }}</h1>
                            <p class="mt-1 text-sm text-gray-600">{{ $assignment->course->name ?? 'N/A' }}</p>
                        </div>
                        <a href="{{ route('student.assignments.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
                            Back to Assignments
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Assignment Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Assignment Details</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Due Date:</span>
                                    <span class="ml-2 text-sm text-gray-900">
                                        {{ $assignment->due_date ? $assignment->due_date->format('M d, Y \a\t H:i') : 'No due date' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Status:</span>
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $assignment->due_date && $assignment->due_date->isPast() ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $assignment->due_date && $assignment->due_date->isPast() ? 'Overdue' : 'Active' }}
                                    </span>
                                </div>
                                @if($assignment->file_path)
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Attachment:</span>
                                        <a href="{{ asset('storage/' . $assignment->file_path) }}"
                                           target="_blank"
                                           class="ml-2 text-sm text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-download mr-1"></i>Download
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Submission Status</h3>
                            @if($submission)
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                                <i class="fas fa-check text-white text-sm"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">Submitted</p>
                                            <p class="text-sm text-gray-500">
                                                {{ $submission->submitted_at ? $submission->submitted_at->format('M d, Y \a\t H:i') : 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                    @if($submission->grade)
                                        <div class="pt-3 border-t border-blue-200">
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-medium text-gray-900">Grade:</span>
                                                <span class="text-lg font-bold text-blue-600">{{ $submission->grade }}%</span>
                                            </div>
                                            @if($submission->feedback)
                                                <div class="mt-2">
                                                    <span class="text-sm font-medium text-gray-900">Feedback:</span>
                                                    <p class="text-sm text-gray-600 mt-1">{{ $submission->feedback }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="pt-3 border-t border-blue-200">
                                            <span class="text-sm text-gray-600">Waiting for grade</span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="text-center">
                                    <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <i class="fas fa-clock text-white"></i>
                                    </div>
                                    <p class="text-sm text-gray-600">Not submitted yet</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Assignment Description -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <p class="text-gray-700 whitespace-pre-line">{{ $assignment->description ?? 'No description provided.' }}</p>
                        </div>
                    </div>

                    <!-- Submission Section -->
                    @if(!$submission && (!$assignment->due_date || !$assignment->due_date->isPast()))
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">Submit Your Assignment</h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>You haven't submitted this assignment yet. Please submit it before the due date.</p>
                                    </div>
                                    <div class="mt-4">
                                        <div class="-mx-2 -my-1.5 flex">
                                            <form method="POST" action="{{ route('student.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="flex-1">
                                                @csrf
                                                <div class="flex items-center space-x-3">
                                                    <input type="file" name="file" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png"
                                                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold text-sm">
                                                        Submit
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($submission)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800">Assignment Submitted</h3>
                                    <div class="mt-2 text-sm text-green-700">
                                        <p>Your assignment has been submitted successfully.</p>
                                        @if($submission->file_path)
                                            <p class="mt-1">
                                                <a href="{{ asset('storage/' . $submission->file_path) }}"
                                                   target="_blank"
                                                   class="text-green-600 hover:text-green-800 underline">
                                                    <i class="fas fa-download mr-1"></i>View your submission
                                                </a>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($assignment->due_date && $assignment->due_date->isPast())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-times-circle text-red-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Assignment Overdue</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <p>The due date for this assignment has passed. Please contact your teacher for late submission options.</p>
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