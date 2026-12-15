<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RegistrationPayment;
use App\Services\PesapalPaymentSync;
use App\Services\PesapalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PesapalWebhookController extends Controller
{
    /**
     * Browser redirect endpoint after a Pesapal checkout.
     */
    public function callback(Request $request, PesapalService $pesapal, PesapalPaymentSync $sync)
    {
        $outcome = $this->process($request, $pesapal, $sync);

        if ($outcome['type'] === 'registration') {
            /** @var RegistrationPayment $payment */
            $payment = $outcome['payment'];
            $completed = $payment->isCompleted();
            $user = $request->user();

            $message = $completed
                ? 'Payment received. Your school is now awaiting superadmin verification.'
                : 'Payment is not complete yet. You can retry or check the status below.';

            if ($user && $user->tenant_id === $payment->tenant_id) {
                return redirect()->route($completed ? 'tenant.pending' : 'school.payment.show')
                    ->with($completed ? 'success' : 'error', $message);
            }

            return redirect()->route('login')->with($completed ? 'success' : 'error', $message);
        }

        if ($outcome['type'] === 'invoice') {
            /** @var Payment $payment */
            $payment = $outcome['payment'];
            $invoice = Invoice::withoutGlobalScopes()->find($payment->invoice_id);
            $completed = $payment->status === 'completed';
            $user = $request->user();

            $message = $completed
                ? 'Payment received. Thank you — your invoice has been updated.'
                : 'Payment is not complete yet. You can retry or check the status below.';

            if ($user && $invoice && (int) $invoice->student_id === (int) $user->id) {
                return redirect()->route('student.fees.show', $invoice)
                    ->with($completed ? 'success' : 'error', $message);
            }

            if ($user && $invoice && $user->role === 'admin' && $user->tenant_id === $invoice->tenant_id) {
                return redirect()->route('admin.finance.show-invoice', $invoice)
                    ->with($completed ? 'success' : 'error', $message);
            }

            if ($user && $invoice && $user->role === 'superadmin') {
                return redirect()->route('dashboard')->with($completed ? 'success' : 'error', $message);
            }

            return redirect()->route('login')->with($completed ? 'success' : 'error', $message);
        }

        return redirect()->route('login')
            ->with('error', 'We could not match that Pesapal transaction. Please contact support if you were charged.');
    }

    /**
     * Server-to-server Pesapal IPN. Always acknowledge with HTTP 200.
     */
    public function ipn(Request $request, PesapalService $pesapal, PesapalPaymentSync $sync): JsonResponse
    {
        $outcome = $this->process($request, $pesapal, $sync);

        return response()->json([
            'orderNotificationType' => $request->input('OrderNotificationType', 'IPNCHANGE'),
            'orderTrackingId' => $outcome['tracking_id'] ?: $request->input('OrderTrackingId'),
            'orderMerchantReference' => $outcome['reference'] ?: $request->input('OrderMerchantReference'),
            'status' => 200,
        ]);
    }

    /**
     * Locate the payment behind a Pesapal notification and refresh its status.
     *
     * @return array{type: string|null, payment?: RegistrationPayment|Payment, tracking_id: string|null, reference: string|null}
     */
    private function process(Request $request, PesapalService $pesapal, PesapalPaymentSync $sync): array
    {
        $trackingId = $request->query('OrderTrackingId')
            ?? $request->input('OrderTrackingId')
            ?? $request->input('order_tracking_id');
        $reference = $request->query('OrderMerchantReference')
            ?? $request->input('OrderMerchantReference')
            ?? $request->input('order_merchant_reference');

        $trackingId = is_string($trackingId) ? trim($trackingId) : null;
        $reference = is_string($reference) ? trim($reference) : null;

        $registration = null;
        if ($trackingId) {
            $registration = RegistrationPayment::where('tracking_id', $trackingId)->first();
        }
        if (! $registration && $reference) {
            $registration = RegistrationPayment::where('reference', $reference)->first();
        }

        if ($registration) {
            if ($trackingId || $registration->tracking_id) {
                try {
                    $status = $pesapal->getTransactionStatus($trackingId ?: $registration->tracking_id);
                    $sync->recordRegistration($registration, $status, $pesapal);
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            return [
                'type' => 'registration',
                'payment' => $registration->fresh(),
                'tracking_id' => $trackingId,
                'reference' => $reference,
            ];
        }

        $payment = null;
        if ($trackingId) {
            $payment = Payment::withoutGlobalScopes()->where('tracking_id', $trackingId)->first();
        }
        if (! $payment && $reference) {
            $payment = Payment::withoutGlobalScopes()->where('reference', $reference)->first();
        }

        if ($payment) {
            if ($trackingId || $payment->tracking_id) {
                try {
                    $status = $pesapal->getTransactionStatus($trackingId ?: $payment->tracking_id);
                    $sync->recordInvoice($payment, $status, $pesapal);
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            return [
                'type' => 'invoice',
                'payment' => $payment->fresh(),
                'tracking_id' => $trackingId,
                'reference' => $reference,
            ];
        }

        return ['type' => null, 'tracking_id' => $trackingId, 'reference' => $reference];
    }
}
