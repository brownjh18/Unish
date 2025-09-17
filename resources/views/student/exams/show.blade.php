<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $exam->title }}</h1>
                            <p class="mt-1 text-sm text-gray-600">{{ $exam->course->name ?? 'N/A' }}</p>
                        </div>
                        <a href="{{ route('student.exams.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
                            Back to Exams
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Exam Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Exam Details</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Exam Date:</span>
                                    <span class="ml-2 text-sm text-gray-900">
                                        {{ $exam->exam_date ? $exam->exam_date->format('M d, Y \a\t H:i') : 'No date set' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Duration:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $exam->duration ?? 'N/A' }} minutes</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Total Marks:</span>
                                    <span class="ml-2 text-sm text-gray-900">{{ $exam->total_marks ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Status:</span>
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $exam->exam_date && $exam->exam_date->isPast() ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $exam->exam_date && $exam->exam_date->isPast() ? 'Completed' : 'Scheduled' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Your Performance</h3>
                            @php
                                $result = \App\Models\ExamResult::where('exam_id', $exam->id)
                                    ->where('student_id', auth()->id())
                                    ->first();
                            @endphp
                            @if($result)
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-blue-700">Marks Obtained:</span>
                                        <span class="text-lg font-bold text-blue-600">{{ $result->marks_obtained }}/{{ $exam->total_marks }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-blue-700">Percentage:</span>
                                        <span class="text-lg font-bold text-blue-600">
                                            {{ $exam->total_marks > 0 ? round(($result->marks_obtained / $exam->total_marks) * 100, 1) : 0 }}%
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-blue-700">Grade:</span>
                                        <span class="text-lg font-bold text-blue-600">{{ $result->grade ?? 'N/A' }}</span>
                                    </div>
                                    @if($result->remarks)
                                        <div class="pt-3 border-t border-blue-200">
                                            <span class="text-sm font-medium text-blue-700">Remarks:</span>
                                            <p class="text-sm text-blue-600 mt-1">{{ $result->remarks }}</p>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="text-center">
                                    <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <i class="fas fa-clock text-white"></i>
                                    </div>
                                    <p class="text-sm text-blue-600">No results available yet</p>
                                    <p class="text-xs text-blue-500 mt-1">Results will be available after the exam</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Exam Description -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Exam Description</h3>
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <p class="text-gray-700 whitespace-pre-line">{{ $exam->description ?? 'No description provided for this exam.' }}</p>
                        </div>
                    </div>

                    <!-- Exam Instructions -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Exam Instructions</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>Make sure you have a stable internet connection</li>
                                        <li>Find a quiet place to take the exam</li>
                                        <li>You have {{ $exam->duration ?? 'N/A' }} minutes to complete the exam</li>
                                        <li>Once started, the timer cannot be paused</li>
                                        <li>Submit your answers before the time runs out</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Take Exam Button -->
                    @if(!$exam->exam_date || !$exam->exam_date->isPast())
                        <div class="mt-8 text-center">
                            <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg text-lg">
                                <i class="fas fa-play-circle mr-2"></i>Start Exam
                            </button>
                            <p class="text-sm text-gray-600 mt-2">Exam will be available on {{ $exam->exam_date ? $exam->exam_date->format('M d, Y \a\t H:i') : 'scheduled date' }}</p>
                        </div>
                    @else
                        <div class="mt-8 text-center">
                            <div class="bg-gray-100 border border-gray-300 rounded-lg p-6">
                                <i class="fas fa-check-circle text-gray-400 text-4xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900">Exam Completed</h3>
                                <p class="text-sm text-gray-600 mt-1">This exam has already been conducted</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>