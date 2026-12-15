<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function users(): StreamedResponse
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'superadmin']), 403);

        return $this->csv('users.csv', ['ID', 'Name', 'Email', 'Role', 'Created'], User::query()->select('id', 'name', 'email', 'role', 'created_at')->orderBy('id')->cursor(), fn ($u) => [$u->id, $u->name, $u->email, $u->role, $u->created_at]);
    }

    public function invoices(): StreamedResponse
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'superadmin']), 403);

        return $this->csv('invoices.csv', ['ID', 'Student', 'Amount', 'Status', 'Due Date', 'Description'], Invoice::with('student')->orderBy('id')->cursor(), fn ($i) => [$i->id, $i->student->name ?? '', $i->amount, $i->status, optional($i->due_date)->toDateString(), $i->description]);
    }

    public function payments(): StreamedResponse
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'superadmin']), 403);

        return $this->csv('payments.csv', ['ID', 'Invoice', 'Amount', 'Method', 'Status', 'Date'], Payment::orderBy('id')->cursor(), fn ($p) => [$p->id, $p->invoice_id, $p->amount, $p->payment_method, $p->status, $p->created_at]);
    }

    private function csv(string $name, array $headers, $rows, callable $map): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows, $map) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $map($row));
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv']);
    }
}
