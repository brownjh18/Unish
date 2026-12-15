<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Stripe\Customer;
use Stripe\PaymentIntent;
use Stripe\Refund;
use Stripe\Stripe;

class StripePaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret', env('STRIPE_SECRET_KEY')));
    }

    /**
     * Create a payment intent for school fees
     */
    public function createPaymentIntent(Invoice $invoice, User $user)
    {
        try {
            // Create or retrieve Stripe customer
            $customer = $this->getOrCreateCustomer($user);

            $paymentIntent = PaymentIntent::create([
                'amount' => $invoice->amount * 100, // Convert to cents
                'currency' => 'usd', // or 'ugx' for Ugandan Shillings
                'customer' => $customer->id,
                'metadata' => [
                    'invoice_id' => $invoice->id,
                    'user_id' => $user->id,
                    'school_id' => tenant('id'),
                ],
                'description' => "School fees payment - {$invoice->description}",
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            return [
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
                'amount' => $paymentIntent->amount,
                'currency' => $paymentIntent->currency,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to create payment intent: '.$e->getMessage());
            throw new \Exception('Payment initialization failed');
        }
    }

    /**
     * Process a successful payment
     */
    public function processPayment($paymentIntentId, Invoice $invoice, User $user)
    {
        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

            if ($paymentIntent->status === 'succeeded') {
                $payment = Payment::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $paymentIntent->amount / 100,
                    'payment_method' => 'stripe',
                    'transaction_id' => $paymentIntent->id,
                    'status' => 'completed',
                ]);

                $invoice->update([
                    'status' => 'paid',
                ]);

                if (class_exists(NotificationService::class)) {
                    try {
                        $notificationService = new NotificationService;
                        if (method_exists($notificationService, 'sendPaymentConfirmation')) {
                            $notificationService->sendPaymentConfirmation($user, $payment);
                        }
                    } catch (\Throwable $e) {
                        Log::warning('Payment confirmation notification failed: '.$e->getMessage());
                    }
                }

                return $payment;
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Failed to process payment: '.$e->getMessage());
            throw new \Exception('Payment processing failed');
        }
    }

    /**
     * Create or retrieve Stripe customer
     */
    private function getOrCreateCustomer(User $user)
    {
        try {
            // Check if user already has a Stripe customer ID
            if ($user->stripe_customer_id) {
                return Customer::retrieve($user->stripe_customer_id);
            }

            // Create new customer
            $customer = Customer::create([
                'email' => $user->email,
                'name' => $user->name,
                'phone' => $user->phone_number,
                'metadata' => [
                    'user_id' => $user->id,
                    'school_id' => tenant('id'),
                ],
            ]);

            // Save customer ID to user
            $user->update(['stripe_customer_id' => $customer->id]);

            return $customer;
        } catch (\Exception $e) {
            Log::error('Failed to create/retrieve Stripe customer: '.$e->getMessage());
            throw new \Exception('Customer creation failed');
        }
    }

    /**
     * Process refund
     */
    public function processRefund(Payment $payment, $amount = null, $reason = 'requested_by_customer')
    {
        try {
            $refundAmount = $amount ? $amount * 100 : null;

            $refund = Refund::create([
                'payment_intent' => $payment->transaction_id,
                'amount' => $refundAmount,
                'reason' => $reason,
                'metadata' => [
                    'payment_id' => $payment->id,
                    'invoice_id' => $payment->invoice_id,
                ],
            ]);

            // Keep schema-compatible update; status enum may not include refunded in all installs.
            try {
                $payment->update(['status' => 'refunded']);
            } catch (\Throwable $e) {
                $payment->update(['status' => 'failed']);
            }

            return $refund;
        } catch (\Exception $e) {
            Log::error('Failed to process refund: '.$e->getMessage());
            throw new \Exception('Refund processing failed');
        }
    }

    /**
     * Get payment methods for a customer
     */
    public function getPaymentMethods(User $user)
    {
        try {
            if (! $user->stripe_customer_id) {
                return [];
            }

            $paymentMethods = \Stripe\PaymentMethod::all([
                'customer' => $user->stripe_customer_id,
                'type' => 'card',
            ]);

            return $paymentMethods->data;
        } catch (\Exception $e) {
            Log::error('Failed to get payment methods: '.$e->getMessage());

            return [];
        }
    }

    /**
     * Create subscription for recurring payments
     */
    public function createSubscription(User $user, $priceId, $invoice = null)
    {
        try {
            $customer = $this->getOrCreateCustomer($user);

            $subscription = \Stripe\Subscription::create([
                'customer' => $customer->id,
                'items' => [
                    [
                        'price' => $priceId,
                    ],
                ],
                'metadata' => [
                    'user_id' => $user->id,
                    'school_id' => tenant('id'),
                    'invoice_id' => $invoice ? $invoice->id : null,
                ],
            ]);

            return $subscription;
        } catch (\Exception $e) {
            Log::error('Failed to create subscription: '.$e->getMessage());
            throw new \Exception('Subscription creation failed');
        }
    }

    /**
     * Handle webhook events from Stripe
     */
    public function handleWebhook($payload, $signature)
    {
        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $signature,
                config('services.stripe.webhook_secret')
            );

            switch ($event->type) {
                case 'payment_intent.succeeded':
                    $this->handlePaymentIntentSucceeded($event->data->object);
                    break;
                case 'payment_intent.payment_failed':
                    $this->handlePaymentIntentFailed($event->data->object);
                    break;
                case 'invoice.payment_succeeded':
                    $this->handleInvoicePaymentSucceeded($event->data->object);
                    break;
                case 'customer.subscription.deleted':
                    $this->handleSubscriptionDeleted($event->data->object);
                    break;
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Webhook handling failed: '.$e->getMessage());

            return false;
        }
    }

    private function handlePaymentIntentSucceeded($paymentIntent)
    {
        // Update payment status in database
        $payment = Payment::where('transaction_id', $paymentIntent->id)->first();
        if ($payment) {
            $payment->update(['status' => 'completed']);
        }
    }

    private function handlePaymentIntentFailed($paymentIntent)
    {
        // Update payment status in database
        $payment = Payment::where('transaction_id', $paymentIntent->id)->first();
        if ($payment) {
            $payment->update(['status' => 'failed']);
        }
    }

    private function handleInvoicePaymentSucceeded($invoice)
    {
        // Handle successful invoice payment
        Log::info('Invoice payment succeeded', ['invoice_id' => $invoice->id]);
    }

    private function handleSubscriptionDeleted($subscription)
    {
        // Handle subscription cancellation
        Log::info('Subscription deleted', ['subscription_id' => $subscription->id]);
    }
}
