@extends('layouts.auth')

@php
    $schoolEmail = $tenant->email ?: 'your school email';
    $sent = session('verification_email_sent');
    $category = $tenant->school_category ? ucfirst(str_replace('-', ' ', $tenant->school_category)) : null;
    $verified = $tenant->isEmailVerified();
    $platformEmail = config('mail.from.address', 'brownjh18@gmail.com');
@endphp

@section('title', 'Verify your school · Unish')

@section('panel-width', 'max-w-2xl')

@section('aside')
    <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-100">
        <span class="h-2 w-2 rounded-full bg-indigo-400"></span>
        Step 2 of 3 · Verification
    </p>

    <h1 class="font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white xl:text-[3.35rem]">
        One code. Then your <span class="text-gradient">plan.</span>
    </h1>

    <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-300 xl:text-lg">
        We email a 6-digit code to your school address from the Unish platform. Enter it to prove the address belongs to your school.
    </p>

    <ul class="mt-8 space-y-4">
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">School details and administrator saved</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500/15 text-xs text-indigo-300"><i class="fas fa-envelope-circle-check"></i></span>
            <span class="text-sm">{{ $verified ? 'School email confirmed' : 'Verification code sent to the school email' }}</span>
        </li>
        <li class="flex items-start gap-3 {{ $verified ? 'text-slate-200' : 'text-slate-400' }}">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $verified ? 'bg-indigo-500/15 text-xs text-indigo-300' : 'bg-white/5 text-xs' }}"><i class="fas fa-layer-group"></i></span>
            <span class="text-sm">Choose a plan and finish setting up</span>
        </li>
    </ul>
@endsection

@section('content')
    <div class="mb-7">
        <p class="inline-flex items-center gap-2 rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
            <i class="fas fa-envelope-circle-check"></i> Verification
        </p>
        <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
            {{ $verified ? 'Email confirmed' : 'Enter your code' }}
        </h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-neutral-400 sm:text-base">
            @if ($verified)
                <span class="font-semibold text-slate-900 dark:text-white">{{ $schoolEmail }}</span> is confirmed. You can continue with your plan.
            @else
                We sent a 6-digit code to <span class="font-semibold text-slate-900 dark:text-white">{{ $schoolEmail }}</span>
                from <span class="font-semibold text-slate-900 dark:text-white">{{ $platformEmail }}</span>.
            @endif
        </p>
    </div>

    <!-- Progress -->
    <ol class="mb-7 flex items-center gap-2 text-xs sm:gap-3">
        <li class="flex items-center gap-2 font-semibold text-emerald-600 dark:text-emerald-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white"><i class="fas fa-check"></i></span>
            <span class="hidden sm:inline">School details</span>
        </li>
        <li class="h-px flex-1 {{ $verified ? 'bg-emerald-500' : 'bg-indigo-500' }}"></li>
        <li class="flex items-center gap-2 font-semibold text-indigo-600 dark:text-indigo-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full {{ $verified ? 'bg-emerald-500' : 'bg-indigo-600' }} text-[11px] font-bold text-white">
                {!! $verified ? '<i class="fas fa-check"></i>' : '2' !!}
            </span>
            <span class="hidden sm:inline">Verification</span>
        </li>
        <li class="h-px flex-1 bg-slate-200 dark:bg-neutral-800"></li>
        <li class="flex items-center gap-2 text-slate-500 dark:text-neutral-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full border border-slate-300 text-[11px] font-bold dark:border-neutral-700">3</span>
            <span class="hidden sm:inline">Payment plan</span>
        </li>
    </ol>

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
            <i class="fas fa-circle-check mt-0.5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
            <i class="fas fa-circle-exclamation mt-0.5"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
            <i class="fas fa-circle-exclamation mt-0.5"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900 sm:p-7">
        <div class="flex items-start gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $verified ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300' }}">
                <i class="fas {{ $verified ? 'fa-envelope-circle-check' : 'fa-envelope-open-text' }} text-lg"></i>
            </span>
            <div class="min-w-0">
                <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white">
                    {{ $verified ? 'School email verified' : ($sent === false ? 'Code could not be sent' : 'Check your inbox') }}
                </h3>
                <p class="mt-1 break-words text-sm text-slate-600 dark:text-neutral-400">
                    Sent to <strong class="text-slate-900 dark:text-white">{{ $schoolEmail }}</strong> from
                    <strong class="text-slate-900 dark:text-white">{{ $platformEmail }}</strong>.
                </p>
            </div>
        </div>

        @if ($verified)
            <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm leading-relaxed text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-200">
                <i class="fas fa-circle-check mr-1.5"></i>
                Your school email is confirmed. Choose a plan to finish setting up your school.
            </div>
        @else
            {{-- Code entry --}}
            <form method="POST" action="{{ route('school.verification.verify') }}" class="mt-6" autocomplete="off">
                @csrf
                <label for="code" class="block text-sm font-semibold text-slate-700 dark:text-neutral-200">
                    6-digit verification code
                </label>
                <p class="mt-1 text-xs text-slate-500 dark:text-neutral-400">
                    Enter the code exactly as it appears in the email. It expires 30 minutes after it is sent.
                </p>

                <input
                    id="code"
                    name="code"
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    autocomplete="one-time-code"
                    autofocus
                    required
                    value="{{ old('code') }}"
                    placeholder="123456"
                    aria-describedby="code-hint"
                    class="mt-3 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 text-center font-mono text-2xl font-bold tracking-[0.5em] text-slate-900 shadow-sm outline-none transition placeholder:tracking-[0.5em] placeholder:text-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-neutral-700 dark:bg-neutral-950 dark:text-white dark:placeholder:text-neutral-600 sm:text-3xl"
                >
                <p id="code-hint" class="mt-2 flex items-center gap-1.5 text-xs text-slate-400 dark:text-neutral-500">
                    <i class="fas fa-clock"></i> The code is case-free and numeric only.
                </p>

                <button type="submit"
                    class="group mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:via-violet-500 hover:to-fuchsia-500">
                    <i class="fas fa-shield-halved text-xs"></i>
                    Verify school email
                    <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
                </button>
            </form>

            <form method="POST" action="{{ route('school.verification.resend') }}" class="mt-3">
                @csrf
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800">
                    <i class="fas fa-rotate-right"></i> Resend code
                </button>
            </form>
        @endif

        <dl class="mt-6 space-y-3 rounded-2xl bg-slate-50 p-5 dark:bg-neutral-950/50">
            <div class="flex items-center justify-between gap-4 text-sm">
                <dt class="text-slate-500 dark:text-neutral-400">School</dt>
                <dd class="text-right font-semibold text-slate-900 dark:text-white">{{ $tenant->school_name }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4 text-sm">
                <dt class="text-slate-500 dark:text-neutral-400">Workspace</dt>
                <dd class="text-right font-medium text-slate-700 dark:text-neutral-300">{{ $tenant->domain ?: '—' }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4 text-sm">
                <dt class="text-slate-500 dark:text-neutral-400">Level</dt>
                <dd class="text-right font-medium text-slate-700 dark:text-neutral-300">
                    {{ ucfirst($tenant->school_level) }}{{ $category ? ' · '.$category : '' }}
                </dd>
            </div>
            <div class="flex items-center justify-between gap-4 text-sm">
                <dt class="text-slate-500 dark:text-neutral-400">Email status</dt>
                <dd class="text-right">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $verified ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $verified ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        {{ $verified ? 'Confirmed' : 'Awaiting code' }}
                    </span>
                </dd>
            </div>
        </dl>

        @if ($verified)
            <a href="{{ route('school.plans.show') }}"
                class="group mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:via-violet-500 hover:to-fuchsia-500">
                Continue to payment plans
                <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
            </a>
        @endif
    </section>

    <p class="mt-5 flex items-center justify-center gap-2 text-xs text-slate-400 dark:text-neutral-500">
        <i class="fas fa-shield-halved"></i> No code after a few minutes? Check spam, then resend. Need help? Contact
        <a href="mailto:brownjh18@gmail.com" class="underline underline-offset-4 hover:text-indigo-600">brownjh18@gmail.com</a>
    </p>
@endsection
