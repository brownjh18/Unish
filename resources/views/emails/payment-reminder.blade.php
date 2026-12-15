@extends('emails.layouts.base')

@php
    $amount = is_object($invoice) ? ($invoice->amount ?? null) : null;
    $description = is_object($invoice) ? ($invoice->description ?? null) : null;
    $dueDate = is_object($invoice) && $invoice->due_date ? $invoice->due_date : null;
    $status = is_object($invoice) ? ($invoice->status ?? null) : null;

    try {
        $formattedAmount = $amount !== null ? number_format((float) $amount, 2) : null;
    } catch (\Throwable $e) {
        $formattedAmount = null;
    }
@endphp

@section('title', 'Payment reminder')
@section('preheader', 'A friendly reminder about an outstanding balance on your school account.')

@section('content')
    <p style="margin:0 0 16px;">
        <span style="display:inline-block;padding:5px 11px;border-radius:999px;background-color:#fffbeb;color:#b45309;font-size:12px;font-weight:700;letter-spacing:0.3px;text-transform:uppercase;">Payment reminder</span>
    </p>

    <h1 style="margin:0 0 14px;font-size:26px;line-height:34px;font-weight:800;letter-spacing:-0.4px;color:#0f172a;">
        A quick reminder about your balance
    </h1>

    <p style="margin:0 0 16px;">Hi {{ $user->name }},</p>
    <p style="margin:0 0 16px;">
        This is a friendly reminder about an outstanding payment on your account at <strong>{{ $schoolName }}</strong>.
        Settling it on time keeps your access to classes, results and resources uninterrupted.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;">
        <tr>
            <td style="padding:18px 20px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;line-height:22px;color:#475569;">
                @if ($formattedAmount !== null)
                    <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Amount due</span><br><strong style="color:#0f172a;font-size:20px;">{{ $formattedAmount }}</strong></p>
                @endif
                @if ($description)
                    <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Description</span><br><strong style="color:#0f172a;">{{ $description }}</strong></p>
                @endif
                @if ($dueDate)
                    <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Due date</span><br><strong style="color:#b45309;">{{ $dueDate instanceof \DateTimeInterface ? $dueDate->format('F j, Y') : $dueDate }}</strong></p>
                @endif
                <p style="margin:0;"><span style="color:#94a3b8;">Status</span><br><strong style="color:#0f172a;">{{ $status ? ucfirst($status) : 'Outstanding' }}</strong></p>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 10px;font-weight:700;color:#0f172a;">How to settle it</p>
    <ol style="margin:0 0 24px;padding-left:20px;">
        <li style="margin-bottom:6px;">Sign in to your school dashboard.</li>
        <li style="margin-bottom:6px;">Open the fees and invoices section.</li>
        <li style="margin-bottom:6px;">Follow the payment instructions shown on the invoice.</li>
        <li style="margin-bottom:6px;">Keep the receipt for your records.</li>
    </ol>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 22px;">
        <tr>
            <td style="border-radius:12px;background-color:#4f46e5;">
                <a href="{{ $url }}" style="display:inline-block;padding:14px 26px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:12px;">
                    View my invoices
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:0;color:#64748b;font-size:13px;line-height:21px;">
        Already paid? You can ignore this reminder. If something looks wrong, contact your school administrator or reply to this email.
    </p>
@endsection
