<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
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
        // Ensure user can only pay their own invoices
        if ($invoice->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        return view('payments.show', compact('invoice'));
    }

    /**
     * Create payment intent for Stripe
     */
    public function createPaymentIntent(Request $request, Invoice $invoice): JsonResponse
    {
        try {
            // Validate request
            $request->validate([
                'amount' => 'required|numeric|min:0.01',
            ]);

            // Ensure user can only pay their own invoices
            if ($invoice->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Check if invoice is already paid
            if ($invoice->status === 'paid') {
                return response()->json(['error' => 'Invoice already paid'], 400);
            }

            $user = auth()->user();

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

        try {
            // Find the payment by transaction ID
            $payment = Payment::where('transaction_id', $paymentIntentId)->first();

            if (!$payment) {
                return view('payments.failed', ['message' => 'Payment not found']);
            }

            return view('payments.success', compact('payment'));
        } catch (\Exception $e) {
            return view('payments.failed', ['message' => 'Payment verification failed']);
        }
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
            } else {
                return response()->json(['status' => 'error'], 400);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error'], 400);
        }
    }

    /**
     * Show user's payment history
     */
    public function history(): View
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $payments = Payment::with(['user', 'invoice'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            $payments = Payment::where('user_id', $user->id)
                ->with('invoice')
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
            // Only admins can process refunds
            if (auth()->user()->role !== 'admin') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $request->validate([
                'amount' => 'nullable|numeric|min:0.01|max:' . $payment->amount,
                'reason' => 'required|string|max:255',
            ]);

            $refund = $this->stripeService->processRefund(
                $payment,
                $request->amount,
                $request->reason
            );

            return response()->json([
                'success' => true,
                'refund_id' => $refund->id,
                'amount' => $refund->amount / 100,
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
     * Generate invoice PDF
     */
    public function downloadInvoice(Invoice $invoice)
    {
        // Ensure user can only access their own invoices
        if ($invoice->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Generate PDF (you would implement PDF generation here)
        // For now, return a simple response
        return response()->download(/* PDF file path */);
    }

    /**
     * Show payment analytics (admin only)
     */
    public function analytics(): View
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Get payment statistics
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->sum('amount');
        $pendingPayments = Invoice::where('status', 'pending')->sum('amount');

        return view('payments.analytics', compact(
            'totalRevenue',
            'monthlyRevenue',
            'pendingPayments'
        ));
    }
}
