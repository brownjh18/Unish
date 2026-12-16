@extends('layouts.auth')

@php
    $currency = strtoupper((string) config('registration.currency', 'UGX'));
    $selectedPlan = old('payment_plan', $tenant->data['payment_plan'] ?? 'starter');
@endphp

@section('title', 'Choose your plan · Unish')

@section('panel-width', 'max-w-3xl')

@section('aside')
    <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-100">
        <span class="h-2 w-2 rounded-full bg-fuchsia-400"></span>
        Step 3 of 3 · Payment plan
    </p>

    <h1 class="font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white xl:text-[3.35rem]">
        Pick the plan that <span class="text-gradient">fits your school.</span>
    </h1>

    <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-300 xl:text-lg">
        Choose a plan for your institution. This is a demo for now — no payment is taken and you can change the plan later.
    </p>

    <ul class="mt-8 space-y-4">
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">School details saved</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">Verification message sent to your school email</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-fuchsia-500/15 text-xs text-fuchsia-300"><i class="fas fa-layer-group"></i></span>
            <span class="text-sm">Choose a demo plan to finish setup</span>
        </li>
    </ul>
@endsection

@section('content')
    <div class="mb-7">
        <p class="inline-flex items-center gap-2 rounded-full bg-fuchsia-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-fuchsia-700 dark:bg-fuchsia-500/15 dark:text-fuchsia-300">
            <i class="fas fa-layer-group"></i> Payment plan
        </p>
        <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Choose a plan for {{ $tenant->school_name }}</h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-neutral-400 sm:text-base">Select a plan below. No payment is collected in this demo.</p>
    </div>

    <!-- Progress -->
    <ol class="mb-7 flex items-center gap-2 text-xs sm:gap-3">
        <li class="flex items-center gap-2 font-semibold text-emerald-600 dark:text-emerald-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white"><i class="fas fa-check"></i></span>
            <span class="hidden sm:inline">School details</span>
        </li>
        <li class="h-px flex-1 bg-emerald-500"></li>
        <li class="flex items-center gap-2 font-semibold text-emerald-600 dark:text-emerald-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white"><i class="fas fa-check"></i></span>
            <span class="hidden sm:inline">Verification</span>
        </li>
        <li class="h-px flex-1 bg-fuchsia-500"></li>
        <li class="flex items-center gap-2 font-semibold text-fuchsia-600 dark:text-fuchsia-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-fuchsia-600 text-[11px] font-bold text-white">3</span>
            <span class="hidden sm:inline">Payment plan</span>
        </li>
    </ol>

        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-indigo-200 bg-indigo-50 px-4 py-3 text-sm text-indigo-800 dark:border-indigo-500/30 dark:bg-indigo-500/10 dark:text-indigo-300">
        <i class="fas fa-credit-card mt-0.5"></i>
        <span><strong>Select a plan to continue.</strong> Free plans finish setup now. Paid plans continue to secure Pesapal checkout.</span>
    </div>

    @error('payment_plan')
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
            <i class="fas fa-circle-exclamation mt-0.5"></i>
            <span>{{ $message }}</span>
        </div>
    @enderror

    <form method="POST" action="{{ route('school.plans.store') }}">
        @csrf

        <div class="grid gap-4 md:grid-cols-3">
            @foreach ($plans as $key => $plan)
                @php
                    $isPopular = ! empty($plan['popular']);
                    $price = (float) ($plan['price'] ?? 0);
                    $period = $plan['period'] ?? 'term';
                    $planCurrency = strtoupper((string) ($plan['currency'] ?? $currency));
                    $isMultiYear = $period === \App\Models\Plan::PERIOD_MULTI_YEAR;
                    $maxYears = max(2, (int) ($plan['max_years'] ?? 5));
                    $priceLabel = $price <= 0
                        ? 'Free'
                        : $planCurrency.' '.number_format($price, $planCurrency === 'UGX' ? 0 : 2);
                    $periodLabel = match($period) {
                        'monthly' => 'month',
                        'annually' => 'year',
                        'multi_year' => 'year',
                        default => $period,
                    };
                    $cardSelected = $isMultiYear
                        ? str_starts_with((string) $selectedPlan, $key.':')
                        : $selectedPlan === $key;
                @endphp
                <div class="relative block">
                    @if (! $isMultiYear)
                        <label class="block cursor-pointer">
                            <input type="radio" name="payment_plan" value="{{ $key }}" class="peer sr-only" @checked($selectedPlan === $key)>
                            <span class="flex h-full flex-col rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition peer-checked:border-fuchsia-500 peer-checked:ring-2 peer-checked:ring-fuchsia-500/20 peer-focus-visible:ring-2 peer-focus-visible:ring-fuchsia-500 dark:border-neutral-800 dark:bg-neutral-900 dark:peer-checked:border-fuchsia-400 {{ $cardSelected ? 'border-fuchsia-500 ring-2 ring-fuchsia-500/20' : '' }}">
                    @else
                        <div class="flex h-full flex-col rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition dark:border-neutral-800 dark:bg-neutral-900 {{ $cardSelected ? 'border-fuchsia-500 ring-2 ring-fuchsia-500/20 dark:border-fuchsia-400' : '' }}">
                    @endif
                        @if ($isPopular)
                            <span class="mb-3 inline-flex w-fit items-center gap-1.5 rounded-full bg-fuchsia-100 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-fuchsia-700 dark:bg-fuchsia-500/15 dark:text-fuchsia-300">
                                <i class="fas fa-star text-[10px]"></i> Most popular
                            </span>
                        @endif

                        <span class="font-display text-lg font-extrabold text-slate-900 dark:text-white">{{ $plan['name'] }}</span>
                        <span class="mt-1 text-xs text-slate-500 dark:text-neutral-400">{{ $plan['tagline'] ?? '' }}</span>

                        <span class="mt-4 flex items-end gap-1.5">
                            <span class="font-display text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $priceLabel }}</span>
                            @if ($price > 0)
                                <span class="pb-1 text-xs font-medium text-slate-500 dark:text-neutral-400">/ {{ $periodLabel }}</span>
                            @endif
                        </span>

                        @if ($isMultiYear && $price > 0)
                            <div class="mt-4 space-y-2">
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500 dark:text-neutral-400">Choose duration</p>
                                @for ($years = 2; $years <= $maxYears; $years++)
                                    @php
                                        $value = $key.':'.$years.'y';
                                        $manual = is_array($plan['year_prices'] ?? null) ? ($plan['year_prices'][$years] ?? $plan['year_prices'][(string)$years] ?? null) : null;
                                        $total = ($manual !== null && $manual !== '') ? (float) $manual : ($price * $years);
                                        $totalLabel = $planCurrency.' '.number_format($total, $planCurrency === 'UGX' ? 0 : 2);
                                    @endphp
                                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm transition has-[:checked]:border-fuchsia-500 has-[:checked]:bg-fuchsia-50 dark:border-neutral-700 dark:has-[:checked]:border-fuchsia-400 dark:has-[:checked]:bg-fuchsia-500/10">
                                        <span class="flex items-center gap-2.5">
                                            <input type="radio" name="payment_plan" value="{{ $value }}" class="h-4 w-4 border-slate-300 text-fuchsia-600 focus:ring-fuchsia-500" @checked($selectedPlan === $value)>
                                            <span class="font-medium text-slate-800 dark:text-neutral-100">{{ $years }} years</span>
                                        </span>
                                        <span class="font-semibold text-slate-900 dark:text-white">{{ $totalLabel }}</span>
                                    </label>
                                @endfor
                            </div>
                        @endif

                        <ul class="mt-4 space-y-2 text-xs text-slate-600 dark:text-neutral-400">
                            @foreach (($plan['features'] ?? []) as $feature)
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check mt-0.5 text-[10px] text-emerald-500"></i>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if (! $isMultiYear)
                            <span class="mt-5 inline-flex items-center gap-2 text-xs font-semibold text-slate-400">
                                <i class="fas fa-circle-check"></i>
                                Select {{ $plan['name'] }}
                            </span>
                        </span>
                        </label>
                        @else
                            <span class="mt-5 inline-flex items-center gap-2 text-xs font-semibold text-slate-400">
                                <i class="fas fa-circle-check"></i>
                                Select a duration for {{ $plan['name'] }}
                            </span>
                        </div>
                        @endif
                </div>
            @endforeach
        </div>

        <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900 sm:p-6">
            <div class="flex items-start gap-3 rounded-2xl bg-slate-50 p-4 dark:bg-neutral-950/50">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300"><i class="fas fa-shield-halved text-xs"></i></span>
                <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-400">
                    After this step, your school enters the <span class="font-semibold text-slate-900 dark:text-white">superadmin review queue</span>. You'll get an email when it is verified.
                </p>
            </div>

            <button type="submit"
                class="group mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:via-violet-500 hover:to-fuchsia-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/30">
                <i class="fas fa-circle-check"></i>
                Finish setup — no payment today
                <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
            </button>

            <p class="mt-4 text-center text-xs text-slate-500 dark:text-neutral-400">
                Your data is saved. You can update the plan later from your school settings.
            </p>
        </div>
    </form>
@endsection
