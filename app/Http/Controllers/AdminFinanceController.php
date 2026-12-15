<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\SchoolFee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFinanceController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', \App\Models\Invoice::class);
        // Get financial overview
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = Payment::where('status', 'pending')->sum('amount');
        $overdueInvoices = Invoice::where('due_date', '<', now())
            ->whereIn('status', ['pending', 'unpaid', 'overdue'])
            ->count();

        $recentPayments = Payment::with('invoice.student')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $monthlyRevenue = Payment::where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->get(['amount', 'created_at'])
            ->groupBy(fn ($p) => (int) $p->created_at->format('n'))
            ->map(fn ($items, $month) => (object) [
                'month' => (int) $month,
                'year' => (int) now()->year,
                'total' => (float) $items->sum('amount'),
            ])
            ->sortBy('month')
            ->values();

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
        $this->authorize('viewAny', Invoice::class);
        $invoices = Invoice::with('student')->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.finance.invoices', compact('invoices'));
    }

    public function payments()
    {
        $this->authorize('viewAny', Payment::class);
        $payments = Payment::with(['invoice.student'])->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.finance.payments', compact('payments'));
    }

    public function createInvoice()
    {
        $this->authorize('create', \App\Models\Invoice::class);
        $students = User::where('role', 'student')->where('tenant_id', auth()->user()->tenant_id)->get();

        return view('admin.finance.create-invoice', compact('students'));
    }

    public function storeInvoice(Request $request)
    {
        $this->authorize('create', Invoice::class);
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date|after:today',
            'items' => 'nullable|array',
            'items.*.description' => 'required|string|max:255',
            'items.*.amount' => 'required|numeric|min:0',
        ]);

        $student = User::where('id', $request->student_id)->where('tenant_id', auth()->user()->tenant_id)->firstOrFail();

        $invoice = Invoice::create([
            'tenant_id' => auth()->user()->tenant_id,
            'student_id' => $student->id,
            'description' => $request->description,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'pending',
            'items' => $request->items ?? [],
        ]);

        return redirect()->route('admin.finance.invoices')->with('success', 'Invoice created successfully.');
    }

    public function showInvoice(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load('student', 'payments');

        return view('admin.finance.show-invoice', compact('invoice'));
    }

    public function editInvoice(Invoice $invoice)
    {
        $this->authorize('update', $invoice);
        $students = User::where('role', 'student')->where('tenant_id', auth()->user()->tenant_id)->get();

        return view('admin.finance.edit-invoice', compact('invoice', 'students'));
    }

    public function updateInvoice(Request $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,unpaid,paid,overdue,cancelled',
            'items' => 'nullable|array',
            'items.*.description' => 'required|string|max:255',
            'items.*.amount' => 'required|numeric|min:0',
        ]);

        $student = User::where('id', $request->student_id)->where('tenant_id', auth()->user()->tenant_id)->firstOrFail();

        $invoice->update([
            'student_id' => $student->id,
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
        $this->authorize('delete', $invoice);
        // Only allow deletion if no payments have been made
        if ($invoice->payments()->where('status', 'completed')->exists()) {
            return redirect()->back()->with('error', 'Cannot delete invoice with completed payments.');
        }

        $invoice->delete();

        return redirect()->route('admin.finance.invoices')->with('success', 'Invoice deleted successfully.');
    }

    public function processPayment(Request $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);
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
        $this->authorize('refund', $payment);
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
            $invoice->update(['status' => 'pending']);
        }

        return redirect()->back()->with('success', 'Payment refunded successfully.');
    }

    public function analytics()
    {
        $this->authorize('viewAny', Invoice::class);
        // Revenue analytics
        $monthlyRevenue = Payment::where('status', 'completed')
            ->latest('created_at')
            ->get(['amount', 'created_at'])
            ->groupBy(fn ($p) => $p->created_at->format('Y-m'))
            ->map(fn ($items, $ym) => (object) [
                'month' => (int) substr($ym, 5, 2),
                'year' => (int) substr($ym, 0, 4),
                'total' => (float) $items->sum('amount'),
            ])
            ->sortByDesc(fn ($r) => sprintf('%04d-%02d', $r->year, $r->month))
            ->take(12)
            ->values();

        // Payment method distribution
        $paymentMethods = Payment::select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->where('status', 'completed')
            ->groupBy('payment_method')
            ->get();

        // Outstanding payments
        $outstandingAmount = Invoice::whereIn('status', ['pending', 'unpaid', 'overdue'])->sum('amount');
        $overdueAmount = Invoice::where('due_date', '<', now())
            ->whereIn('status', ['pending', 'unpaid', 'overdue'])
            ->sum('amount');

        return view('admin.finance.analytics', compact(
            'monthlyRevenue',
            'paymentMethods',
            'outstandingAmount',
            'overdueAmount'
        ));
    }

    public function fees()
    {
        $this->authorize('viewAny', Invoice::class);
        $fees = SchoolFee::with('schoolClass')->withCount('invoices')->latest()->get();
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.finance.fees.index', compact('fees', 'classes'));
    }

    public function createFee()
    {
        $this->authorize('create', Invoice::class);
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.finance.fees.create', compact('classes'));
    }

    public function storeFee(Request $request)
    {
        $this->authorize('create', Invoice::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'class_id' => 'nullable|exists:school_classes,id',
            'academic_year' => 'nullable|string|max:50',
            'term' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
            'generate_invoices' => 'nullable|boolean',
        ]);

        $fee = SchoolFee::create([
            'tenant_id' => auth()->user()->tenant_id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'amount' => $validated['amount'],
            'due_date' => $validated['due_date'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
            'academic_year' => $validated['academic_year'] ?? null,
            'term' => $validated['term'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'created_by' => auth()->id(),
        ]);

        if ($request->boolean('generate_invoices', true)) {
            $count = $this->generateInvoicesForFee($fee);

            return redirect()->route('admin.finance.fees.index')->with('success', "School fee created and {$count} invoice(s) generated.");
        }

        return redirect()->route('admin.finance.fees.index')->with('success', 'School fee created successfully.');
    }

    public function editFee(SchoolFee $schoolFee)
    {
        $this->authorize('update', Invoice::class);
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.finance.fees.edit', compact('schoolFee', 'classes'));
    }

    public function updateFee(Request $request, SchoolFee $schoolFee)
    {
        $this->authorize('update', Invoice::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'class_id' => 'nullable|exists:school_classes,id',
            'academic_year' => 'nullable|string|max:50',
            'term' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        $schoolFee->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'amount' => $validated['amount'],
            'due_date' => $validated['due_date'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
            'academic_year' => $validated['academic_year'] ?? null,
            'term' => $validated['term'] ?? null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()->route('admin.finance.fees.index')->with('success', 'School fee updated successfully.');
    }

    public function destroyFee(SchoolFee $schoolFee)
    {
        $this->authorize('delete', Invoice::class);
        $schoolFee->delete();

        return redirect()->route('admin.finance.fees.index')->with('success', 'School fee deleted.');
    }

    public function generateFeeInvoices(SchoolFee $schoolFee)
    {
        $this->authorize('update', Invoice::class);
        $count = $this->generateInvoicesForFee($schoolFee);

        return redirect()->route('admin.finance.fees.index')->with('success', "{$count} invoice(s) generated for {$schoolFee->name}.");
    }

    private function generateInvoicesForFee(SchoolFee $fee): int
    {
        $studentsQuery = User::where('role', 'student');
        if ($fee->tenant_id) {
            $studentsQuery->where('tenant_id', $fee->tenant_id);
        }
        if ($fee->class_id) {
            $studentsQuery->whereHas('classes', fn ($q) => $q->where('school_classes.id', $fee->class_id));
        }

        $students = $studentsQuery->get();
        $count = 0;

        foreach ($students as $student) {
            $exists = Invoice::where('student_id', $student->id)
                ->where('school_fee_id', $fee->id)
                ->exists();
            if ($exists) {
                continue;
            }

            Invoice::create([
                'tenant_id' => $fee->tenant_id ?? $student->tenant_id,
                'student_id' => $student->id,
                'school_fee_id' => $fee->id,
                'amount' => $fee->amount,
                'description' => $fee->name.($fee->term ? ' - '.$fee->term : '').($fee->academic_year ? ' ('.$fee->academic_year.')' : ''),
                'due_date' => $fee->due_date,
                'status' => 'pending',
                'items' => [
                    ['description' => $fee->name, 'amount' => (float) $fee->amount],
                ],
            ]);
            $count++;
        }

        return $count;
    }
}
