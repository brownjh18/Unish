@php
    $user = auth()->user();
    $role = $user->role ?? 'student';
    $tenant = $user->tenant ?? null;
    $schoolName = $tenant ? ($tenant->school_name ?? null) : null;
    $schoolEmail = $tenant ? ($tenant->email ?: ($tenant->data['email'] ?? null)) : null;
    $displayName = $role === 'admin' ? ($schoolName ?: $user->name) : $user->name;
    $displayEmail = $role === 'admin' ? ($schoolEmail ?: $user->email) : $user->email;
    $roleLabel = [
        'superadmin' => 'Platform control',
        'admin' => 'School workspace',
        'teacher' => 'Teaching workspace',
        'student' => 'Learning workspace',
    ][$role] ?? 'Workspace';
    $unread = 0;
    try { $unread = $user->unreadNotifications()->count(); } catch (\Throwable $e) { $unread = 0; }
    $studentClasses = collect();
    if ($role === 'student') {
        try { $studentClasses = $user->classes()->select('school_classes.id', 'school_classes.name')->get(); } catch (\Throwable $e) { $studentClasses = collect(); }
    }
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
    <div class="mx-auto flex h-16 max-w-[1600px] items-center gap-3 px-4 sm:px-6 lg:px-8">
        <button type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                @click="sidebarOpen = true" aria-label="Open navigation">
            <i class="fas fa-bars"></i>
        </button>

        <div class="min-w-0 flex-1">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400 dark:text-slate-500">{{ $roleLabel }}</p>
            <h2 class="truncate text-sm font-semibold text-slate-900 dark:text-white sm:text-base">
                @isset($title){{ $title }}@else{{ $displayName }}@endisset
            </h2>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" class="theme-toggle" onclick="window.toggleTheme()" aria-label="Toggle theme" title="Toggle theme">
                <i class="fas fa-moon dark:hidden"></i>
                <i class="fas fa-sun hidden dark:inline"></i>
            </button>

            <a href="{{ route('notifications.index') }}"
               class="relative inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white"
               aria-label="Notifications">
                <i class="fas fa-bell"></i>
                @if ($unread > 0)
                    <span class="absolute -right-1 -top-1 inline-flex min-w-[1.15rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white dark:ring-slate-900">{{ $unread > 99 ? '99+' : $unread }}</span>
                @endif
            </a>

            <div x-data="{ open: false }" class="relative">
                <button type="button" @click="open = !open" @click.outside="open = false"
                        class="flex items-center gap-2 rounded-lg border border-slate-200 py-1.5 pl-1.5 pr-2 hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800 sm:pr-3">
                    <x-ui.avatar :name="$displayName" :url="$user->profile_picture_url" size="md" />
                    @if ($role === 'student' && $studentClasses->isNotEmpty())
                        <span class="inline-flex shrink-0 items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 ring-1 ring-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/20 sm:hidden">{{ $studentClasses->pluck('name')->join(', ') }}</span>
                    @endif
                    <div class="hidden min-w-0 items-center gap-2 text-left sm:flex">
                        <div class="min-w-0">
                            <p class="max-w-[9rem] truncate text-xs font-semibold text-slate-900 dark:text-white">{{ $displayName }}</p>
                            <p class="max-w-[9rem] truncate text-[10px] uppercase tracking-wide text-slate-400">{{ in_array($role,['student','teacher']) && $user->student_number ? $user->student_number : ($role === 'admin' ? 'School admin' : $role) }}</p>
                        </div>
                        @if ($role === 'student' && $studentClasses->isNotEmpty())
                            <span class="inline-flex shrink-0 items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 ring-1 ring-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/20">{{ $studentClasses->pluck('name')->join(', ') }}</span>
                        @endif
                    </div>
                    <i class="fas fa-chevron-down hidden text-[10px] text-slate-400 sm:block"></i>
                </button>

                <div x-show="open" x-transition.origin.top.right x-cloak
                     class="absolute right-0 mt-2 w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg dark:border-slate-700 dark:bg-slate-900">
                    <div class="border-b border-slate-100 px-4 py-3 dark:border-slate-800">
                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $displayName }}</p>
                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $displayEmail }}</p>
                        @if ($role === 'admin' && $user->name && $user->name !== $displayName)
                            <p class="mt-1 truncate text-[11px] text-slate-400">Admin: {{ $user->name }}</p>
                        @endif
                        @if (in_array($role, ['student','teacher']) && $user->student_number)
                            <p class="mt-1 truncate text-[11px] font-semibold text-slate-600 dark:text-slate-300">{{ $role === 'teacher' ? 'Staff No' : 'Student No' }}: {{ $user->student_number }}</p>
                        @endif
                        @if ($role === 'student' && $studentClasses->isNotEmpty())
                            <p class="mt-1 truncate text-[11px] font-medium accent-text">{{ $studentClasses->pluck('name')->join(', ') }}</p>
                        @endif
                    </div>
                    <div class="p-1.5">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"><i class="fas fa-user w-4 text-center text-xs"></i> My profile</a>
                        <a href="{{ route('notifications.preferences.edit') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"><i class="fas fa-sliders w-4 text-center text-xs"></i> Notification settings</a>
                        <a href="{{ route('help.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"><i class="fas fa-circle-question w-4 text-center text-xs"></i> Help &amp; support</a>
                    </div>
                    <div class="border-t border-slate-100 p-1.5 dark:border-slate-800">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10"><i class="fas fa-arrow-right-from-bracket w-4 text-center text-xs"></i> Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
