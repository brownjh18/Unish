<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SchoolVerificationMail;
use App\Models\Domain;
use App\Models\RegistrationPayment;
use App\Models\SchoolClass;
use App\Models\Tenant;
use App\Models\User;
use App\Services\PesapalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SchoolRegistrationController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register-school');
    }

    public function register(Request $request)
    {
        $request->merge([
            'domain' => $this->normalizeDomain($request->input('domain')),
        ]);

        $activeTenantIds = Tenant::query()->select('id');

        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'school_level' => 'required|in:primary,secondary,tertiary',
            'school_category' => 'required_if:school_level,primary,secondary|nullable|in:local,international,o-level,a-level,both',
            'programs' => 'required_if:school_level,tertiary|nullable|string|max:2000',
            'school_address' => 'required|string|max:500',
            'school_phone' => 'required|string|max:20',
            'school_email' => 'required|email',
            'school_website' => 'nullable|url|max:255',
            'domain' => ['required', 'string', 'max:255', 'regex:/^(?=.{3,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,24}$/', 'unique:domains,domain'],
            'admin_first_name' => 'required|string|max:255',
            'admin_last_name' => 'required|string|max:255',
            'admin_phone' => 'required|string|max:20',
            'admin_gender' => 'required|in:male,female,other',
            'admin_address' => 'required|string|max:500',
            'admin_email' => [
                'required',
                'email',
                \Illuminate\Validation\Rule::unique('users', 'email')->where(function ($q) use ($activeTenantIds) {
                    // Allow reuse of emails from archived/deleted-school accounts.
                    $q->whereNull('tenant_id')->orWhereIn('tenant_id', $activeTenantIds);
                }),
            ],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'domain.regex' => 'Enter a valid domain, for example greenhill.unish.test.',
            'domain.unique' => 'That domain is already taken. Please choose one of the suggestions.',
        ]);

        $category = $validated['school_category'] ?? null;
        if ($validated['school_level'] === 'primary' && ! in_array($category, ['local', 'international'], true)) {
            return back()->withInput()->withErrors(['school_category' => 'Primary schools must be local or international.']);
        }
        if ($validated['school_level'] === 'secondary' && ! in_array($category, ['o-level', 'a-level', 'both'], true)) {
            return back()->withInput()->withErrors(['school_category' => 'Secondary schools must be O-Level, A-Level, or both.']);
        }
        if ($validated['school_level'] === 'tertiary') {
            $category = 'tertiary';
        }

        $programs = [];
        if ($validated['school_level'] === 'tertiary') {
            $programs = collect(preg_split('/\r\n|\r|\n|,/', (string) $request->input('programs')))
                ->map(fn ($p) => trim($p))
                ->filter()
                ->unique()
                ->values()
                ->all();
            if (empty($programs)) {
                return back()->withInput()->withErrors(['programs' => 'Please provide at least one program.']);
            }
        }

        DB::beginTransaction();
        try {
            $tenantId = Str::slug($validated['school_name']).'-'.Str::lower(Str::random(6));

        // Free emails held by orphan/archived-school accounts so they can be reused.
        $this->releaseReusableEmail($validated['admin_email']);

            $tenant = Tenant::create([
                'id' => $tenantId,
                'school_level' => $validated['school_level'],
                'school_category' => $category,
                'verification_status' => 'pending',
                'verified_at' => null,
                'verified_by' => null,
                'data' => [
                    'school_name' => $validated['school_name'],
                    'school_code' => \App\Models\Tenant::generateSchoolCode($validated['school_name']),
                    'address' => $validated['school_address'],
                    'phone' => $validated['school_phone'],
                    'email' => $validated['school_email'],
                    'website' => $validated['school_website'] ?? null,
                    'programs' => $programs,
                    'status' => 'pending_verification',
                    'registration_source' => 'self_service',
                    'payment_plan' => null,
                    'created_at' => now()->toDateTimeString(),
                ],
            ]);

            Domain::create([
                'domain' => $validated['domain'],
                'tenant_id' => $tenant->id,
            ]);

            $admin = User::create([
                'name' => $validated['admin_first_name'].' '.$validated['admin_last_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['password']),
                'role' => 'admin',
                'tenant_id' => $tenant->id,
                'phone_number' => $validated['admin_phone'],
                'gender' => $validated['admin_gender'],
                'address' => $validated['admin_address'],
                'email_verified_at' => now(),
            ]);

            foreach ($this->defaultClasses($validated['school_level'], $category, $programs) as $className) {
                SchoolClass::withoutGlobalScopes()->create([
                    'tenant_id' => $tenant->id,
                    'name' => $className,
                    'description' => $className.' class',
                ]);
            }

            DB::commit();

            // Step 1 is complete. Sign the administrator in and send the
            // verification code to the school email before continuing.
            Auth::login($admin);
            $request->session()->regenerate();

            $tenant = $tenant->fresh();
            $code = $tenant->issueEmailVerificationCode();
            $emailSent = $this->sendVerificationMessage($tenant, 'code', $code);

            return redirect()->route('school.verification.show')
                ->with('verification_email_sent', $emailSent)
                ->with($emailSent ? 'success' : 'error', $emailSent
                    ? 'School details saved. A 6-digit verification code has been sent to '.$tenant->email.'.'
                    : 'School details saved, but we could not send the verification code yet. You can request a new code on this step.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->withErrors(['error' => 'Registration failed: '.$e->getMessage()]);
        }
    }

    /**
     * Step 2 of registration: confirm the school email and verification status.
     */
    public function showVerification(Request $request)
    {
        $tenant = $this->currentTenant($request);

        if (! $this->isSelfService($tenant)) {
            return redirect()->route('tenant.pending');
        }

        return view('auth.register-verification', compact('tenant'));
    }

    /**
     * Resend a fresh verification code to the school email.
     */
    public function resendVerification(Request $request)
    {
        $tenant = $this->currentTenant($request);

        if (! $this->isSelfService($tenant)) {
            return redirect()->route('tenant.pending');
        }

        if ($tenant->isEmailVerified()) {
            return redirect()->route('school.plans.show')
                ->with('success', 'Your school email is already confirmed. Continue with your plan.');
        }

        $code = $tenant->issueEmailVerificationCode();
        $sent = $this->sendVerificationMessage($tenant, 'code', $code);

        return back()
            ->with('verification_email_sent', $sent)
            ->with($sent ? 'success' : 'error', $sent
                ? 'A new verification code has been sent to '.$tenant->email.'. It expires in 5 minutes.'
                : 'We could not send the verification code. Please check the mail configuration.');
    }

    /**
     * Verify the 6-digit code that was emailed to the school address.
     */
    public function verifyCode(Request $request)
    {
        $tenant = $this->currentTenant($request);

        if (! $this->isSelfService($tenant)) {
            return redirect()->route('tenant.pending');
        }

        if ($tenant->isEmailVerified()) {
            return redirect()->route('school.plans.show')
                ->with('success', 'Your school email is already confirmed. Continue with your plan.');
        }

        $validated = $request->validate([
            'code' => 'required|digits:6',
        ], [
            'code.required' => 'Enter the 6-digit code from your email.',
            'code.digits' => 'The verification code is 6 digits.',
        ]);

        if ($tenant->verifyEmailCode($validated['code'])) {
            return redirect()->route('school.plans.show')
                ->with('success', 'School email confirmed. Choose a plan to finish setting up.');
        }

        return back()->withErrors([
            'code' => 'That code is incorrect or has expired. Request a new code and try again.',
        ]);
    }

    /**
     * Step 3 of registration: choose a subscription plan (demo).
     */
    public function showPlans(Request $request)
    {
        $tenant = $this->currentTenant($request);

        if (! $this->isSelfService($tenant)) {
            return redirect()->route('tenant.pending');
        }

        if (! $tenant->isEmailVerified()) {
            return redirect()->route('school.verification.show')
                ->with('error', 'Confirm your school email with the 6-digit code before choosing a plan.');
        }

        $plans = \App\Models\Plan::registrationPlans();

        return view('auth.register-plans', compact('tenant', 'plans'));
    }

    /**
     * Store the selected demo plan and finish registration.
     */
    public function storePlan(Request $request)
    {
        $tenant = $this->currentTenant($request);

        if (! $this->isSelfService($tenant)) {
            return redirect()->route('tenant.pending');
        }

        if (! $tenant->isEmailVerified()) {
            return redirect()->route('school.verification.show')
                ->with('error', 'Confirm your school email with the 6-digit code before choosing a plan.');
        }

        $plans = \App\Models\Plan::registrationPlans();
        $allowed = [];
        foreach ($plans as $key => $plan) {
            $period = $plan['period'] ?? '';
            if ($period === \App\Models\Plan::PERIOD_MULTI_YEAR) {
                $max = max(2, (int) ($plan['max_years'] ?? 5));
                for ($y = 2; $y <= $max; $y++) {
                    $allowed[] = $key.':'.$y.'y';
                }
            } else {
                $allowed[] = $key;
            }
        }

        $validated = $request->validate([
            'payment_plan' => 'required|in:'.implode(',', $allowed),
        ], [
            'payment_plan.required' => 'Choose a plan to finish setting up your school.',
            'payment_plan.in' => 'Please choose a valid plan option.',
        ]);

        $selection = $validated['payment_plan'];
        $planKey = str_contains($selection, ':') ? explode(':', $selection, 2)[0] : $selection;
        $years = null;
        if (preg_match('/:(\d+)y$/', $selection, $m)) {
            $years = (int) $m[1];
        }

        $plan = $plans[$planKey] ?? null;
        abort_unless(is_array($plan), 422, 'Selected plan is no longer available.');

        $currency = strtoupper((string) ($plan['currency'] ?? config('registration.currency', 'UGX')));
        $amount = (float) ($plan['price'] ?? 0);
        $period = (string) ($plan['period'] ?? 'monthly');

        if ($period === \App\Models\Plan::PERIOD_MULTI_YEAR) {
            $years = max(2, (int) ($years ?: 2));
            $manual = is_array($plan['year_prices'] ?? null) ? ($plan['year_prices'][$years] ?? $plan['year_prices'][(string) $years] ?? null) : null;
            $amount = ($manual !== null && $manual !== '') ? (float) $manual : round($amount * $years, 2);
        }

        $amount = round(max(0, $amount), 2);

        $data = $tenant->data ?? [];
        $data['payment_plan'] = $selection;
        $data['payment_plan_key'] = $planKey;
        $data['payment_plan_name'] = $plan['name'] ?? $planKey;
        $data['payment_plan_period'] = $period;
        $data['payment_plan_years'] = $years;
        $data['payment_plan_amount'] = $amount;
        $data['payment_plan_currency'] = $currency;
        $data['payment_plan_selected_at'] = now()->toDateTimeString();
        $data['status'] = 'pending_verification';

        // Paid plans go to Pesapal. Free/demo plans skip payment.
        if ($amount > 0 && ! $tenant->hasPaidRegistrationFee()) {
            $tenant->update([
                'data' => $data,
                'payment_status' => 'pending',
            ]);

            return redirect()->route('school.payment.show')
                ->with('success', 'Plan selected. Complete Pesapal payment to continue.');
        }

        $tenant->update([
            'data' => $data,
            'payment_status' => 'demo',
        ]);

        return redirect()->route('tenant.pending')
            ->with('success', 'Plan selected. Your school is now waiting for superadmin verification.');
    }

    /**
     * Step 2 of registration: show the Pesapal registration fee.
     */
    public function showPayment(Request $request)
    {
        $tenant = $this->currentTenant($request);

        if (! $this->isSelfService($tenant)) {
            return redirect()->route('tenant.pending');
        }

        if (! $tenant->isEmailVerified()) {
            return redirect()->route('school.verification.show')
                ->with('error', 'Confirm your school email with the 6-digit code before continuing to payment.');
        }

        if ($tenant->hasPaidRegistrationFee()) {
            return redirect()->route('tenant.pending')
                ->with('success', 'Your registration payment is already confirmed.');
        }

        $plan = $this->selectedPlanDetails($tenant);
        if (($plan['amount'] ?? 0) <= 0) {
            return redirect()->route('school.plans.show')
                ->with('error', 'Select a paid plan before continuing to payment.');
        }

        $payment = $this->latestPayment($tenant);

        return view('auth.register-payment', compact('tenant', 'payment', 'plan'));
    }

    /**
     * Create a Pesapal checkout and send the administrator to the gateway.
     */
    public function checkout(Request $request, PesapalService $pesapal)
    {
        $tenant = $this->currentTenant($request);

        if (! $this->isSelfService($tenant)) {
            return redirect()->route('tenant.pending');
        }

        if (! $tenant->isEmailVerified()) {
            return redirect()->route('school.verification.show')
                ->with('error', 'Confirm your school email with the 6-digit code before continuing to payment.');
        }

        if ($tenant->hasPaidRegistrationFee()) {
            return redirect()->route('tenant.pending')
                ->with('success', 'Your registration payment is already confirmed.');
        }

        $plan = $this->selectedPlanDetails($tenant);
        if (($plan['amount'] ?? 0) <= 0) {
            return redirect()->route('school.plans.show')
                ->with('error', 'Select a paid plan before continuing to payment.');
        }

        $payment = $this->latestPayment($tenant);

        // Reuse an untouched pending record, otherwise start a fresh attempt.
        if (! $payment || $payment->tracking_id || $payment->status !== 'pending' || (float) $payment->amount !== (float) $plan['amount'] || strtoupper((string) $payment->currency) !== strtoupper((string) $plan['currency'])) {
            $payment = RegistrationPayment::create([
                'tenant_id' => $tenant->id,
                'reference' => 'UNISH-'.strtoupper(Str::random(14)),
                'amount' => $plan['amount'],
                'currency' => $plan['currency'],
                'status' => 'pending',
            ]);
        }

        try {
            $order = $pesapal->submitOrder($payment, $tenant, $request->user());

            $payment->update([
                'tracking_id' => $order['order_tracking_id'],
                'redirect_url' => $order['redirect_url'],
            ]);

            if ($order['mock']) {
                return redirect()->route('school.payment.mock', $payment->reference);
            }

            return redirect()->away($order['redirect_url']);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'payment' => $e->getMessage() ?: 'We could not start the Pesapal checkout. Please try again.',
            ]);
        }
    }

    /**
     * Pesapal redirects the browser here after checkout.
     */
    public function callback(Request $request, PesapalService $pesapal)
    {
        $trackingId = $request->query('OrderTrackingId') ?? $request->input('OrderTrackingId');
        $reference = $request->query('OrderMerchantReference') ?? $request->input('OrderMerchantReference');

        $payment = $this->findPayment($trackingId, $reference);

        if (! $payment) {
            abort(404, 'Payment not found.');
        }

        try {
            $status = $pesapal->getTransactionStatus($trackingId ?: $payment->tracking_id);
            $this->applyPaymentStatus($payment, $status, $pesapal);
        } catch (\Throwable $e) {
            report($e);

            return $this->redirectAfterPayment(
                $request,
                $payment,
                'error',
                'We could not confirm the payment yet. Please try again in a moment.'
            );
        }

        $payment->refresh();

        return $this->redirectAfterPayment(
            $request,
            $payment,
            $payment->isCompleted() ? 'success' : 'error',
            $payment->isCompleted()
                ? 'Payment received. Your school is now awaiting superadmin verification.'
                : 'Payment is not complete yet. You can retry or check the status below.'
        );
    }

    /**
     * Pesapal IPN endpoint. Always acknowledge with HTTP 200.
     */
    public function ipn(Request $request, PesapalService $pesapal)
    {
        $trackingId = $request->input('OrderTrackingId') ?? $request->input('order_tracking_id');
        $reference = $request->input('OrderMerchantReference') ?? $request->input('order_merchant_reference');

        $payment = $this->findPayment($trackingId, $reference);

        if ($payment) {
            try {
                $status = $pesapal->getTransactionStatus($trackingId ?: $payment->tracking_id);
                $this->applyPaymentStatus($payment, $status, $pesapal);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return response()->json([
            'orderNotificationType' => $request->input('OrderNotificationType', 'IPNCHANGE'),
            'orderTrackingId' => $trackingId ?: $payment?->tracking_id,
            'orderMerchantReference' => $reference ?: $payment?->reference,
            'status' => 200,
        ]);
    }

    /**
     * Complete a payment in local mock mode (PESAPAL_MOCK=true).
     */
    public function mockPayment(Request $request, string $reference, PesapalService $pesapal)
    {
        abort_unless($pesapal->isMock(), 404);

        $payment = RegistrationPayment::where('reference', $reference)->firstOrFail();
        $tenant = $this->currentTenant($request);

        abort_unless($payment->tenant_id === $tenant->id, 403);

        $this->applyPaymentStatus($payment, [
            'payment_status_description' => 'Completed',
            'status_code' => 1,
            'order_tracking_id' => $payment->tracking_id ?: 'MOCK-'.$payment->reference,
            'merchant_reference' => $payment->reference,
            'message' => 'Mock payment completed.',
        ], $pesapal);

        return redirect()->route('tenant.pending')
            ->with('success', 'Test payment received. Your school is now awaiting superadmin verification.');
    }

    /**
     * Re-check the latest Pesapal transaction on demand.
     */
    public function refreshPayment(Request $request, PesapalService $pesapal)
    {
        $tenant = $this->currentTenant($request);
        $payment = $this->latestPayment($tenant);

        if (! $payment) {
            return redirect()->route('school.payment.show')
                ->withErrors(['payment' => 'Start a payment first.']);
        }

        try {
            $status = $pesapal->getTransactionStatus($payment->tracking_id);
            $this->applyPaymentStatus($payment, $status, $pesapal);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('school.payment.show')
                ->withErrors(['payment' => 'Could not check the payment status right now. Please try again.']);
        }

        if ($payment->fresh()->isCompleted()) {
            return redirect()->route('tenant.pending')
                ->with('success', 'Payment received. Your school is now awaiting superadmin verification.');
        }

        return redirect()->route('school.payment.show')
            ->with('error', 'Payment is still pending. Complete it on Pesapal and check again.');
    }

    /**
     * Send a verification message to the school email from the portal address.
     */
    private function sendVerificationMessage(Tenant $tenant, string $status = 'pending', ?string $code = null): bool
    {
        try {
            $admin = User::withoutGlobalScopes()
                ->where('tenant_id', $tenant->id)
                ->where('role', 'admin')
                ->orderBy('id')
                ->first();

            $to = $tenant->email ?: $admin?->email;

            if (! $to) {
                return false;
            }

            Mail::to($to)->send(new SchoolVerificationMail($tenant, $status, $tenant->school_name, $code, 5));

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    private function currentTenant(Request $request): Tenant
    {
        $user = $request->user();
        abort_unless($user && $user->tenant_id, 403);

        return Tenant::findOrFail($user->tenant_id);
    }

    private function isSelfService(Tenant $tenant): bool
    {
        return ($tenant->data['registration_source'] ?? null) === 'self_service';
    }


    /**
     * Resolve the selected registration plan amount/currency for this tenant.
     *
     * @return array{name:string,amount:float,currency:string,period:string,years:?int,key:?string}
     */
    private function selectedPlanDetails(Tenant $tenant): array
    {
        $data = $tenant->data ?? [];
        $key = $data['payment_plan_key'] ?? null;
        $selection = $data['payment_plan'] ?? null;
        $years = isset($data['payment_plan_years']) && $data['payment_plan_years'] !== null ? (int) $data['payment_plan_years'] : null;
        $currency = strtoupper((string) ($data['payment_plan_currency'] ?? config('registration.currency', 'UGX')));

        $plans = \App\Models\Plan::registrationPlans();
        $plan = $key && isset($plans[$key]) ? $plans[$key] : null;

        // Backward compatibility: older selections stored only the key/selection.
        if (! $plan && is_string($selection) && isset($plans[$selection])) {
            $plan = $plans[$selection];
            $key = $selection;
        }

        $amount = isset($data['payment_plan_amount']) ? (float) $data['payment_plan_amount'] : null;
        $period = (string) ($data['payment_plan_period'] ?? ($plan['period'] ?? 'monthly'));
        $name = (string) ($data['payment_plan_name'] ?? ($plan['name'] ?? 'Subscription plan'));

        if ($amount === null && $plan) {
            $amount = (float) ($plan['price'] ?? 0);
            $currency = strtoupper((string) ($plan['currency'] ?? $currency));
            if ($period === \App\Models\Plan::PERIOD_MULTI_YEAR) {
                $years = max(2, (int) ($years ?: 2));
                $manual = is_array($plan['year_prices'] ?? null) ? ($plan['year_prices'][$years] ?? $plan['year_prices'][(string) $years] ?? null) : null;
                $amount = ($manual !== null && $manual !== '') ? (float) $manual : round($amount * $years, 2);
            }
        }

        if ($amount === null) {
            // Legacy fallback (old flow used fixed registration fee).
            $amount = (float) config('registration.fee', 0);
        }

        return [
            'key' => $key,
            'name' => $name,
            'amount' => round(max(0, (float) $amount), 2),
            'currency' => $currency,
            'period' => $period,
            'years' => $years,
            'selection' => $selection,
        ];
    }
    private function latestPayment(Tenant $tenant): ?RegistrationPayment
    {
        return $tenant->latestRegistrationPayment()->first();
    }

    private function findPayment(?string $trackingId, ?string $reference): ?RegistrationPayment
    {
        if ($trackingId) {
            $payment = RegistrationPayment::where('tracking_id', $trackingId)->first();
            if ($payment) {
                return $payment;
            }
        }

        if ($reference) {
            return RegistrationPayment::where('reference', $reference)->first();
        }

        return null;
    }

    private function applyPaymentStatus(RegistrationPayment $payment, array $status, PesapalService $pesapal): void
    {
        $normalized = $pesapal->normalizeStatus($status);
        $alreadyCompleted = $payment->isCompleted();

        // Never let a late pending/failed notification undo a confirmed payment.
        if ($alreadyCompleted && $normalized !== 'completed') {
            return;
        }

        $payment->update([
            'status' => $normalized,
            'payload' => $status,
            'paid_at' => $normalized === 'completed' ? ($payment->paid_at ?? now()) : null,
        ]);

        $tenant = Tenant::find($payment->tenant_id);

        if (! $tenant) {
            return;
        }

        if ($normalized === 'completed') {
            $data = $tenant->data ?? [];
            $data['status'] = 'pending_verification';

            $tenant->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'data' => $data,
            ]);

            return;
        }

        $tenant->update([
            'payment_status' => $normalized === 'pending' ? 'pending' : 'failed',
        ]);
    }

    private function redirectAfterPayment(Request $request, RegistrationPayment $payment, string $level, string $message)
    {
        $user = $request->user();

        if ($user && $user->tenant_id === $payment->tenant_id) {
            return redirect()->route(
                $level === 'success' ? 'tenant.pending' : 'school.payment.show'
            )->with($level, $message);
        }

        return redirect()->route('login')->with($level, $message);
    }

    /**
     * Check whether a school domain is available and suggest alternatives.
     */
    public function checkDomain(Request $request): JsonResponse
    {
        $domain = $this->normalizeDomain($request->query('domain', ''));
        $schoolName = trim((string) $request->query('school_name', ''));
        $schoolLevel = (string) $request->query('school_level', '');

        $valid = $domain !== '' && $this->isValidDomain($domain);
        $available = $valid ? ! Domain::where('domain', $domain)->exists() : null;

        $source = $schoolName !== ''
            ? $schoolName
            : ($domain !== '' ? explode('.', $domain)[0] : '');

        $suggestions = $this->suggestDomains($source, $schoolLevel, $domain);

        if ($domain === '') {
            $message = 'Start typing your school domain.';
        } elseif (! $valid) {
            $message = 'Enter a full domain, like greenhill.unish.test.';
        } elseif ($available) {
            $message = $domain.' is available.';
        } else {
            $message = $domain.' is already taken.';
        }

        return response()->json([
            'domain' => $domain,
            'valid' => $valid,
            'available' => $available,
            'message' => $message,
            'suggestions' => $suggestions,
        ]);
    }

    /**
     * Normalize user input into a bare domain.
     */
    private function normalizeDomain(?string $value): string
    {
        $value = Str::lower(trim((string) $value));
        $value = preg_replace('#^https?://#i', '', $value) ?? $value;
        $value = preg_split('~[/?#]~', $value)[0] ?? '';

        return trim($value, ". \t\n\r\0\x0B");
    }

    private function isValidDomain(string $domain): bool
    {
        return (bool) preg_match('/^(?=.{3,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,24}$/', $domain);
    }

    /**
     * Generate available domain suggestions for a school.
     *
     * @return array<int, string>
     */
    private function suggestDomains(string $source, string $schoolLevel, string $exclude = ''): array
    {
        $base = trim(Str::slug($source, '-'), '-');
        if ($base === '') {
            $base = 'myschool';
        }
        $base = rtrim(Str::limit($base, 42, ''), '-');

        if (str_contains($base, '.')) {
            $base = explode('.', $base)[0];
        }

        $suffix = match ($schoolLevel) {
            'secondary' => 'college',
            'tertiary' => 'institute',
            default => 'school',
        };

        $candidates = [$base.'.unish.test'];

        foreach (array_unique([$suffix, 'academy', 'school']) as $word) {
            if (! str_contains($base, $word)) {
                $candidates[] = $base.'-'.$word.'.unish.test';
            }
        }

        $candidates = array_merge($candidates, [
            $base.'.edu',
            $base.'.ac.ug',
            $base.'.school',
        ]);

        for ($i = 1; $i <= 6; $i++) {
            $candidates[] = $base.$i.'.unish.test';
        }

        $suggestions = [];
        foreach ($candidates as $candidate) {
            $candidate = $this->normalizeDomain($candidate);
            if ($candidate === $exclude || ! $this->isValidDomain($candidate)) {
                continue;
            }
            if (Domain::where('domain', $candidate)->exists()) {
                continue;
            }
            $suggestions[$candidate] = $candidate;
            if (count($suggestions) >= 5) {
                break;
            }
        }

        return array_values($suggestions);
    }

    /**
     * Build the default class structure for a school level and category.
     */
    private function defaultClasses(string $level, ?string $category, array $programs): array
    {
        if ($level === 'primary') {
            return $category === 'international'
                ? ['Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6']
                : ['P1', 'P2', 'P3', 'P4', 'P5', 'P6', 'P7'];
        }

        if ($level === 'secondary') {
            return match ($category) {
                'o-level' => ['S1', 'S2', 'S3', 'S4'],
                'a-level' => ['S5', 'S6'],
                default => ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'],
            };
        }

        $classes = [];
        foreach ($programs as $program) {
            foreach (['Year 1', 'Year 2', 'Year 3'] as $year) {
                $classes[] = $year.' - '.$program;
            }
        }

        return $classes ?: ['Year 1', 'Year 2', 'Year 3'];
    }
    /**
     * Free an email held only by orphan/archived-school user records.
     */
    private function releaseReusableEmail(string $email): void
    {
        $activeTenantIds = \App\Models\Tenant::query()->select('id');

        $conflicts = \App\Models\User::withoutGlobalScopes()
            ->where('email', $email)
            ->whereNotNull('tenant_id')
            ->whereNotIn('tenant_id', $activeTenantIds)
            ->get(['id']);

        foreach ($conflicts as $user) {
            \Illuminate\Support\Facades\DB::table('users')->where('id', $user->id)->update([
                'email' => 'deleted+'.$user->id.'+'.strtolower(\Illuminate\Support\Str::random(10)).'@deleted.unish.local',
                'updated_at' => now(),
            ]);
        }
    }
}
