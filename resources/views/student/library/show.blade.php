<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $resource->title }}</h1>
                            <p class="mt-1 text-sm text-gray-600">{{ $resource->category }}</p>
                        </div>
                        <a href="{{ route('student.library.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
                            Back to Library
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Resource Preview -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                        <div class="lg:col-span-2">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Resource Preview</h3>

                                @if(str_contains($resource->type, 'image'))
                                    <div class="text-center">
                                        <img src="{{ asset('storage/' . $resource->file_path) }}"
                                             alt="{{ $resource->title }}"
                                             class="max-w-full h-auto rounded-lg shadow-lg mx-auto">
                                    </div>
                                @elseif(str_contains($resource->type, 'video'))
                                    <div class="text-center">
                                        <video controls class="max-w-full h-auto rounded-lg shadow-lg mx-auto">
                                            <source src="{{ asset('storage/' . $resource->file_path) }}" type="{{ $resource->type }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                @elseif(str_contains($resource->type, 'pdf'))
                                    <div class="text-center">
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                                            <i class="fas fa-file-pdf text-4xl text-red-400 mb-4"></i>
                                            <p class="text-red-700 font-medium">PDF Preview</p>
                                            <p class="text-red-600 text-sm">Click download to view the PDF file</p>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center">
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                                            <i class="fas fa-file text-4xl text-blue-400 mb-4"></i>
                                            <p class="text-blue-700 font-medium">File Preview</p>
                                            <p class="text-blue-600 text-sm">Download the file to view its contents</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="space-y-6">
                            <!-- Resource Details -->
                            <div class="bg-blue-50 p-6 rounded-lg">
                                <h3 class="text-lg font-medium text-blue-900 mb-4">Resource Details</h3>
                                <div class="space-y-3">
                                    <div>
                                        <span class="text-sm font-medium text-blue-700">Uploaded by:</span>
                                        <span class="ml-2 text-sm text-blue-900">{{ $resource->uploadedBy->name ?? 'Unknown' }}</span>
                                    </div>
                                    <div>
                                        <span class="text-sm font-medium text-blue-700">Upload date:</span>
                                        <span class="ml-2 text-sm text-blue-900">{{ $resource->created_at->format('M d, Y \a\t H:i') }}</span>
                                    </div>
                                    <div>
                                        <span class="text-sm font-medium text-blue-700">File type:</span>
                                        <span class="ml-2 text-sm text-blue-900">{{ $resource->type }}</span>
                                    </div>
                                    <div>
                                        <span class="text-sm font-medium text-blue-700">Category:</span>
                                        <span class="ml-2 text-sm text-blue-900">{{ $resource->category }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Download Section -->
                            <div class="bg-green-50 p-6 rounded-lg">
                                <h3 class="text-lg font-medium text-green-900 mb-4">Download Resource</h3>
                                <p class="text-sm text-green-700 mb-4">
                                    Click the button below to download this resource to your device.
                                </p>
                                <a href="{{ asset('storage/' . $resource->file_path) }}"
                                   download="{{ $resource->title }}.{{ pathinfo($resource->file_path, PATHINFO_EXTENSION) }}"
                                   class="w-full bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-semibold text-center block transition duration-300">
                                    <i class="fas fa-download mr-2"></i>Download File
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Resource Description -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <p class="text-gray-700 whitespace-pre-line">{{ $resource->description ?? 'No description provided for this resource.' }}</p>
                        </div>
                    </div>

                    <!-- Related Resources -->
                    @if($relatedResources->count() > 0)
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Related Resources</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($relatedResources as $related)
                                    <div class="bg-gray-50 p-4 rounded-lg hover:bg-gray-100 transition-colors duration-300">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <h4 class="text-sm font-medium text-gray-900">{{ Str::limit($related->title, 30) }}</h4>
                                                <p class="text-xs text-gray-600">{{ $related->category }}</p>
                                            </div>
                                            <a href="{{ route('student.library.show', $related) }}"
                                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                View
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>