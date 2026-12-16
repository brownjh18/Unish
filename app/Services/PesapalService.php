<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RegistrationPayment;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class PesapalService
{
    /**
     * Send a payment request to Pesapal and return the checkout details.
     *
     * @return array{redirect_url: string, order_tracking_id: string, merchant_reference: string, mock: bool}
     */
    public function submitOrder(RegistrationPayment $payment, Tenant $tenant, User $admin): array
    {
        if ($this->isMock()) {
            return [
                'redirect_url' => route('school.payment.mock', $payment->reference),
                'order_tracking_id' => 'MOCK-'.$payment->reference,
                'merchant_reference' => $payment->reference,
                'mock' => true,
            ];
        }

        $this->ensureConfigured();

        $planName = (string) (($tenant->data['payment_plan_name'] ?? null) ?: config('registration.description', 'Unish school registration fee'));
        if (($tenant->data['payment_plan_period'] ?? null) === 'multi_year' && ! empty($tenant->data['payment_plan_years'])) {
            $planName .= ' ('.$tenant->data['payment_plan_years'].' years)';
        }

        return $this->submit([
            'id' => $payment->reference,
            'currency' => strtoupper($payment->currency),
            'amount' => (float) $payment->amount,
            'description' => Str::limit($planName, 100),
            'callback_url' => $this->callbackUrl(),
            'notification_id' => $this->ipnId(),
            'billing_address' => $this->billingAddress($tenant, $admin),
        ]);
    }

    /**
     * Send a school-fee invoice payment request to Pesapal.
     *
     * @return array{redirect_url: string, order_tracking_id: string, merchant_reference: string, mock: bool}
     */
    public function submitInvoiceOrder(Payment $payment, Invoice $invoice, User $student): array
    {
        $this->ensureConfigured();

        $tenant = Tenant::find($invoice->tenant_id) ?? Tenant::find($payment->tenant_id);

        return $this->submit([
            'id' => $payment->reference,
            'currency' => strtoupper((string) ($payment->currency ?: config('registration.currency', 'UGX'))),
            'amount' => (float) $payment->amount,
            'description' => Str::limit((string) ($invoice->description ?: 'School fees invoice #'.$invoice->id), 100),
            'callback_url' => $this->callbackUrl(),
            'notification_id' => $this->ipnId(),
            'billing_address' => $tenant ? $this->billingAddress($tenant, $student) : $this->fallbackBillingAddress($student),
        ]);
    }

    /**
     * Submit an order and normalize the checkout response.
     *
     * @param  array<string, mixed>  $payload
     * @return array{redirect_url: string, order_tracking_id: string, merchant_reference: string, mock: bool}
     */
    private function submit(array $payload): array
    {
        $response = $this->authorized('POST', '/api/Transactions/SubmitOrderRequest', $payload);

        if (empty($response['redirect_url']) || empty($response['order_tracking_id'])) {
            throw new RuntimeException('Pesapal did not return a checkout link. Please try again.');
        }

        return [
            'redirect_url' => $response['redirect_url'],
            'order_tracking_id' => $response['order_tracking_id'],
            'merchant_reference' => $response['merchant_reference'] ?? ($payload['id'] ?? ''),
            'mock' => false,
        ];
    }

    /**
     * Fetch the status of a Pesapal transaction.
     */
    public function getTransactionStatus(?string $trackingId): array
    {
        if (! $trackingId) {
            throw new RuntimeException('Missing Pesapal transaction reference.');
        }

        if ($this->isMock() || Str::startsWith($trackingId, 'MOCK-')) {
            return [
                'payment_status_description' => 'Completed',
                'status_code' => 1,
                'order_tracking_id' => $trackingId,
                'merchant_reference' => Str::after($trackingId, 'MOCK-'),
                'message' => 'Mock payment completed.',
            ];
        }

        $this->ensureConfigured();

        // Pesapal reports an unpaid/pending order as a business "error"
        // (payment_details_not_found) with HTTP 200, so status lookups must
        // not treat that as a transport failure.
        return $this->authorized(
            'GET',
            '/api/Transactions/GetTransactionStatus?orderTrackingId='.urlencode($trackingId),
            [],
            allowBusinessErrors: true,
        );
    }

    /**
     * Convert a Pesapal status response into one of our payment statuses.
     */
    public function normalizeStatus(array $status): string
    {
        $code = isset($status['status_code']) ? (int) $status['status_code'] : null;
        $description = Str::lower((string) ($status['payment_status_description'] ?? $status['status'] ?? ''));
        $message = Str::lower((string) ($status['message'] ?? ''));
        $errorCode = Str::lower((string) ($status['error']['code'] ?? ''));
        $errorMessage = Str::lower((string) ($status['error']['message'] ?? ''));

        // An unpaid order comes back as error.code = payment_details_not_found
        // with the message "Pending Payment" — that is a pending state, not a
        // failure.
        if ($errorCode === 'payment_details_not_found' || Str::contains($errorMessage, ['pending'])) {
            return 'pending';
        }

        if ($code === 1 || Str::contains($description, ['completed', 'paid', 'success'])) {
            return 'completed';
        }

        if ($code === 3 || Str::contains($description, ['reversed', 'refunded'])) {
            return 'reversed';
        }

        if ($code === 2 || Str::contains($description, ['failed', 'cancelled', 'canceled', 'invalid']) || Str::contains($message, ['failed', 'cancelled', 'canceled'])) {
            return 'failed';
        }

        return 'pending';
    }

    public function isMock(): bool
    {
        return (bool) config('services.pesapal.mock', false);
    }

    public function isConfigured(): bool
    {
        return filled(config('services.pesapal.consumer_key'))
            && filled(config('services.pesapal.consumer_secret'));
    }

    public function callbackUrl(): string
    {
        return (string) (config('services.pesapal.callback_url') ?: route('pesapal.callback'));
    }

    public function ipnUrl(): string
    {
        return (string) (config('services.pesapal.ipn_url') ?: route('pesapal.ipn'));
    }

    private function ensureConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Pesapal is not configured. Add PESAPAL_CONSUMER_KEY and PESAPAL_CONSUMER_SECRET, or enable PESAPAL_MOCK.');
        }
    }

    /**
     * Pesapal only accepts a narrow character set in address lines.
     */
    private function cleanAddressLine(string $value, string $fallback = 'Kampala'): string
    {
        $clean = preg_replace('/[^A-Za-z0-9\-_.:@ ]+/', ' ', $value) ?? '';
        $clean = trim((string) preg_replace('/\s+/', ' ', $clean));

        return Str::limit($clean !== '' ? $clean : $fallback, 100, '');
    }

    /**
     * @return array<string, string>
     */
    private function billingAddress(Tenant $tenant, User $person): array
    {
        $name = trim((string) ($person->name ?: $tenant->school_name));
        $parts = preg_split('/\s+/', $name) ?: [];
        $firstName = $parts[0] ?? 'School';
        $lastName = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : 'Administrator';

        return [
            'email_address' => (string) ($person->security_email ?: $person->email ?: $tenant->email),
            'phone_number' => (string) ($person->phone_number ?: $tenant->phone ?: ''),
            'country_code' => 'UG',
            'first_name' => Str::limit($firstName, 50, ''),
            'middle_name' => '',
            'last_name' => Str::limit($lastName, 50, ''),
            'line_1' => $this->cleanAddressLine((string) ($tenant->address ?: 'Kampala')),
            'line_2' => '',
            'city' => 'Kampala',
            'state' => '',
            'postal_code' => '',
            'zip_code' => '',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function fallbackBillingAddress(User $person): array
    {
        $parts = preg_split('/\s+/', trim((string) $person->name)) ?: [];
        $firstName = $parts[0] ?? 'Student';
        $lastName = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : 'Account';

        return [
            'email_address' => (string) ($person->security_email ?: $person->email),
            'phone_number' => (string) ($person->phone_number ?: ''),
            'country_code' => 'UG',
            'first_name' => Str::limit($firstName, 50, ''),
            'middle_name' => '',
            'last_name' => Str::limit($lastName, 50, ''),
            'line_1' => 'Kampala',
            'line_2' => '',
            'city' => 'Kampala',
            'state' => '',
            'postal_code' => '',
            'zip_code' => '',
        ];
    }

    private function token(): string
    {
        $this->ensureConfigured();

        return Cache::remember($this->tokenCacheKey(), now()->addMinutes(4), function () {
            $response = Http::baseUrl($this->baseUrl())
                ->acceptJson()
                ->asJson()
                ->timeout($this->timeout())
                ->post('/api/Auth/RequestToken', [
                    'consumer_key' => config('services.pesapal.consumer_key'),
                    'consumer_secret' => config('services.pesapal.consumer_secret'),
                ]);

            if (! $response->successful()) {
                throw new RuntimeException('Pesapal authentication failed ('.$response->status().').');
            }

            $data = $response->json();
            $token = is_array($data) ? ($data['token'] ?? null) : null;

            if (! $token) {
                $error = is_array($data) ? ($data['error'] ?? null) : null;
                $message = is_array($error) ? ($error['message'] ?? json_encode($error)) : ($error ?: $response->body());

                throw new RuntimeException('Pesapal authentication failed: '.Str::limit((string) $message, 250));
            }

            return (string) $token;
        });
    }

    private function ipnId(): string
    {
        $configured = config('services.pesapal.ipn_id');
        if (filled($configured)) {
            return (string) $configured;
        }

        $url = $this->ipnUrl();
        $cacheKey = 'pesapal.ipn.'.md5($url);

        return Cache::remember($cacheKey, now()->addDay(), function () use ($url) {
            $response = $this->authorized('POST', '/api/URLSetup/RegisterIPN', [
                'url' => $url,
                'ipn_notification_type' => 'POST',
            ]);

            $ipnId = $response['ipn_id'] ?? null;

            if (! $ipnId) {
                throw new RuntimeException('Pesapal did not return an IPN id.');
            }

            return (string) $ipnId;
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function authorized(string $method, string $path, array $data = [], bool $allowBusinessErrors = false): array
    {
        $attempt = 0;

        do {
            $token = $this->token();
            $request = Http::baseUrl($this->baseUrl())
                ->withToken($token)
                ->acceptJson()
                ->timeout($this->timeout());

            $response = $data === []
                ? $request->send($method, $path)
                : $request->asJson()->send($method, $path, ['json' => $data]);

            if ($response->status() === 401 && $attempt === 0) {
                Cache::forget($this->tokenCacheKey());
                $attempt++;

                continue;
            }

            break;
        } while (true);

        if (! $response->successful()) {
            Log::warning('Pesapal request failed', [
                'method' => $method,
                'path' => $path,
                'status' => $response->status(),
                'body' => Str::limit($response->body(), 1000),
            ]);

            throw new RuntimeException('Pesapal request failed ('.$response->status().'). Please try again.');
        }

        $json = $response->json();

        if (! is_array($json)) {
            throw new RuntimeException('Pesapal returned an invalid response.');
        }

        if ($allowBusinessErrors) {
            return $json;
        }

        if (! empty($json['error'])) {
            $error = is_array($json['error']) ? ($json['error']['message'] ?? json_encode($json['error'])) : (string) $json['error'];

            throw new RuntimeException('Pesapal: '.Str::limit($error, 250));
        }

        if (($json['status'] ?? null) === '500') {
            throw new RuntimeException('Pesapal: '.Str::limit((string) ($json['message'] ?? 'Request rejected.'), 250));
        }

        return $json;
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.pesapal.base_url', 'https://cybqa.pesapal.com/pesapalv3'), '/');
    }

    private function timeout(): int
    {
        return max(5, (int) config('services.pesapal.timeout', 30));
    }

    private function tokenCacheKey(): string
    {
        return 'pesapal.token.'.md5((string) config('services.pesapal.consumer_key'));
    }
}
