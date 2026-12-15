@extends('layouts.auth')

@php
    $schoolEmail = $tenant->email ?: 'your school email';
    $sent = session('verification_email_sent');
    $category = $tenant->school_category ? ucfirst(str_replace('-', ' ', $tenant->school_category)) : null;
@endphp

@section('title', 'Verify your school · Unish')

@section('panel-width', 'max-w-2xl')

@section('aside')
    <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-100">
        <span class="h-2 w-2 rounded-full bg-indigo-400"></span>
        Step 2 of 3 · Verification
    </p>

    <h1 class="font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white xl:text-[3.35rem]">
        One message. Then your <span class="text-gradient">plan.</span>
    </h1>

    <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-300 xl:text-lg">
        We send a verification message to your school email from the Unish team. It confirms your registration and keeps your school in the loop.
    </p>

    <ul class="mt-8 space-y-4">
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">School details and administrator saved</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500/15 text-xs text-indigo-300"><i class="fas fa-envelope-circle-check"></i></span>
            <span class="text-sm">Verification message sent to the school email</span>
        </li>
        <li class="flex items-start gap-3 text-slate-400">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/5 text-xs"><i class="fas fa-layer-group"></i></span>
            <span class="text-sm">Choose a demo plan and finish setting up</span>
        </li>
    </ul>
@endsection

@section('content')
    <div class="mb-7">
        <p class="inline-flex items-center gap-2 rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
            <i class="fas fa-envelope-circle-check"></i> Verification
        </p>
        <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Check your school email</h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 sm:text-base">
            We sent a verification message to <span class="font-semibold text-slate-900 dark:text-white">{{ $schoolEmail }}</span>.
        </p>
    </div>

    <!-- Progress -->
    <ol class="mb-7 flex items-center gap-2 text-xs sm:gap-3">
        <li class="flex items-center gap-2 font-semibold text-emerald-600 dark:text-emerald-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white"><i class="fas fa-check"></i></span>
            <span class="hidden sm:inline">School details</span>
        </li>
        <li class="h-px flex-1 bg-indigo-500"></li>
        <li class="flex items-center gap-2 font-semibold text-indigo-600 dark:text-indigo-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-600 text-[11px] font-bold text-white">2</span>
            <span class="hidden sm:inline">Verification</span>
        </li>
        <li class="h-px flex-1 bg-slate-200 dark:bg-slate-800"></li>
        <li class="flex items-center gap-2 text-slate-500 dark:text-slate-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full border border-slate-300 text-[11px] font-bold dark:border-slate-700">3</span>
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

    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
        <div class="flex items-start gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300">
                <i class="fas fa-envelope-open-text text-lg"></i>
            </span>
            <div class="min-w-0">
                <h3 class="font-display text-lg font-bold text-slate-900 dark:text-white">
                    {{ $sent === false ? 'Verification message not sent' : 'Verification message sent' }}
                </h3>
                <p class="mt-1 break-words text-sm text-slate-600 dark:text-slate-400">
                    Sent to <strong class="text-slate-900 dark:text-white">{{ $schoolEmail }}</strong> from
                    <strong class="text-slate-900 dark:text-white">{{ config('mail.from.address', 'brownjh18@gmail.com') }}</strong>.
                </p>
            </div>
            <span class="ml-auto hidden shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold sm:inline-flex {{ $sent === false ? 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $sent === false ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                {{ $sent === false ? 'Retry needed' : 'Sent' }}
            </span>
        </div>

        <div class="mt-5 rounded-2xl border border-amber-100 bg-amber-50 p-4 text-sm leading-relaxed text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200">
            <i class="fas fa-flask mr-1.5"></i>
            <strong>Demo mode:</strong> email delivery is not live yet. The message is written to the application log for now, and live SMTP can be switched on later without changing this step.
        </div>

        <dl class="mt-5 space-y-3 rounded-2xl bg-slate-50 p-5 dark:bg-slate-950/50">
            <div class="flex items-center justify-between gap-4 text-sm">
                <dt class="text-slate-500 dark:text-slate-400">School</dt>
                <dd class="text-right font-semibold text-slate-900 dark:text-white">{{ $tenant->school_name }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4 text-sm">
                <dt class="text-slate-500 dark:text-slate-400">Workspace</dt>
                <dd class="text-right font-medium text-slate-700 dark:text-slate-300">{{ $tenant->domain ?: '—' }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4 text-sm">
                <dt class="text-slate-500 dark:text-slate-400">Level</dt>
                <dd class="text-right font-medium text-slate-700 dark:text-slate-300">
                    {{ ucfirst($tenant->school_level) }}{{ $category ? ' · '.$category : '' }}
                </dd>
            </div>
            <div class="flex items-center justify-between gap-4 text-sm">
                <dt class="text-slate-500 dark:text-slate-400">Status</dt>
                <dd class="text-right">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        Awaiting superadmin review
                    </span>
                </dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('school.plans.show') }}"
                class="group flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:via-violet-500 hover:to-fuchsia-500">
                Continue to payment plans
                <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
            </a>

            <form method="POST" action="{{ route('school.verification.resend') }}" class="flex-1">
                @csrf
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    <i class="fas fa-rotate-right"></i> Resend message
                </button>
            </form>
        </div>
    </section>

    <p class="mt-5 flex items-center justify-center gap-2 text-xs text-slate-400 dark:text-slate-500">
        <i class="fas fa-shield-halved"></i> Need help? Contact <a href="mailto:brownjh18@gmail.com" class="underline underline-offset-4 hover:text-indigo-600">brownjh18@gmail.com</a>
    </p>
@endsection
