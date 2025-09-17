<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFinanceController extends Controller
{
    public function index()
    {
        // Get financial overview
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = Payment::where('status', 'pending')->sum('amount');
        $overdueInvoices = Invoice::where('due_date', '<', now())
                                 ->whereDoesntHave('payments', function ($query) {
                                     $query->where('status', 'completed');
                                 })->count();

        $recentPayments = Payment::with('invoice.student')
                                ->orderBy('created_at', 'desc')
                                ->take(10)
                                ->get();

        $monthlyRevenue = Payment::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('SUM(amount) as total')
        )
        ->where('status', 'completed')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month', 'year')
        ->orderBy('month')
        ->get();

        return view('admin.finance.index', compact(
            'totalRevenue',
            'pendingPayments',
            'overdueInvoices',
            'recentPayments',
            'monthlyRevenue'
        ));
    }

    public function invoices()
    {
        $invoices = Invoice::with('student')->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.finance.invoices', compact('invoices'));
    }

    public function payments()
    {
        $payments = Payment::with(['invoice.student'])->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.finance.payments', compact('payments'));
    }

    public function createInvoice()
    {
        $students = User::where('role', 'student')->get();

        return view('admin.finance.create-invoice', compact('students'));
    }

    public function storeInvoice(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date|after:today',
            'items' => 'nullable|array',
            'items.*.description' => 'required|string|max:255',
            'items.*.amount' => 'required|numeric|min:0',
        ]);

        $invoice = Invoice::create([
            'student_id' => $request->student_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'unpaid',
            'items' => $request->items ?? [],
        ]);

        return redirect()->route('admin.finance.invoices')->with('success', 'Invoice created successfully.');
    }

    public function showInvoice(Invoice $invoice)
    {
        $invoice->load('student', 'payments');

        return view('admin.finance.show-invoice', compact('invoice'));
    }

    public function editInvoice(Invoice $invoice)
    {
        $students = User::where('role', 'student')->get();

        return view('admin.finance.edit-invoice', compact('invoice', 'students'));
    }

    public function updateInvoice(Request $request, Invoice $invoice)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,paid,overdue,cancelled',
            'items' => 'nullable|array',
            'items.*.description' => 'required|string|max:255',
            'items.*.amount' => 'required|numeric|min:0',
        ]);

        $invoice->update([
            'student_id' => $request->student_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'items' => $request->items ?? [],
        ]);

        return redirect()->route('admin.finance.invoices')->with('success', 'Invoice updated successfully.');
    }

    public function destroyInvoice(Invoice $invoice)
    {
        // Only allow deletion if no payments have been made
        if ($invoice->payments()->where('status', 'completed')->exists()) {
            return redirect()->back()->with('error', 'Cannot delete invoice with completed payments.');
        }

        $invoice->delete();

        return redirect()->route('admin.finance.invoices')->with('success', 'Invoice deleted successfully.');
    }

    public function processPayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,bank_transfer,mobile_money',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'reference' => $request->reference,
            'notes' => $request->notes,
            'status' => 'completed', // In real app, this might be pending until confirmed
            'processed_at' => now(),
        ]);

        // Update invoice status if fully paid
        $totalPaid = $invoice->payments()->where('status', 'completed')->sum('amount');
        if ($totalPaid >= $invoice->amount) {
            $invoice->update(['status' => 'paid']);
        }

        return redirect()->back()->with('success', 'Payment processed successfully.');
    }

    public function refundPayment(Payment $payment)
    {
        if ($payment->status !== 'completed') {
            return redirect()->back()->with('error', 'Only completed payments can be refunded.');
        }

        $payment->update([
            'status' => 'refunded',
            'refunded_at' => now(),
        ]);

        // Update invoice status if necessary
        $invoice = $payment->invoice;
        $totalPaid = $invoice->payments()->where('status', 'completed')->sum('amount');
        if ($totalPaid < $invoice->amount) {
            $invoice->update(['status' => 'unpaid']);
        }

        return redirect()->back()->with('success', 'Payment refunded successfully.');
    }

    public function analytics()
    {
        // Revenue analytics
        $monthlyRevenue = Payment::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('SUM(amount) as total')
        )
        ->where('status', 'completed')
        ->groupBy('month', 'year')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->take(12)
        ->get();

        // Payment method distribution
        $paymentMethods = Payment::select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
                                ->where('status', 'completed')
                                ->groupBy('payment_method')
                                ->get();

        // Outstanding payments
        $outstandingAmount = Invoice::where('status', 'unpaid')->sum('amount');
        $overdueAmount = Invoice::where('due_date', '<', now())
                               ->where('status', 'unpaid')
                               ->sum('amount');

        return view('admin.finance.analytics', compact(
            'monthlyRevenue',
            'paymentMethods',
            'outstandingAmount',
            'overdueAmount'
        ));
    }
}
