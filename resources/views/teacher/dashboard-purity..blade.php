<x-purity-layout>
    <div class="space-y-8">
        <!-- Welcome Section -->
        <div class="purity-card">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="purity-icon-box">
                            <i class="fas fa-chalkboard-teacher text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-semibold purity-text-primary">
                                Welcome back, {{ Auth::user()->name }}!
                            </h1>
                            <p class="purity-text-secondary mt-1">
                                Ready to inspire and educate your students today?
                            </p>
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <div class="flex items-center space-x-2 text-sm purity-text-muted">
                            <i class="fas fa-calendar-alt"></i>
                            <span>{{ now()->format('l, F j, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="purity-grid purity-grid-4">
            <!-- Total Classes -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">My Classes</p>
                            <p class="purity-stat-number">{{ $classes->count() ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-building text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-users mr-1"></i>{{ $totalStudents ?? 0 }} students
                        </span>
                        <span class="text-sm purity-text-muted ml-2">total enrolled</span>
                    </div>
                </div>
            </div>

            <!-- Active Courses -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Active Courses</p>
                            <p class="purity-stat-number">{{ $courses->count() ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-book-open text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-arrow-up mr-1"></i>+3
                        </span>
                        <span class="text-sm purity-text-muted ml-2">this semester</span>
                    </div>
                </div>
            </div>

            <!-- Pending Grades -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Pending Grades</p>
                            <p class="purity-stat-number">{{ $pendingGrades ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-clipboard-list text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-negative">
                            <i class="fas fa-clock mr-1"></i>Needs attention
                        </span>
                        <span class="text-sm purity-text-muted ml-2">awaiting review</span>
                    </div>
                </div>
            </div>

            <!-- Total Assignments -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Assignments</p>
                            <p class="purity-stat-number">{{ $totalAssignments ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-tasks text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-check-circle mr-1"></i>{{ $totalExams ?? 0 }} exams
                        </span>
                        <span class="text-sm purity-text-muted ml-2">created this term</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Classes & Recent Submissions -->
        <div class="purity-grid purity-grid-2">
            <!-- My Classes -->
            <div class="purity-card">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">My Classes</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Classes I'm teaching</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $classes->count() }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Active</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($classes ?? [] as $class)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-building text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $class->name }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $class->students()->count() }} students enrolled</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">
                                        Active
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-gray-400 to-gray-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-building text-white text-xl"></i>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No classes assigned yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Submissions -->
            <div class="purity-card">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-file-upload text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Submissions</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Latest student work</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $recentSubmissions->count() ?? 0 }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">This week</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentSubmissions ?? [] as $submission)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-red-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-file-alt text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $submission->assignment->title ?? 'Unknown Assignment' }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">by {{ $submission->student->name ?? 'Unknown Student' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $submission->created_at->format('M j') }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $submission->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-orange-400 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-file-upload text-white text-xl"></i>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No recent submissions</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Exams & Class Performance -->
        <div class="purity-grid purity-grid-2">
            <!-- Upcoming Exams -->
            <div class="purity-card">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-check text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Upcoming Exams</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Scheduled assessments</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $upcomingExams->count() ?? 0 }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">This week</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($upcomingExams ?? [] as $exam)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-file-alt text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $exam->title }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $exam->course->name ?? 'Unknown Course' }} • {{ $exam->duration }} min</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $exam->exam_date->format('M j') }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $exam->exam_date->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-calendar-check text-white text-xl"></i>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No upcoming exams</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Class Performance Overview -->
            <div class="purity-card">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-bar text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Class Performance</h3>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($classPerformance ?? [] as $performance)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-building text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $performance['class']->name }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $performance['student_count'] }} students</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-green-600">{{ number_format($performance['average_grade'] ?? 0, 1) }}%</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Avg Grade</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-chart-bar text-white text-xl"></i>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No performance data yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="purity-card">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-tools text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Teaching Tools</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="purity-grid purity-grid-4">
                    <a href="#" class="group">
                        <div class="p-6 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-gray-800 dark:to-gray-700 rounded-xl border border-blue-200 dark:border-gray-600 hover:shadow-lg transition-all duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-plus text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Create Assignment</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Add new assignments</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="group">
                        <div class="p-6 bg-gradient-to-r from-green-50 to-green-100 dark:from-gray-800 dark:to-gray-700 rounded-xl border border-green-200 dark:border-gray-600 hover:shadow-lg transition-all duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-file-alt text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Create Exam</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Schedule assessments</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="group">
                        <div class="p-6 bg-gradient-to-r from-orange-50 to-orange-100 dark:from-gray-800 dark:to-gray-700 rounded-xl border border-orange-200 dark:border-gray-600 hover:shadow-lg transition-all duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-chart-line text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Grade Submissions</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Review student work</p>
                                </div>
                            </div>
                        </a>

                    <a href="#" class="group">
                        <div class="p-6 bg-gradient-to-r from-purple-50 to-purple-100 dark:from-gray-800 dark:to-gray-700 rounded-xl border border-purple-200 dark:border-gray-600 hover:shadow-lg transition-all duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-upload text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Upload Resources</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Share study materials</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="purity-card">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-r from-teal-500 to-teal-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-history text-white"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-tasks text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">New assignment created</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Mathematics Quiz • 2 hours ago</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                        <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Assignment graded</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Sarah Johnson • 4 hours ago</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-upload text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Resource uploaded</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Study Guide PDF • 1 day ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-purity-layout>