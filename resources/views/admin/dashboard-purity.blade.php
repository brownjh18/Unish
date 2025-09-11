<x-purity-layout>
    <div class="space-y-8">
        <!-- Welcome Section -->
        <div class="purity-card">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="purity-icon-box">
                            <i class="fas fa-graduation-cap text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-semibold purity-text-primary">
                                Welcome back, {{ Auth::user()->name }}!
                            </h1>
                            <p class="purity-text-secondary mt-1">
                                Here's what's happening with your school portal today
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

        <!-- Statistics Cards -->
        <div class="purity-grid purity-grid-4">
            <!-- Total Students -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Total Students</p>
                            <p class="purity-stat-number">{{ $totalStudents ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-users text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-arrow-up mr-1"></i>+12%
                        </span>
                        <span class="text-sm purity-text-muted ml-2">vs last month</span>
                    </div>
                </div>
            </div>

            <!-- Total Teachers -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Total Teachers</p>
                            <p class="purity-stat-number">{{ $totalTeachers ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-user-tie text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-arrow-up mr-1"></i>+5%
                        </span>
                        <span class="text-sm purity-text-muted ml-2">vs last month</span>
                    </div>
                </div>
            </div>

            <!-- Total Classes -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Total Classes</p>
                            <p class="purity-stat-number">{{ $totalClasses ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-building text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-arrow-up mr-1"></i>+8%
                        </span>
                        <span class="text-sm purity-text-muted ml-2">vs last month</span>
                    </div>
                </div>
            </div>

            <!-- Total Courses -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="purity-stat-label">Total Courses</p>
                            <p class="purity-stat-number">{{ $totalCourses ?? 0 }}</p>
                        </div>
                        <div class="purity-icon-box">
                            <i class="fas fa-book text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <span class="purity-percentage-positive">
                            <i class="fas fa-arrow-up mr-1"></i>+15%
                        </span>
                        <span class="text-sm purity-text-muted ml-2">vs last month</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="purity-grid purity-grid-2">
            <!-- User Distribution Chart -->
            <div class="purity-card">
                <div class="p-6 purity-border">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="purity-icon-box">
                                <i class="fas fa-chart-pie text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold purity-text-primary">User Distribution</h3>
                                <p class="text-sm purity-text-secondary">Students vs Teachers ratio</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold purity-text-primary">{{ $totalStudents + $totalTeachers }}</p>
                            <p class="text-sm purity-text-secondary">Total Users</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="h-64 flex items-center justify-center purity-bg-light rounded-lg">
                        <div class="text-center">
                            <div class="purity-icon-box mx-auto mb-4">
                                <i class="fas fa-chart-pie text-white text-lg"></i>
                            </div>
                            <p class="purity-text-secondary font-medium">Interactive Chart</p>
                            <p class="text-sm purity-text-muted mt-1">User distribution visualization</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Overview -->
            <div class="purity-card">
                <div class="p-6 purity-border">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="purity-icon-box">
                                <i class="fas fa-chart-line text-white text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold purity-text-primary">Performance Overview</h3>
                                <p class="text-sm purity-text-secondary">Assignment completion trends</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold purity-text-primary">85%</p>
                            <p class="text-sm purity-text-secondary">Avg Completion</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="h-64 flex items-center justify-center purity-bg-light rounded-lg">
                        <div class="text-center">
                            <div class="purity-icon-box mx-auto mb-4">
                                <i class="fas fa-chart-line text-white text-lg"></i>
                            </div>
                            <p class="purity-text-secondary font-medium">Performance Chart</p>
                            <p class="text-sm purity-text-muted mt-1">Student performance analytics</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="purity-card">
            <div class="p-6 purity-border">
                <div class="flex items-center space-x-3">
                    <div class="purity-icon-box">
                        <i class="fas fa-bolt text-white text-sm"></i>
                    </div>
                    <h3 class="text-xl font-semibold purity-text-primary">Quick Actions</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="purity-grid purity-grid-4">
                    <a href="{{ route('admin.users.create') }}" class="purity-hover">
                        <div class="p-6 purity-bg-light rounded-lg purity-border">
                            <div class="flex items-center space-x-4">
                                <div class="purity-icon-box">
                                    <i class="fas fa-user-plus text-white text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold purity-text-primary">Add User</h4>
                                    <p class="text-sm purity-text-secondary">Create new accounts</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.classes.create') }}" class="purity-hover">
                        <div class="p-6 purity-bg-light rounded-lg purity-border">
                            <div class="flex items-center space-x-4">
                                <div class="purity-icon-box">
                                    <i class="fas fa-building text-white text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold purity-text-primary">Add Class</h4>
                                    <p class="text-sm purity-text-secondary">Create new classes</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.courses.create') }}" class="purity-hover">
                        <div class="p-6 purity-bg-light rounded-lg purity-border">
                            <div class="flex items-center space-x-4">
                                <div class="purity-icon-box">
                                    <i class="fas fa-graduation-cap text-white text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold purity-text-primary">Add Course</h4>
                                    <p class="text-sm purity-text-secondary">Create new courses</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.analytics') }}" class="purity-hover">
                        <div class="p-6 purity-bg-light rounded-lg purity-border">
                            <div class="flex items-center space-x-4">
                                <div class="purity-icon-box">
                                    <i class="fas fa-chart-bar text-white text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold purity-text-primary">View Analytics</h4>
                                    <p class="text-sm purity-text-secondary">Detailed reports</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="purity-card">
            <div class="p-6 purity-border">
                <div class="flex items-center space-x-3">
                    <div class="purity-icon-box">
                        <i class="fas fa-history text-white text-sm"></i>
                    </div>
                    <h3 class="text-xl font-semibold purity-text-primary">Recent Activity</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center space-x-4 p-4 purity-bg-light rounded-lg">
                        <div class="purity-icon-box">
                            <i class="fas fa-user-plus text-white text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium purity-text-primary">New student registered</p>
                            <p class="text-xs purity-text-muted">2 hours ago</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 p-4 purity-bg-light rounded-lg">
                        <div class="purity-icon-box">
                            <i class="fas fa-tasks text-white text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium purity-text-primary">Assignment submitted</p>
                            <p class="text-xs purity-text-muted">4 hours ago</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 p-4 purity-bg-light rounded-lg">
                        <div class="purity-icon-box">
                            <i class="fas fa-graduation-cap text-white text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium purity-text-primary">Course completed</p>
                            <p class="text-xs purity-text-muted">1 day ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-purity-layout>