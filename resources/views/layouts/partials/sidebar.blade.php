@php
    $user = auth()->user();
    $role = $user->role ?? 'student';

    $roleMeta = [
        'superadmin' => ['label' => 'Superadmin', 'workspace' => 'Platform control', 'icon' => 'fa-shield-halved'],
        'admin' => ['label' => 'School admin', 'workspace' => 'School workspace', 'icon' => 'fa-school'],
        'teacher' => ['label' => 'Teacher', 'workspace' => 'Teaching workspace', 'icon' => 'fa-chalkboard-user'],
        'student' => ['label' => 'Student', 'workspace' => 'Learning workspace', 'icon' => 'fa-user-graduate'],
    ];
    $meta = $roleMeta[$role] ?? $roleMeta['student'];

    $pendingCount = 0;
    if ($role === 'superadmin') {
        try {
            $pendingCount = \App\Models\Tenant::where('verification_status', 'pending')->count();
        } catch (\Throwable $e) {
            $pendingCount = 0;
        }
    }

    $unreadCount = 0;
    try {
        $unreadCount = $user->unreadNotifications()->count();
    } catch (\Throwable $e) {
        $unreadCount = 0;
    }

    $tenant = $user->tenant ?? null;
    $usesSubjects = $tenant ? $tenant->usesSubjects() : false;
    $courseSingular = $usesSubjects ? 'Subject' : 'Course';
    $coursePlural = $usesSubjects ? 'Subjects' : 'Courses';

    $navSections = [];

    $recycleCount = 0;
    if ($role === 'superadmin') {
        try {
            $recycleCount = \App\Models\RecycleBinEntry::whereNull('restored_at')->count();
        } catch (\Throwable $e) {
            $recycleCount = 0;
        }
    }

    if ($role === 'superadmin') {
        $navSections = [
            'Overview' => [
                ['label' => 'Dashboard', 'route' => 'superadmin.dashboard', 'icon' => 'fa-gauge-high', 'active' => 'superadmin.dashboard'],
                ['label' => 'Analytics', 'route' => 'superadmin.analytics', 'icon' => 'fa-chart-pie', 'active' => 'superadmin.analytics'],
            ],
            'Schools' => [
                ['label' => 'All schools', 'route' => 'superadmin.tenants.index', 'icon' => 'fa-school', 'active' => 'superadmin.tenants.index'],
                ['label' => 'Verification queue', 'route' => 'superadmin.tenants.pending', 'icon' => 'fa-hourglass-half', 'active' => 'superadmin.tenants.pending', 'badge' => $pendingCount],
                ['label' => 'Add school', 'route' => 'superadmin.tenants.create', 'icon' => 'fa-plus', 'active' => 'superadmin.tenants.create'],
                ['label' => 'Recycle bin', 'route' => 'superadmin.recycle-bin.index', 'icon' => 'fa-trash-arrow-up', 'active' => 'superadmin.recycle-bin.*', 'badge' => $recycleCount],
            ],
            'Finance' => [
                ['label' => 'Finance overview', 'route' => 'superadmin.finance.index', 'icon' => 'fa-wallet', 'active' => 'superadmin.finance.index'],
                ['label' => 'School payments', 'route' => 'superadmin.finance.payments', 'icon' => 'fa-receipt', 'active' => 'superadmin.finance.payments'],
                ['label' => 'Registration fees', 'route' => 'superadmin.finance.registrations', 'icon' => 'fa-file-invoice-dollar', 'active' => 'superadmin.finance.registrations'],
                ['label' => 'Plans & pricing', 'route' => 'superadmin.plans.index', 'icon' => 'fa-tags', 'active' => 'superadmin.plans.*'],
            ],
            'Platform' => [
                ['label' => 'All users', 'route' => 'superadmin.users.index', 'icon' => 'fa-users', 'active' => 'superadmin.users.*'],
                ['label' => 'Activity log', 'route' => 'superadmin.activity', 'icon' => 'fa-wave-square', 'active' => 'superadmin.activity'],
                ['label' => 'Library', 'route' => 'superadmin.library.index', 'icon' => 'fa-book-bookmark', 'active' => 'superadmin.library.*'],
                ['label' => 'System settings', 'route' => 'system-settings.index', 'icon' => 'fa-sliders', 'active' => 'system-settings.*'],
            ],
            'Account' => [
                ['label' => 'Profile', 'route' => 'profile.edit', 'icon' => 'fa-user', 'active' => 'profile.*'],
                ['label' => 'Notifications', 'route' => 'notifications.index', 'icon' => 'fa-bell', 'active' => 'notifications.*'],
                ['label' => 'Help & support', 'route' => 'help.index', 'icon' => 'fa-circle-question', 'active' => 'help.*'],
            ],
        ];
    } elseif ($role === 'admin') {
        $navSections = [
            'Overview' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'fa-gauge-high', 'active' => 'admin.dashboard'],
                ['label' => 'Analytics', 'route' => 'admin.analytics', 'icon' => 'fa-chart-pie', 'active' => 'admin.analytics'],
            ],
            'People' => [
                ['label' => 'Users', 'route' => 'admin.users.index', 'icon' => 'fa-users', 'active' => 'admin.users.*'],
                ['label' => 'Add user', 'route' => 'admin.users.create', 'icon' => 'fa-user-plus', 'active' => 'admin.users.create'],
            ],
            'Academics' => [
                ['label' => 'Classes', 'route' => 'admin.classes.index', 'icon' => 'fa-layer-group', 'active' => 'admin.classes.*'],
                ['label' => $coursePlural, 'route' => 'admin.courses.index', 'icon' => 'fa-book-open', 'active' => 'admin.courses.*'],
                ['label' => 'Grading', 'route' => 'admin.grading.index', 'icon' => 'fa-ranking-star', 'active' => 'admin.grading.*'],
                ['label' => 'Timetable', 'route' => 'timetable.index', 'icon' => 'fa-calendar-days', 'active' => 'timetable.*'],
                ['label' => 'Attendance', 'route' => 'attendance.index', 'icon' => 'fa-clipboard-check', 'active' => 'attendance.*'],
            ],
            'Finance' => [
                ['label' => 'Finance overview', 'route' => 'admin.finance.index', 'icon' => 'fa-wallet', 'active' => 'admin.finance.index'],
                ['label' => 'School fees', 'route' => 'admin.finance.fees.index', 'icon' => 'fa-money-check-dollar', 'active' => 'admin.finance.fees.*'],
                ['label' => 'Invoices', 'route' => 'admin.finance.invoices', 'icon' => 'fa-file-invoice', 'active' => 'admin.finance.invoices'],
                ['label' => 'Payments', 'route' => 'admin.finance.payments', 'icon' => 'fa-receipt', 'active' => 'admin.finance.payments'],
                ['label' => 'Finance analytics', 'route' => 'admin.finance.analytics', 'icon' => 'fa-chart-line', 'active' => 'admin.finance.analytics'],
            ],
            'School' => [
                ['label' => 'School profile', 'route' => 'admin.school.edit', 'icon' => 'fa-building-columns', 'active' => 'admin.school.*'],
                ['label' => 'Library', 'route' => 'admin.library.index', 'icon' => 'fa-book-bookmark', 'active' => 'admin.library.*'],
                ['label' => 'Announcements', 'route' => 'admin.announcements.index', 'icon' => 'fa-bullhorn', 'active' => 'admin.announcements.*'],
                ['label' => 'Reports', 'route' => 'admin.reports.index', 'icon' => 'fa-file-export', 'active' => 'admin.reports.*'],
                ['label' => 'Activity logs', 'route' => 'admin.logs.index', 'icon' => 'fa-wave-square', 'active' => 'admin.logs.*'],
            ],
            'Account' => [
                ['label' => 'Profile', 'route' => 'profile.edit', 'icon' => 'fa-user', 'active' => 'profile.*'],
                ['label' => 'Notifications', 'route' => 'notifications.index', 'icon' => 'fa-bell', 'active' => 'notifications.*'],
                ['label' => 'Help & support', 'route' => 'help.index', 'icon' => 'fa-circle-question', 'active' => 'help.*'],
            ],
        ];
    } elseif ($role === 'teacher') {
        $navSections = [
            'Overview' => [
                ['label' => 'Dashboard', 'route' => 'teacher.dashboard', 'icon' => 'fa-gauge-high', 'active' => 'teacher.dashboard'],
            ],
            'Teaching' => [
                ['label' => 'My '.strtolower($coursePlural), 'route' => 'teacher.courses', 'icon' => 'fa-book-open', 'active' => 'teacher.courses'],
                ['label' => 'My classes', 'route' => 'teacher.classes.index', 'icon' => 'fa-layer-group', 'active' => 'teacher.classes.*'],
                ['label' => 'My students', 'route' => 'teacher.students.index', 'icon' => 'fa-user-graduate', 'active' => 'teacher.students.*'],
                ['label' => 'Assignments', 'route' => 'teacher.assignments.index', 'icon' => 'fa-tasks', 'active' => 'teacher.assignments.*'],
                ['label' => 'Exams', 'route' => 'teacher.exams.index', 'icon' => 'fa-file-pen', 'active' => 'teacher.exams.*'],
                ['label' => 'Gradebook', 'route' => 'teacher.gradebook', 'icon' => 'fa-table-list', 'active' => 'teacher.gradebook'],
                ['label' => 'Library', 'route' => 'teacher.resources.index', 'icon' => 'fa-folder-open', 'active' => 'teacher.resources.*'],
            ],
            'School' => [
                ['label' => 'Timetable', 'route' => 'timetable.index', 'icon' => 'fa-calendar-days', 'active' => 'timetable.*'],
                ['label' => 'Attendance', 'route' => 'attendance.index', 'icon' => 'fa-clipboard-check', 'active' => 'attendance.index'],
                ['label' => 'My attendance', 'route' => 'attendance.student', 'icon' => 'fa-user-check', 'active' => 'attendance.student'],
                ['label' => 'Announcements', 'route' => 'announcements.index', 'icon' => 'fa-bullhorn', 'active' => 'announcements.*'],
            ],
            'Account' => [
                ['label' => 'Profile', 'route' => 'profile.edit', 'icon' => 'fa-user', 'active' => 'profile.*'],
                ['label' => 'Notifications', 'route' => 'notifications.index', 'icon' => 'fa-bell', 'active' => 'notifications.*'],
                ['label' => 'Help & support', 'route' => 'help.index', 'icon' => 'fa-circle-question', 'active' => 'help.*'],
            ],
        ];
    } else {
        $navSections = [
            'Overview' => [
                ['label' => 'Dashboard', 'route' => 'student.dashboard', 'icon' => 'fa-gauge-high', 'active' => 'student.dashboard'],
            ],
            'Learning' => [
                ['label' => 'My '.strtolower($coursePlural), 'route' => 'student.courses.index', 'icon' => 'fa-book-open', 'active' => 'student.courses.*|student.subjects.*'],
                ['label' => 'Assignments', 'route' => 'student.assignments.index', 'icon' => 'fa-tasks', 'active' => 'student.assignments.*'],
                ['label' => 'Exams', 'route' => 'student.exams.index', 'icon' => 'fa-file-pen', 'active' => 'student.exams.*'],
                ['label' => 'Grades', 'route' => 'student.grades.index', 'icon' => 'fa-ranking-star', 'active' => 'student.grades.*'],
                ['label' => 'Report card', 'route' => 'student.report-card', 'icon' => 'fa-file-lines', 'active' => 'student.report-card'],
                ['label' => 'Library', 'route' => 'student.library.index', 'icon' => 'fa-book-bookmark', 'active' => 'student.library.*'],
                ['label' => 'Achievements', 'route' => 'student.achievements.index', 'icon' => 'fa-trophy', 'active' => 'student.achievements.*'],
            ],
            'School life' => [
                ['label' => 'Timetable', 'route' => 'timetable.index', 'icon' => 'fa-calendar-days', 'active' => 'timetable.*'],
                ['label' => 'Attendance', 'route' => 'attendance.student', 'icon' => 'fa-clipboard-check', 'active' => 'attendance.student'],
                ['label' => 'Fees', 'route' => 'student.fees.index', 'icon' => 'fa-wallet', 'active' => 'student.fees.*'],
                ['label' => 'Announcements', 'route' => 'announcements.index', 'icon' => 'fa-bullhorn', 'active' => 'announcements.*'],
            ],
            'Account' => [
                ['label' => 'Profile', 'route' => 'profile.edit', 'icon' => 'fa-user', 'active' => 'profile.*'],
                ['label' => 'Notifications', 'route' => 'notifications.index', 'icon' => 'fa-bell', 'active' => 'notifications.*'],
                ['label' => 'Help & support', 'route' => 'help.index', 'icon' => 'fa-circle-question', 'active' => 'help.*'],
            ],
        ];
    }
@endphp

<!-- Mobile backdrop -->
<div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-sm lg:hidden" style="display: none;" @click="sidebarOpen = false"></div>

<aside
    class="role-sidebar sidebar-scroll fixed inset-y-0 left-0 z-50 flex w-72 flex-col overflow-y-auto transition-transform duration-300 ease-out lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <!-- Brand -->
    <div class="flex items-center justify-between px-5 pb-4 pt-5">
        <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15 text-lg text-white ring-1 ring-white/25 backdrop-blur">
                <i class="fas fa-graduation-cap"></i>
            </span>
            <span class="min-w-0">
                <span class="font-display block text-lg font-extrabold tracking-tight text-white">Unish</span>
                <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-white/60">School portal</span>
            </span>
        </a>
        <button type="button" class="rounded-lg p-2 text-white/70 transition hover:bg-white/10 hover:text-white lg:hidden" @click="sidebarOpen = false" aria-label="Close menu">
            <i class="fas fa-xmark"></i>
        </button>
    </div>

    <!-- Workspace pill -->
    <div class="mx-4 mb-5 flex items-center gap-2.5 rounded-xl border border-white/15 bg-white/10 px-3 py-2.5 backdrop-blur">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 text-xs text-white">
            <i class="fas {{ $meta['icon'] }}"></i>
        </span>
        <span class="min-w-0">
            <span class="block truncate text-xs font-bold text-white">{{ $meta['workspace'] }}</span>
            <span class="block truncate text-[10px] font-medium uppercase tracking-[0.12em] text-white/60">{{ $meta['label'] }}</span>
        </span>
        <span class="ml-auto h-2 w-2 rounded-full bg-emerald-300 ring-4 ring-emerald-300/20"></span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 space-y-5 px-3 pb-5">
        @foreach ($navSections as $section => $items)
            <div>
                <p class="mb-1.5 px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-white/45">{{ $section }}</p>
                <div class="space-y-0.5">
                    @foreach ($items as $item)
                        @if (\Illuminate\Support\Facades\Route::has($item['route']))
                            @php
                                $isActive = request()->routeIs($item['active'] ?? $item['route']);
                            @endphp
                            <a href="{{ route($item['route']) }}" class="nav-item {{ $isActive ? 'nav-item-active' : '' }}" @if ($isActive) aria-current="page" @endif>
                                <span class="nav-icon"><i class="fas {{ $item['icon'] }}"></i></span>
                                <span class="truncate">{{ $item['label'] }}</span>
                                @if (! empty($item['badge']))
                                    <span class="ml-auto inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-white px-1.5 py-0.5 text-[10px] font-bold text-slate-900">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <!-- Account -->
    <div class="mt-auto border-t border-white/15 p-3">
        <div class="rounded-2xl bg-white/10 p-3 backdrop-blur">
            <div class="flex items-center gap-2.5">
                <x-ui.avatar :name="$user->name" :url="$user->profile_picture_url" size="md" />
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                    <p class="truncate text-[10px] font-medium text-white/60">{{ $user->email }}</p>
                </div>
            </div>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <a href="{{ route('profile.edit') }}" class="flex items-center justify-center gap-1.5 rounded-lg bg-white/15 px-2 py-2 text-[11px] font-semibold text-white transition hover:bg-white/25">
                    <i class="fas fa-user-pen text-[10px]"></i> Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-white/15 px-2 py-2 text-[11px] font-semibold text-white transition hover:bg-white/25">
                        <i class="fas fa-arrow-right-from-bracket text-[10px]"></i> Sign out
                    </button>
                </form>
            </div>
        </div>
        <p class="mt-3 px-1 text-center text-[10px] font-medium text-white/45">Unish v2 · {{ now()->format('Y') }}</p>
    </div>
</aside>
