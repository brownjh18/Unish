<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">My Achievements</h1>
                            <p class="mt-1 text-sm text-gray-600">Track your academic accomplishments and milestones</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($achievements->count() > 0)
                        <!-- Achievement Stats -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-yellow-50 p-6 rounded-lg">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-8 w-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-yellow-500 truncate">
                                                Total Achievements
                                            </dt>
                                            <dd>
                                                <div class="text-lg font-medium text-yellow-900">
                                                    {{ $achievements->count() }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-blue-50 p-6 rounded-lg">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-blue-500 truncate">
                                                This Month
                                            </dt>
                                            <dd>
                                                <div class="text-lg font-medium text-blue-900">
                                                    {{ $achievements->where('created_at', '>=', now()->startOfMonth())->count() }}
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
                                                This Year
                                            </dt>
                                            <dd>
                                                <div class="text-lg font-medium text-green-900">
                                                    {{ $achievements->where('created_at', '>=', now()->startOfYear())->count() }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Achievement Categories -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Achievement Categories</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                @php
                                    $categories = [
                                        'academic' => ['icon' => 'fas fa-graduation-cap', 'color' => 'blue', 'label' => 'Academic Excellence'],
                                        'participation' => ['icon' => 'fas fa-users', 'color' => 'green', 'label' => 'Participation'],
                                        'leadership' => ['icon' => 'fas fa-crown', 'color' => 'yellow', 'label' => 'Leadership'],
                                        'other' => ['icon' => 'fas fa-star', 'color' => 'purple', 'label' => 'Other']
                                    ];
                                @endphp
                                @foreach($categories as $key => $category)
                                    <div class="bg-{{ $category['color'] }}-50 p-4 rounded-lg">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0">
                                                <i class="{{ $category['icon'] }} text-{{ $category['color'] }}-400"></i>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-{{ $category['color'] }}-900">{{ $category['label'] }}</p>
                                                <p class="text-lg font-bold text-{{ $category['color'] }}-600">
                                                    {{ $achievements->where('category', $key)->count() }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Achievement Timeline -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Achievement Timeline</h3>
                            <div class="space-y-6">
                                @foreach($achievements->sortByDesc('created_at') as $achievement)
                                    <div class="bg-gray-50 p-6 rounded-lg">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-trophy text-white"></i>
                                                </div>
                                            </div>
                                            <div class="ml-4 flex-1">
                                                <div class="flex items-center justify-between">
                                                    <h4 class="text-lg font-medium text-gray-900">{{ $achievement->title }}</h4>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ ucfirst($achievement->category ?? 'other') }}
                                                    </span>
                                                </div>
                                                <p class="text-sm text-gray-600 mt-1">{{ $achievement->description }}</p>
                                                <div class="flex items-center mt-2 text-sm text-gray-500">
                                                    <i class="fas fa-calendar mr-1"></i>
                                                    {{ $achievement->created_at->format('M d, Y') }}
                                                    @if($achievement->points)
                                                        <span class="ml-4">
                                                            <i class="fas fa-star mr-1 text-yellow-500"></i>
                                                            {{ $achievement->points }} points
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No achievements yet</h3>
                            <p class="mt-1 text-sm text-gray-500">Your achievements will appear here as you progress in your studies.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>