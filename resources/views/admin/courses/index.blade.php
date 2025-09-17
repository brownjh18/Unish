<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-black leading-tight">
        {{ $courses->first() ? ucfirst($courses->first()->term) . ' Management' : 'Subject/Course Management' }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-orange-600 via-orange-700 to-orange-800 overflow-hidden shadow-2xl sm:rounded-2xl mb-8 border border-orange-500">
            <div class="p-6 lg:p-8 bg-gradient-to-r from-orange-600/90 to-orange-800/90 backdrop-blur-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-book text-black text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h1 class="text-2xl font-bold text-black">
                                {{ $courses->first() ? ucfirst($courses->first()->term) . ' Management' : 'Subject/Course Management' }}
                            </h1>
                            <p class="mt-2 text-orange-100 leading-relaxed">
                                Manage academic {{ $courses->first() ? $courses->first()->term . 's' : 'subjects/courses' }}, assign teachers, and organize curriculum.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('admin.courses.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-black font-semibold py-3 px-6 rounded-xl shadow-lg transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>Add New {{ $courses->first() ? ucfirst($courses->first()->term) : 'Subject/Course' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Courses Table -->
        <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">All Courses</h3>
                <p class="text-sm text-gray-600 mt-1">Total: {{ $courses->count() }} courses</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $courses->first() ? ucfirst($courses->first()->term) . ' Name' : 'Subject/Course Name' }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teacher</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full flex items-center justify-center">
                                        <i class="fas fa-book text-white text-sm"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $course->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $course->class ? $course->class->name : 'No class assigned' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $course->teacher ? $course->teacher->name : 'No teacher assigned' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                {{ $course->description ?? 'No description' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.courses.edit', $course) }}" class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($courses->isEmpty())
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gradient-to-r from-orange-400 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-book text-white text-xl"></i>
                </div>
                <p class="text-gray-500 font-medium">No {{ $courses->first() ? $courses->first()->term . 's' : 'subjects/courses' }} found</p>
                <p class="text-sm text-gray-400 mt-1">Start by adding your first {{ $courses->first() ? $courses->first()->term : 'subject/course' }}</p>
                <a href="{{ route('admin.courses.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>Add {{ $courses->first() ? ucfirst($courses->first()->term) : 'Subject/Course' }}
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
</x-app-layout>