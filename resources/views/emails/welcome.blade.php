@extends('emails.layouts.base')

@section('title', 'Welcome to Unish')
@section('preheader', 'Your Unish account is ready. Here is how to get started.')

@section('content')
    <p style="margin:0 0 16px;">
        <span style="display:inline-block;padding:5px 11px;border-radius:999px;background-color:#eef2ff;color:#4338ca;font-size:12px;font-weight:700;letter-spacing:0.3px;text-transform:uppercase;">Welcome aboard</span>
    </p>

    <h1 style="margin:0 0 14px;font-size:26px;line-height:34px;font-weight:800;letter-spacing:-0.4px;color:#0f172a;">
        Welcome to Unish, {{ $user->name }}
    </h1>

    <p style="margin:0 0 16px;">
        Your account is ready. Unish brings your classes, assignments, attendance, results and fees into one calm, connected workspace.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;">
        <tr>
            <td style="padding:18px 20px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;line-height:22px;color:#475569;">
                <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Email</span><br><strong style="color:#0f172a;">{{ $user->email }}</strong></p>
                <p style="margin:0;"><span style="color:#94a3b8;">Role</span><br><strong style="color:#0f172a;">{{ ucfirst($user->role) }}</strong></p>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 10px;font-weight:700;color:#0f172a;">What you can do</p>
    <ul style="margin:0 0 24px;padding-left:20px;">
        @if ($user->role === 'student')
            <li style="margin-bottom:6px;">View your timetable, assignments and results.</li>
            <li style="margin-bottom:6px;">Submit homework and download learning resources.</li>
            <li style="margin-bottom:6px;">Track your progress throughout the term.</li>
        @elseif ($user->role === 'teacher')
            <li style="margin-bottom:6px;">Create courses, assignments and exams.</li>
            <li style="margin-bottom:6px;">Mark attendance and grade submissions.</li>
            <li style="margin-bottom:6px;">Share resources and follow student progress.</li>
        @else
            <li style="margin-bottom:6px;">Manage classes, streams, teachers and students.</li>
            <li style="margin-bottom:6px;">Oversee academics, attendance and results.</li>
            <li style="margin-bottom:6px;">Handle fees, invoices and school-wide communication.</li>
        @endif
    </ul>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 22px;">
        <tr>
            <td style="border-radius:12px;background-color:#4f46e5;">
                <a href="{{ $url }}" style="display:inline-block;padding:14px 26px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:12px;">
                    Open my dashboard
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:0;color:#64748b;font-size:13px;line-height:21px;">
        If you did not create this account, you can safely ignore this email or contact
        <a href="mailto:{{ config('mail.from.address', 'brownjh18@gmail.com') }}" style="color:#4f46e5;text-decoration:none;font-weight:600;">{{ config('mail.from.address', 'brownjh18@gmail.com') }}</a>.
    </p>
@endsection
