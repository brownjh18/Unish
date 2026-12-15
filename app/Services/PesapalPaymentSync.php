<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RegistrationPayment;
use App\Models\Tenant;

/**
 * Applies Pesapal transaction statuses to registration and school-fee payments.
 */
class PesapalPaymentSync
{
    public function recordRegistration(RegistrationPayment $payment, array $status, PesapalService $pesapal): RegistrationPayment
    {
        $normalized = $pesapal->normalizeStatus($status);

        // Never let a late pending/failed notification undo a confirmed payment.
        if ($payment->isCompleted() && $normalized !== 'completed') {
            return $payment;
        }

        $payment->update([
            'status' => $normalized,
            'payload' => $status,
            'paid_at' => $normalized === 'completed' ? ($payment->paid_at ?? now()) : null,
        ]);

        $tenant = Tenant::find($payment->tenant_id);

        if (! $tenant) {
            return $payment;
        }

        if ($normalized === 'completed') {
            $data = $tenant->data ?? [];
            $data['status'] = 'pending_verification';

            $tenant->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'data' => $data,
            ]);

            return $payment;
        }

        $tenant->update([
            'payment_status' => $normalized === 'pending' ? 'pending' : 'failed',
        ]);

        return $payment;
    }

    public function recordInvoice(Payment $payment, array $status, PesapalService $pesapal): Payment
    {
        $normalized = $pesapal->normalizeStatus($status);

        if ($payment->status === 'completed' && $normalized !== 'completed') {
            return $payment;
        }

        $payment->update([
            'status' => $normalized,
            'payload' => $status,
            'transaction_id' => $payment->transaction_id ?: ($status['order_tracking_id'] ?? $payment->tracking_id),
            'processed_at' => $normalized === 'completed' ? ($payment->processed_at ?? now()) : null,
        ]);

        if ($normalized !== 'completed' || ! $payment->invoice_id) {
            return $payment;
        }

        $invoice = Invoice::withoutGlobalScopes()->find($payment->invoice_id);

        if (! $invoice) {
            return $payment;
        }

        $paid = (float) Payment::withoutGlobalScopes()
            ->where('invoice_id', $invoice->id)
            ->where('status', 'completed')
            ->sum('amount');

        if ($paid >= (float) $invoice->amount) {
            $invoice->update(['status' => 'paid']);
        }

        return $payment;
    }
}
