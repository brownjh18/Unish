<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\StripePaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    protected $stripeService;

    public function __construct(StripePaymentService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    /**
     * Show payment page for an invoice
     */
    public function show(Invoice $invoice): View
    {
        $user = auth()->user();
        if ($invoice->student_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $invoice->load(['student', 'payments']);

        return view('payments.show', compact('invoice'));
    }

    /**
     * Create payment intent for Stripe
     */
    public function createPaymentIntent(Request $request, Invoice $invoice): JsonResponse
    {
        try {
            $request->validate([
                'amount' => 'required|numeric|min:0.01',
            ]);

            $user = auth()->user();
            if ($invoice->student_id !== $user->id && $user->role !== 'admin') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            if ($invoice->status === 'paid') {
                return response()->json(['error' => 'Invoice already paid'], 400);
            }

            $paymentIntent = $this->stripeService->createPaymentIntent($invoice, $user);

            return response()->json([
                'client_secret' => $paymentIntent['client_secret'],
                'payment_intent_id' => $paymentIntent['payment_intent_id'],
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle successful payment
     */
    public function success(Request $request): View
    {
        $paymentIntentId = $request->query('payment_intent');

        $payment = Payment::with(['invoice.student'])
            ->where('transaction_id', $paymentIntentId)
            ->first();

        if (! $payment) {
            return view('payments.failed', ['message' => 'Payment not found']);
        }

        return view('payments.success', compact('payment'));
    }

    /**
     * Handle payment webhook from Stripe
     */
    public function webhook(Request $request): JsonResponse
    {
        try {
            $payload = $request->getContent();
            $signature = $request->header('Stripe-Signature');

            $result = $this->stripeService->handleWebhook($payload, $signature);

            if ($result) {
                return response()->json(['status' => 'success']);
            }

            return response()->json(['status' => 'error'], 400);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Show user's payment history
     */
    public function history(): View
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $payments = Payment::with(['invoice.student'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            $payments = Payment::whereHas('invoice', function ($q) use ($user) {
                $q->where('student_id', $user->id);
            })
                ->with(['invoice.student'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        return view('payments.history', compact('payments'));
    }

    /**
     * Process refund request
     */
    public function refund(Request $request, Payment $payment): JsonResponse
    {
        try {
            if (auth()->user()->role !== 'admin') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $request->validate([
                'amount' => 'nullable|numeric|min:0.01|max:'.$payment->amount,
                'reason' => 'required|string|max:255',
            ]);

            $refund = $this->stripeService->processRefund(
                $payment,
                $request->amount,
                $request->reason
            );

            return response()->json([
                'success' => true,
                'refund_id' => $refund->id ?? null,
                'amount' => isset($refund->amount) ? $refund->amount / 100 : $request->amount,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get payment methods for user
     */
    public function paymentMethods(): JsonResponse
    {
        try {
            $user = auth()->user();
            $paymentMethods = $this->stripeService->getPaymentMethods($user);

            return response()->json(['payment_methods' => $paymentMethods]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Generate invoice PDF / printable view
     */
    public function downloadInvoice(Invoice $invoice)
    {
        $user = auth()->user();
        if ($invoice->student_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $invoice->load(['student', 'payments']);

        return view('payments.invoice-print', compact('invoice'));
    }

    /**
     * Show payment analytics (admin only)
     */
    public function analytics(): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        $pendingPayments = Invoice::where('status', 'pending')->sum('amount');
        $recentPayments = Payment::with(['invoice.student'])->latest()->take(10)->get();

        return view('payments.analytics', compact(
            'totalRevenue',
            'monthlyRevenue',
            'pendingPayments',
            'recentPayments'
        ));
    }
}
