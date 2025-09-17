<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">My Exams</h1>
                            <p class="mt-1 text-sm text-gray-600">View and take your scheduled exams</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($exams->count() > 0)
                        <div class="space-y-6">
                            @foreach($exams as $exam)
                                <div class="bg-gray-50 overflow-hidden shadow rounded-lg">
                                    <div class="p-6">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <h3 class="text-lg font-medium text-gray-900">{{ $exam->title }}</h3>
                                                <p class="text-sm text-gray-600">{{ $exam->course->name ?? 'N/A' }}</p>
                                                <p class="mt-2 text-sm text-gray-500">{{ Str::limit($exam->description, 100) }}</p>
                                            </div>
                                            <div class="ml-4 flex-shrink-0">
                                                <div class="text-right">
                                                    <p class="text-sm font-medium text-gray-900">
                                                        Date: {{ $exam->exam_date ? $exam->exam_date->format('M d, Y') : 'No date set' }}
                                                    </p>
                                                    <p class="text-sm text-gray-600">
                                                        Duration: {{ $exam->duration ?? 'N/A' }} mins
                                                    </p>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                        {{ $exam->exam_date && $exam->exam_date->isPast() ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                                        {{ $exam->exam_date && $exam->exam_date->isPast() ? 'Completed' : 'Scheduled' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex justify-between items-center">
                                            <div class="text-sm text-gray-500">
                                                <i class="fas fa-clock mr-1"></i>
                                                Total Marks: {{ $exam->total_marks ?? 'N/A' }}
                                            </div>
                                            <a href="{{ route('student.exams.show', $exam) }}"
                                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold text-sm">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No exams scheduled</h3>
                            <p class="mt-1 text-sm text-gray-500">You don't have any exams scheduled yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>