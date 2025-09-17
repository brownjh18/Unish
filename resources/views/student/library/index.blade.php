<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Library</h1>
                            <p class="mt-1 text-sm text-gray-600">Access study resources and materials</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Search and Filter -->
                    <div class="mb-6">
                        <div class="flex flex-col sm:flex-row gap-4">
                            <div class="flex-1">
                                <input type="text"
                                       placeholder="Search resources..."
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="sm:w-48">
                                <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All Categories</option>
                                    <option value="document">Documents</option>
                                    <option value="video">Videos</option>
                                    <option value="presentation">Presentations</option>
                                    <option value="image">Images</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    @if($resources->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($resources as $resource)
                                <div class="bg-gray-50 overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow duration-300">
                                    <div class="p-6">
                                        <div class="flex items-start justify-between mb-4">
                                            <div class="flex-shrink-0">
                                                @php
                                                    $icon = 'fas fa-file';
                                                    if(str_contains($resource->type, 'pdf')) $icon = 'fas fa-file-pdf';
                                                    elseif(str_contains($resource->type, 'video')) $icon = 'fas fa-video';
                                                    elseif(str_contains($resource->type, 'image')) $icon = 'fas fa-image';
                                                    elseif(str_contains($resource->type, 'word') || str_contains($resource->type, 'document')) $icon = 'fas fa-file-word';
                                                    elseif(str_contains($resource->type, 'presentation') || str_contains($resource->type, 'powerpoint')) $icon = 'fas fa-file-powerpoint';
                                                @endphp
                                                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                                    <i class="{{ $icon }} text-white"></i>
                                                </div>
                                            </div>
                                            <div class="ml-4 flex-1">
                                                <h3 class="text-lg font-medium text-gray-900">{{ $resource->title }}</h3>
                                                <p class="text-sm text-gray-600">{{ $resource->category }}</p>
                                            </div>
                                        </div>

                                        <p class="text-sm text-gray-600 mb-4">{{ Str::limit($resource->description, 100) }}</p>

                                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                            <span>
                                                <i class="fas fa-user mr-1"></i>
                                                {{ $resource->uploadedBy->name ?? 'Unknown' }}
                                            </span>
                                            <span>
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ $resource->created_at->format('M d, Y') }}
                                            </span>
                                        </div>

                                        <div class="flex space-x-2">
                                            <a href="{{ route('student.library.show', $resource) }}"
                                               class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-semibold text-center text-sm transition duration-300">
                                                View Details
                                            </a>
                                            <a href="{{ asset('storage/' . $resource->file_path) }}"
                                               target="_blank"
                                               class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg font-semibold text-sm transition duration-300">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($resources->hasPages())
                            <div class="mt-8">
                                {{ $resources->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No resources available</h3>
                            <p class="mt-1 text-sm text-gray-500">Study resources will appear here when uploaded by teachers.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>