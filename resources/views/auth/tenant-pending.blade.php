@extends('layouts.auth')

@php
    $tenant = auth()->user()?->tenant_id ? \App\Models\Tenant::find(auth()->user()->tenant_id) : null;
    $rejected = ($tenant?->verification_status ?? 'pending') === 'rejected';
    $verified = $tenant?->isVerified() ?? false;

    $planKey = $tenant ? ($tenant->data['payment_plan_key'] ?? $tenant->data['payment_plan'] ?? null) : null;
    $plans = \App\Models\Plan::registrationPlans();
    $lookupKey = is_string($planKey) && str_contains($planKey, ':') ? explode(':', $planKey, 2)[0] : $planKey;
    $plan = ($lookupKey && isset($plans[$lookupKey])) ? $plans[$lookupKey] : ($planKey ? (config('registration.plans.'.$lookupKey) ?: null) : null);

    $currency = strtoupper((string) ($tenant?->data['payment_plan_currency'] ?? ($plan['currency'] ?? config('registration.currency', 'UGX'))));
    $price = isset($tenant?->data['payment_plan_amount']) ? (float) $tenant->data['payment_plan_amount'] : (float) ($plan['price'] ?? 0);
    $planYears = isset($tenant?->data['payment_plan_years']) ? (int) $tenant->data['payment_plan_years'] : null;
    $period = (string) ($tenant?->data['payment_plan_period'] ?? ($plan['period'] ?? 'term'));
    $periodLabel = match($period) {
        'monthly' => 'month',
        'annually' => 'year',
        'multi_year' => ($planYears ? $planYears.' years' : 'multi-year'),
        default => $period,
    };
    $planName = (string) ($tenant?->data['payment_plan_name'] ?? ($plan['name'] ?? 'Plan'));
    $planLabel = $planKey
        ? ($price <= 0 ? 'Free' : $currency.' '.number_format($price, $currency === 'UGX' ? 0 : 2).' / '.$periodLabel)
        : null;
    $paymentPending = $tenant && $price > 0 && ! $tenant->hasPaidRegistrationFee() && ($tenant->payment_status !== 'demo');
@endphp

@section('title', 'Verification pending · Unish')

@section('panel-width', 'max-w-lg')

@section('aside')
    <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-100">
        @if ($rejected)
            <span class="h-2 w-2 rounded-full bg-red-400"></span>
            Verification needs attention
        @elseif ($verified)
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
            School verified
        @else
            <span class="relative flex h-2 w-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-amber-400"></span>
            </span>
            Step 3 of 3 · Awaiting review
        @endif
    </p>

    <h1 class="font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white xl:text-[3.35rem]">
        @if ($rejected)
            Let's get your school <span class="text-gradient">back on track.</span>
        @elseif ($verified)
            Your school is <span class="text-gradient">ready to go.</span>
        @else
            Your school is <span class="text-gradient">almost ready.</span>
        @endif
    </h1>

    <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-300 xl:text-lg">
        @if ($rejected)
            Our team could not verify the registration yet. Contact us and we will help you resolve it.
        @elseif ($verified)
            Your school is verified. Sign in to your dashboard and start setting up classes, staff and students.
        @else
            Your details, verification message and plan are in place. Every new institution is reviewed before it goes live, so your workspace stays secure and trusted.
        @endif
    </p>

    <ul class="mt-8 space-y-4">
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">School details saved</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">Verification message sent to the school email</span>
        </li>
        <li class="flex items-start gap-3 {{ $plan ? 'text-slate-200' : 'text-slate-400' }}">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $plan ? 'bg-emerald-500/15 text-emerald-300' : 'bg-white/5 text-xs' }}">
                <i class="fas {{ $plan ? 'fa-check' : 'fa-layer-group' }}"></i>
            </span>
            <span class="text-sm">{{ $plan ? $planName.' plan selected'.($paymentPending ? ' (payment pending)' : '') : 'Choose a payment plan' }}</span>
        </li>
    </ul>
@endsection

@section('content')
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-neutral-800 dark:bg-neutral-900 sm:p-8">
        <div class="flex items-start gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $rejected ? 'bg-red-100 text-red-600 dark:bg-red-500/15 dark:text-red-300' : ($verified ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-100 text-amber-600 dark:bg-amber-500/15 dark:text-amber-300') }}">
                <i class="fas {{ $rejected ? 'fa-circle-exclamation' : ($verified ? 'fa-circle-check' : 'fa-clock') }} text-lg"></i>
            </span>
            <div>
                <h2 class="font-display text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    @if ($rejected)
                        Verification needs attention
                    @elseif ($verified)
                        Your school is verified
                    @else
                        Verification pending
                    @endif
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-neutral-400">
                    @if ($rejected)
                        Our team reviewed your school and could not verify it yet. Contact us and we will help.
                    @elseif ($verified)
                        Everything is active. You can start using your school workspace now.
                    @else
                        Your school is waiting for the superadmin to review and verify it.
                    @endif
                </p>
            </div>
        </div>

        <!-- Progress -->
        <ol class="mt-6 flex items-center gap-2 text-xs sm:gap-3">
            <li class="flex items-center gap-2 font-semibold text-emerald-600 dark:text-emerald-400">
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white"><i class="fas fa-check"></i></span>
                <span class="hidden sm:inline">School details</span>
            </li>
            <li class="h-px flex-1 bg-emerald-500"></li>
            <li class="flex items-center gap-2 font-semibold text-emerald-600 dark:text-emerald-400">
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white"><i class="fas fa-check"></i></span>
                <span class="hidden sm:inline">Verification</span>
            </li>
            <li class="h-px flex-1 {{ $plan ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-neutral-800' }}"></li>
            <li class="flex items-center gap-2 font-semibold {{ $plan ? 'text-emerald-600 dark:text-emerald-400' : 'text-indigo-600 dark:text-indigo-400' }}">
                <span class="flex h-7 w-7 items-center justify-center rounded-full {{ $plan ? 'bg-emerald-500' : 'bg-indigo-600' }} text-[11px] font-bold text-white">
                    {{ $plan ? '✓' : '3' }}
                </span>
                <span class="hidden sm:inline">Payment plan</span>
            </li>
        </ol>

        @if ($tenant)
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
                    <dt class="text-slate-500 dark:text-neutral-400">Plan</dt>
                    <dd class="text-right">
                        @if ($plan)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                                {{ $plan['name'] }} · {{ $planLabel }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600 dark:bg-neutral-700 dark:text-neutral-300">
                                Not selected
                            </span>
                        @endif
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-4 text-sm">
                    <dt class="text-slate-500 dark:text-neutral-400">Verification</dt>
                    <dd class="text-right">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                            {{ $rejected ? 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300' : ($verified ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300') }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $rejected ? 'bg-red-500' : ($verified ? 'bg-emerald-500' : 'bg-amber-500') }}"></span>
                            {{ $verified ? 'Verified' : ($rejected ? 'Rejected' : 'Pending review') }}
                        </span>
                    </dd>
                </div>
            </dl>
        @endif

        @if ($verified)
            <div class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 p-4 text-sm leading-relaxed text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-200">
                <i class="fas fa-circle-check mr-1.5"></i>
                Your school is verified. Open your dashboard to start setting things up.
            </div>
            <a href="{{ route('dashboard') }}"
                class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-emerald-700">
                <i class="fas fa-gauge-high"></i> Open dashboard
            </a>
        @elseif (! $plan)
            <div class="mt-6 rounded-2xl border border-indigo-100 bg-indigo-50 p-4 text-sm leading-relaxed text-indigo-800 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-200">
                <i class="fas fa-circle-info mr-1.5"></i>
                Choose a payment plan to complete your registration.
            </div>
            <a href="{{ route('school.plans.show') }}"
                class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-indigo-700">
                <i class="fas fa-layer-group"></i> Choose a plan
            </a>
        @else
            <div class="mt-6 rounded-2xl border border-indigo-100 bg-indigo-50 p-4 text-sm leading-relaxed text-indigo-800 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-200">
                <i class="fas fa-circle-info mr-1.5"></i>
                While you wait, you can still update your profile or sign out. We'll activate your school as soon as it's verified.
            </div>
        @endif

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('profile.edit') }}"
                class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800">
                <i class="fas fa-user-pen"></i> Edit profile
            </a>
            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                @csrf
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-100">
                    <i class="fas fa-right-from-bracket"></i> Sign out
                </button>
            </form>
        </div>
    </div>

    <p class="mt-5 flex items-center justify-center gap-2 text-xs text-slate-400 dark:text-neutral-500">
        <i class="fas fa-shield-halved"></i> Need help? Contact <a href="mailto:brownjh18@gmail.com" class="underline underline-offset-4 hover:text-indigo-600">brownjh18@gmail.com</a>
    </p>
@endsection
