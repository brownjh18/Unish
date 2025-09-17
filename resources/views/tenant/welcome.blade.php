<x-purity-layout>
    <div class="space-y-8">
        <!-- Welcome Section -->
        <div class="purity-card">
            <div class="p-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="purity-icon-box">
                            <i class="fas fa-graduation-cap text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold purity-text-primary">
                                Welcome to Unish Portal
                            </h1>
                            <p class="purity-text-secondary mt-1">
                                Your comprehensive school management system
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

        <!-- Features Grid -->
        <div class="purity-grid purity-grid-3">
            <!-- Student Portal -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="purity-icon-box">
                            <i class="fas fa-user-graduate text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold purity-text-primary">Student Portal</h3>
                            <p class="text-sm purity-text-secondary">Access courses, assignments, and grades</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            View course materials
                        </div>
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Submit assignments
                        </div>
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Track academic progress
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teacher Portal -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="purity-icon-box">
                            <i class="fas fa-chalkboard-teacher text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold purity-text-primary">Teacher Portal</h3>
                            <p class="text-sm purity-text-secondary">Manage classes and student progress</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Create assignments & exams
                        </div>
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Grade student work
                        </div>
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Track class performance
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Portal -->
            <div class="purity-card purity-hover">
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="purity-icon-box">
                            <i class="fas fa-cog text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold purity-text-primary">Admin Portal</h3>
                            <p class="text-sm purity-text-secondary">Manage school operations</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            User management
                        </div>
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            System configuration
                        </div>
                        <div class="flex items-center text-sm purity-text-secondary">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Analytics & reporting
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
                        <i class="fas fa-rocket text-white text-sm"></i>
                    </div>
                    <h3 class="text-xl font-semibold purity-text-primary">Get Started</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="text-center">
                    <p class="purity-text-secondary mb-6">
                        Ready to access your personalized dashboard? Sign in to get started.
                    </p>
                    <div class="flex justify-center space-x-4">
                        <a href="{{ route('login') }}" class="px-6 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium">
                            <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-3 border border-teal-600 text-teal-600 rounded-lg hover:bg-teal-50 transition-colors font-medium">
                            <i class="fas fa-user-plus mr-2"></i>Register
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-purity-layout>