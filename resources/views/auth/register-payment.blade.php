@extends('layouts.auth')

@php
    $currency = strtoupper((string) ($plan['currency'] ?? config('registration.currency', 'UGX')));
    $fee = (float) ($plan['amount'] ?? config('registration.fee', 0));
    $feeLabel = $currency.' '.number_format($fee, $currency === 'UGX' ? 0 : 2);
    $planName = $plan['name'] ?? 'Subscription plan';
    $planPeriod = $plan['period'] ?? '';
    $planYears = $plan['years'] ?? null;
    $periodLabel = match($planPeriod) {
        'monthly' => 'Monthly',
        'annually' => 'Annually',
        'multi_year' => ($planYears ? $planYears.' years' : 'Multi-year'),
        default => ucfirst(str_replace('_',' ', (string) $planPeriod)),
    };
    $isMock = (bool) config('services.pesapal.mock', false);
    $status = $payment?->status ?? 'unpaid';
@endphp

@section('title', 'Registration payment · Unish')

@section('panel-width', 'max-w-xl')

@section('aside')
    <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-100">
        <span class="relative flex h-2 w-2">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
        </span>
        Step 2 of 3 · Payment
    </p>

    <h1 class="font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white xl:text-[3.35rem]">
        One quick step to <span class="text-gradient">secure your workspace.</span>
    </h1>

    <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-300 xl:text-lg">
        Pay the one-off registration fee through Pesapal. As soon as it is confirmed, your school moves into the verification queue.
    </p>

    <ul class="mt-8 space-y-4">
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">School details and administrator saved</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500/15 text-xs text-indigo-300"><i class="fas fa-credit-card"></i></span>
            <span class="text-sm">Pay securely with Pesapal</span>
        </li>
        <li class="flex items-start gap-3 text-slate-400">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/5 text-xs"><i class="fas fa-shield-halved"></i></span>
            <span class="text-sm">Superadmin verification unlocks the portal</span>
        </li>
    </ul>
@endsection

@section('content')
    <div class="mb-7">
        <p class="inline-flex items-center gap-2 rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
            <i class="fas fa-receipt"></i> Subscription payment
        </p>
        <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Complete your payment</h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-neutral-400 sm:text-base">Your workspace is ready. Finish the Pesapal payment for your selected plan to send it for verification.</p>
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
            <span class="hidden sm:inline">Payment</span>
        </li>
        <li class="h-px flex-1 bg-slate-200 dark:bg-neutral-800"></li>
        <li class="flex items-center gap-2 text-slate-500 dark:text-neutral-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full border border-slate-300 text-[11px] font-bold dark:border-neutral-700">3</span>
            <span class="hidden sm:inline">Verification</span>
        </li>
    </ol>

    @if ($isMock)
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
            <i class="fas fa-flask mt-0.5"></i>
            <span>
                <strong>Pesapal test mode is on.</strong>
                No real money will be charged. Add your Pesapal keys and set <code class="rounded bg-amber-100 px-1 py-0.5 text-xs dark:bg-amber-500/20">PESAPAL_MOCK=false</code> to accept live payments.
            </span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
            <i class="fas fa-circle-exclamation mt-0.5"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
            <i class="fas fa-circle-info mt-0.5"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <section class="rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
        <div class="border-b border-slate-100 px-5 py-5 dark:border-neutral-800 sm:px-7">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">School</p>
                    <h3 class="font-display mt-1 text-xl font-extrabold text-slate-900 dark:text-white">{{ $tenant->school_name }}</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">{{ $tenant->domain ?: 'Workspace domain pending' }}</p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold
                    {{ $status === 'completed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : ($status === 'pending' ? 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' : 'bg-slate-100 text-slate-600 dark:bg-neutral-800 dark:text-neutral-300') }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $status === 'pending' ? 'bg-amber-500' : 'bg-current' }}"></span>
                    {{ ucfirst($status) }}
                </span>
            </div>
        </div>

        <div class="px-5 py-6 sm:px-7">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Amount due</p>
                    <p class="font-display mt-1 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $feeLabel }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Currency</p>
                    <p class="mt-1 text-sm font-bold text-slate-700 dark:text-neutral-300">{{ $currency }}</p>
                </div>
            </div>

            <dl class="mt-6 space-y-3 rounded-2xl bg-slate-50 p-5 text-sm dark:bg-neutral-950/50">
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-slate-500 dark:text-neutral-400">Plan</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">{{ $planName }} ({{ $periodLabel }})</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-slate-500 dark:text-neutral-400">Gateway</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">Pesapal</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-slate-500 dark:text-neutral-400">Next step</dt>
                    <dd class="font-semibold text-slate-900 dark:text-white">Superadmin verification</dd>
                </div>
            </dl>

            @if ($status === 'pending' && $payment)
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                    <i class="fas fa-clock mt-0.5"></i>
                    <span>We are waiting for Pesapal to confirm your last attempt. If you already paid, check the status below.</span>
                </div>
            @elseif ($status === 'failed')
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                    <i class="fas fa-circle-xmark mt-0.5"></i>
                    <span>Your last payment attempt was not completed. You can safely try again.</span>
                </div>
            @endif

            <form method="POST" action="{{ route('school.payment.checkout') }}" class="mt-6">
                @csrf
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
                    <i class="fas fa-lock"></i>
                    {{ $status === 'pending' ? 'Try payment again' : 'Pay '.$feeLabel.' with Pesapal' }}
                </button>
            </form>

            @if ($payment && $payment->tracking_id)
                <form method="GET" action="{{ route('school.payment.refresh') }}" class="mt-3">
                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800">
                        <i class="fas fa-rotate"></i> I have paid — check status
                    </button>
                </form>
            @endif

            <p class="mt-5 flex items-start gap-2 text-xs leading-relaxed text-slate-500 dark:text-neutral-400">
                <i class="fas fa-shield-halved mt-0.5 text-emerald-500"></i>
                <span>Payments are processed by Pesapal. Unish never sees or stores your card or mobile money details.</span>
            </p>
        </div>
    </section>

    <p class="mt-5 flex items-center justify-center gap-2 text-xs text-slate-400 dark:text-neutral-500">
        <i class="fas fa-circle-question"></i> Need help? Contact
        <a href="mailto:brownjh18@gmail.com" class="underline underline-offset-4 hover:text-indigo-600">brownjh18@gmail.com</a>
    </p>
@endsection
