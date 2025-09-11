<x-purity-layout>
    <div class="purity-section">
        <div class="flex justify-between items-center mb-6">
            <h1 class="purity-section-title">
                <i class="fas fa-book mr-3"></i>Library Resources
            </h1>
            <a href="{{ route('teacher.resources.create') }}"
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <i class="fas fa-plus mr-2"></i>Add New Resource
            </a>
        </div>

        @if($resources->count() > 0)
            <div class="purity-grid purity-grid-2">
                @foreach($resources as $resource)
                    <div class="purity-card">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        {{ $resource->title }}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        <i class="fas fa-tag mr-1"></i>{{ $resource->type ?? 'Resource' }}
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-500 mb-3">
                                        {{ Str::limit($resource->description, 100) }}
                                    </p>
                                </div>
                                <div class="ml-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-file mr-1"></i>Available
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-calendar mr-1"></i>Uploaded: {{ $resource->created_at->format('M j, Y') }}
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('teacher.resources.show', $resource) }}"
                                       class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </a>
                                    <a href="{{ route('teacher.resources.edit', $resource) }}"
                                       class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                    <form action="{{ route('teacher.resources.destroy', $resource) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                                onclick="return confirm('Are you sure you want to delete this resource?')">
                                            <i class="fas fa-trash mr-1"></i>Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="purity-card">
                <div class="p-12 text-center">
                    <i class="fas fa-book text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No Resources Yet</h3>
                    <p class="text-gray-500 dark:text-gray-400">You haven't added any resources yet. <a href="{{ route('teacher.resources.create') }}" class="text-indigo-600 hover:text-indigo-500">Add your first resource</a>.</p>
                </div>
            </div>
        @endif
    </div>
</x-purity-layout>