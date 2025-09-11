<x-purity-layout>
    <div class="space-y-8">
        <!-- Welcome Section -->
        <div class="purity-card">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="purity-icon-box">
                            <i class="fas fa-user-graduate text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-semibold purity-text-primary">
                                Welcome back, {{ Auth::user()->name }}!
                            </h1>
                            <p class="purity-text-secondary mt-1">
                                Ready to continue your learning journey today?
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
            <!-- Active Courses -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Active Courses</p>
                            <p class="purity-stat-number">{{ $classes->count() ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-book-open text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-arrow-up mr-1"></i>+2
                        </span>
                        <span class="text-sm purity-text-muted ml-2">this semester</span>
                    </div>
                </div>
            </div>

            <!-- Pending Assignments -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Pending Assignments</p>
                            <p class="purity-stat-number">{{ $assignments->where('due_date', '>', now())->count() ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-tasks text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-negative">
                            <i class="fas fa-clock mr-1"></i>3 due soon
                        </span>
                        <span class="text-sm purity-text-muted ml-2">this week</span>
                    </div>
                </div>
            </div>

            <!-- Average Grade -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Average Grade</p>
                            <p class="purity-stat-number">{{ number_format($averageGrade ?? 0, 1) }}%</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-chart-line text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-arrow-up mr-1"></i>+5.2%
                        </span>
                        <span class="text-sm purity-text-muted ml-2">vs last month</span>
                    </div>
                </div>
            </div>

            <!-- Completed Assignments -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Completed</p>
                            <p class="purity-stat-number">{{ $gradedAssignments ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-check-circle text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-trophy mr-1"></i>{{ number_format(($gradedAssignments / max($totalAssignments, 1)) * 100, 1) }}%
                        </span>
                        <span class="text-sm purity-text-muted ml-2">completion rate</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Courses & Upcoming Assignments -->
        <div class="purity-grid purity-grid-2">
            <!-- My Courses -->
            <div class="purity-card">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-book-open text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">My Courses</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Current semester courses</p>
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
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $class->teacher->name ?? 'No teacher assigned' }}</p>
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
                                    <i class="fas fa-book-open text-white text-xl"></i>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No courses enrolled yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Upcoming Assignments -->
            <div class="purity-card">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-tasks text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Upcoming Assignments</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Due in the next 7 days</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $upcomingAssignments->count() ?? 0 }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($upcomingAssignments ?? [] as $assignment)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-red-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-file-alt text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $assignment->title }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $assignment->course->name ?? 'Unknown Course' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $assignment->due_date->format('M j') }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $assignment->due_date->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-check-circle text-white text-xl"></i>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No upcoming assignments</p>
                                <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Great job staying on top of your work!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Notifications -->
        <div class="purity-grid purity-grid-2">
            <!-- Recent Grades -->
            <div class="purity-card">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Grades</h3>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentGrades ?? [] as $grade)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-star text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $grade->assignment->title ?? 'Unknown Assignment' }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $grade->assignment->course->name ?? 'Unknown Course' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-green-600">{{ $grade->grade }}%</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $grade->created_at->format('M j') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-gray-400 to-gray-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-chart-line text-white text-xl"></i>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No grades available yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="purity-card">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-bell text-white"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Notifications</h3>
                        </div>
                        <a href="#" class="text-sm text-purple-600 hover:text-purple-700">View all</a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentNotifications ?? [] as $notification)
                            <div class="flex items-start space-x-3 p-4 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-lg">
                                <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-info text-white text-xs"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $notification->title }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $notification->message }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-bell-slash text-white text-xl"></i>
                                </div>
                                <p class="text-gray-500 dark:text-gray-400">No new notifications</p>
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
                        <i class="fas fa-rocket text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Quick Actions</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="purity-grid purity-grid-3">
                    <a href="#" class="group">
                        <div class="p-6 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-gray-800 dark:to-gray-700 rounded-xl border border-blue-200 dark:border-gray-600 hover:shadow-lg transition-all duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-tasks text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">View Assignments</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Check your pending work</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="group">
                        <div class="p-6 bg-gradient-to-r from-green-50 to-green-100 dark:from-gray-800 dark:to-gray-700 rounded-xl border border-green-200 dark:border-gray-600 hover:shadow-lg transition-all duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-chart-line text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">My Grades</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">View your performance</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="group">
                        <div class="p-6 bg-gradient-to-r from-purple-50 to-purple-100 dark:from-gray-800 dark:to-gray-700 rounded-xl border border-purple-200 dark:border-gray-600 hover:shadow-lg transition-all duration-200">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-book text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">Library</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Access study materials</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-purity-layout>