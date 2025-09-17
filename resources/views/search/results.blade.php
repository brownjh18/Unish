<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 text-white">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Search Results
                </h1>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                    Search results for "<span class="font-semibold text-yellow-300">{{ $query }}</span>"
                </p>
                <div class="mt-6">
                    <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-blue-600 bg-white hover:bg-blue-50 transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Previous Page
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Results -->
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Search Stats -->
            <div class="mb-8">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Search Results</h2>
                            <p class="text-sm text-gray-600 mt-1">
                                Found {{ count($flattenedResults) }} results for "{{ $query }}"
                            </p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <!-- Search Again -->
                            <div class="relative">
                                <input
                                    type="text"
                                    value="{{ $query }}"
                                    placeholder="Search again..."
                                    class="w-64 pl-10 pr-4 py-2 text-sm bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    onkeydown="if(event.key === 'Enter') { window.location.href = '{{ route('search.results') }}?q=' + encodeURIComponent(this.value); }"
                                >
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if(count($flattenedResults) > 0)
                <!-- Results Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">

                    @foreach($flattenedResults as $result)
                        <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3"
                                             style="background-color: {{ $result['color'] === 'blue' ? '#EBF4FF' : ($result['color'] === 'green' ? '#ECFDF5' : ($result['color'] === 'orange' ? '#FFFBEB' : ($result['color'] === 'purple' ? '#F3E8FF' : ($result['color'] === 'red' ? '#FEF2F2' : '#F3F4F6')))) }}">
                                            <i class="{{ $result['icon'] }} text-sm"
                                               style="color: {{ $result['color'] === 'blue' ? '#2563EB' : ($result['color'] === 'green' ? '#16A34A' : ($result['color'] === 'orange' ? '#D97706' : ($result['color'] === 'purple' ? '#9333EA' : ($result['color'] === 'red' ? '#DC2626' : '#6B7280')))) }}"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                                <a href="{{ $result['url'] }}" class="hover:text-blue-600 transition-colors duration-200">
                                                    {{ $result['title'] }}
                                                </a>
                                            </h3>
                                            <p class="text-sm text-gray-600">{{ $result['subtitle'] }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 capitalize">
                                        {{ str_replace('_', ' ', $result['category']) }}
                                    </span>
                                    <a href="{{ $result['url'] }}"
                                       class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 transition-colors duration-200">
                                        View Details
                                        <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Category Breakdown -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Results by Category</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($results as $category => $items)
                            @if(count($items) > 0)
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ count($items) }}</div>
                                    <div class="text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $category) }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

            @else
                <!-- No Results -->
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No results found</h3>
                    <p class="text-gray-600 mb-6">
                        We couldn't find any results for "<span class="font-medium">{{ $query }}</span>".
                        Try adjusting your search terms or check for typos.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ url()->previous() }}"
                           class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Go Back
                        </a>
                        <a href="{{ route('help.index') }}"
                           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-200">
                            <i class="fas fa-question-circle mr-2"></i>
                            Get Help
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <!-- Search Suggestions -->
    @if(count($flattenedResults) > 0)
    <div class="bg-white py-12 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Didn't find what you're looking for?</h3>
                <p class="text-gray-600 mb-6">Try these search suggestions:</p>
                <div class="flex flex-wrap justify-center gap-2">
                    @php
                        $suggestions = ['assignments', 'courses', 'exams', 'users', 'classes', 'resources'];
                        shuffle($suggestions);
                        $suggestions = array_slice($suggestions, 0, 4);
                    @endphp
                    @foreach($suggestions as $suggestion)
                        <a href="{{ route('search.results', ['q' => $suggestion]) }}"
                           class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                            <i class="fas fa-search mr-2"></i>
                            {{ $suggestion }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

</x-app-layout>