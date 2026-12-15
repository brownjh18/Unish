@extends('layouts.auth')

@section('title', 'Sign in · Unish')

@section('aside')
    <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-100">
        <span class="relative flex h-2 w-2">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
        </span>
        Secure school portal
    </p>

    <h1 class="font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white xl:text-[3.35rem]">
        Welcome back to your <span class="text-gradient">school workspace.</span>
    </h1>

    <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-300 xl:text-lg">
        One calm place for classes, assignments, attendance, exams and fees — so your whole school can focus on learning.
    </p>

    <ul class="mt-8 space-y-4">
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-user-shield"></i></span>
            <div>
                <p class="text-sm font-semibold text-white">Role-based access</p>
                <p class="text-sm text-slate-400">Admins, teachers and students each see exactly what they need.</p>
            </div>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500/15 text-xs text-indigo-300"><i class="fas fa-lock"></i></span>
            <div>
                <p class="text-sm font-semibold text-white">Isolated by design</p>
                <p class="text-sm text-slate-400">Every school's data lives in its own protected workspace.</p>
            </div>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-fuchsia-500/15 text-xs text-fuchsia-300"><i class="fas fa-bolt"></i></span>
            <div>
                <p class="text-sm font-semibold text-white">Always up to date</p>
                <p class="text-sm text-slate-400">Results, invoices and notices update instantly for everyone.</p>
            </div>
        </li>
    </ul>

    <div class="glass mt-9 rounded-2xl p-5">
        <div class="flex items-center gap-1 text-amber-300">
            <i class="fas fa-star text-xs"></i>
            <i class="fas fa-star text-xs"></i>
            <i class="fas fa-star text-xs"></i>
            <i class="fas fa-star text-xs"></i>
            <i class="fas fa-star text-xs"></i>
        </div>
        <p class="mt-3 text-sm leading-relaxed text-slate-200">
            "Unish replaced four separate systems for us. Our teachers mark attendance in seconds and parents finally get answers without calling the office."
        </p>
        <div class="mt-4 flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-indigo-400 to-fuchsia-500 text-xs font-bold text-white">NA</span>
            <div>
                <p class="text-sm font-semibold text-white">Nadia A.</p>
                <p class="text-xs text-slate-400">School administrator</p>
            </div>
        </div>
    </div>
@endsection

@section('toplinks')
    <a href="{{ route('register') }}" class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800 sm:inline-flex">
        <i class="fas fa-school text-indigo-500"></i> Register school
    </a>
@endsection

@section('content')
    <div class="mb-8">
        <p class="inline-flex items-center gap-2 rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
            <i class="fas fa-right-to-bracket"></i> Welcome back
        </p>
        <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Sign in to Unish</h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-neutral-400 sm:text-base">Enter your email or student/teacher number and password.</p>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-500/30 dark:bg-emerald-500/10">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-600 dark:text-emerald-300"><i class="fas fa-circle-check"></i></span>
                <div class="text-sm">
                    <p class="font-semibold text-emerald-800 dark:text-emerald-200">{{ session('success') }}</p>
                    @if (session('domain') || session('admin_email'))
                        <p class="mt-1 text-emerald-700/80 dark:text-emerald-300/80">
                            @if (session('admin_email')) Sign in as <span class="font-semibold">{{ session('admin_email') }}</span>. @endif
                            @if (session('domain')) Workspace: <span class="font-semibold">{{ session('domain') }}</span>. @endif
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if (session('status'))
        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
            <p class="flex items-center gap-2 font-semibold"><i class="fas fa-circle-exclamation"></i> We couldn't sign you in</p>
            <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-red-600/90 dark:text-red-300/90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Email or student/teacher number</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-id-badge"></i></span>
                <input id="email" name="email" type="text" value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="Email or student/staff number"
                    class="field has-icon {{ $errors->has('email') ? 'field-error' : '' }}">
            </div>
            @error('email')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-neutral-300">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-indigo-600 transition hover:text-indigo-500 dark:text-indigo-400">Forgot password?</a>
                @endif
            </div>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-lock"></i></span>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                    placeholder="Enter your password"
                    class="field has-icon pr-12 {{ $errors->has('password') ? 'field-error' : '' }}">
                <button type="button" data-password-toggle="password" aria-label="Show password"
                    class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-slate-600 dark:hover:text-neutral-200">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            @error('password')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="flex cursor-pointer select-none items-center gap-2.5 text-sm text-slate-600 dark:text-neutral-400">
                <input id="remember_me" name="remember" type="checkbox"
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-neutral-600 dark:bg-neutral-800">
                Keep me signed in
            </label>
        </div>

        <button type="submit"
            class="group flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:via-violet-500 hover:to-fuchsia-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/30">
            <i class="fas fa-right-to-bracket"></i>
            Sign in
            <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
        </button>
    </form>

    <div class="mt-6 flex items-center gap-3">
        <span class="h-px flex-1 bg-slate-200 dark:bg-neutral-800"></span>
        <span class="text-xs font-medium uppercase tracking-wide text-slate-400">New to Unish?</span>
        <span class="h-px flex-1 bg-slate-200 dark:bg-neutral-800"></span>
    </div>

    <a href="{{ route('register') }}"
        class="mt-4 flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 transition hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-500/5 dark:border-neutral-800 dark:bg-neutral-900 dark:hover:border-indigo-500/40">
        <span class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300"><i class="fas fa-school"></i></span>
            <span>
                <span class="block text-sm font-semibold text-slate-900 dark:text-white">Register your school</span>
                <span class="block text-xs text-slate-500 dark:text-neutral-400">Create a workspace for your institution</span>
            </span>
        </span>
        <i class="fas fa-arrow-right text-sm text-slate-400"></i>
    </a>

    <p class="mt-6 flex items-center justify-center gap-2 text-xs text-slate-400 dark:text-neutral-500">
        <i class="fas fa-lock"></i> Your connection to Unish is encrypted.
    </p>
@endsection

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-password-toggle'));
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                var icon = btn.querySelector('i');
                if (icon) icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
            });
        });
    })();
</script>
@endpush
