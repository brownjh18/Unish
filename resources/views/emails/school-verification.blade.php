@extends('emails.layouts.base')

@php
    $isCode = $status === 'code';
    $isVerified = $status === 'verified';
    $isPending = $status === 'pending';
    $schoolName = $tenant->school_name ?? 'your school';
    $accent = $isVerified ? '#059669' : (($isPending || $isCode) ? '#4f46e5' : '#dc2626');
    $badgeBg = $isVerified ? '#ecfdf5' : (($isPending || $isCode) ? '#eef2ff' : '#fef2f2');
    $badgeText = $isVerified ? '#047857' : (($isPending || $isCode) ? '#4338ca' : '#b91c1c');
    $badgeLabel = $isVerified ? 'Verified' : ($isCode ? 'Verification code' : ($isPending ? 'Registration received' : 'Action needed'));
    $heading = $isCode
        ? 'Confirm your school email'
        : ($isVerified
            ? 'Your school is verified'
            : ($isPending ? 'We received your school registration' : 'Verification needs attention'));
    $preheader = $isCode
        ? 'Your Unish verification code is '.$code.'. It expires in '.$expiresInMinutes.' minutes.'
        : ($isVerified
            ? $schoolName.' is now verified on Unish. Essential functions are active.'
            : ($isPending
                ? 'Thanks for registering '.$schoolName.'. Here is what happens next.'
                : 'There is an update about the verification of '.$schoolName.' on Unish.'));
@endphp

@section('title', $heading.' · '.config('app.name', 'Unish'))
@section('preheader', $preheader)

@section('content')
    <p style="margin:0 0 16px;">
        <span style="display:inline-block;padding:5px 11px;border-radius:999px;background-color:{{ $badgeBg }};color:{{ $badgeText }};font-size:12px;font-weight:700;letter-spacing:0.3px;text-transform:uppercase;">
            {{ $badgeLabel }}
        </span>
    </p>

    <h1 style="margin:0 0 14px;font-size:26px;line-height:34px;font-weight:800;letter-spacing:-0.4px;color:#0f172a;">
        {{ $heading }}
    </h1>

    <p style="margin:0 0 16px;">
        Hello {{ $recipientName ? $recipientName.' team' : 'there' }},
    </p>

    @if ($isCode)
        <p style="margin:0 0 16px;">
            Thanks for registering <strong>{{ $schoolName }}</strong> on Unish. Enter this code on the verification
            page to confirm that <strong>{{ $tenant->email ?: 'your school email' }}</strong> belongs to your school.
        </p>

        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0;">
            <tr>
                <td align="center" style="padding:26px 20px;background-color:#f8fafc;border:2px dashed #c7d2fe;border-radius:16px;">
                    <p style="margin:0 0 10px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:12px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;color:#6366f1;">
                        Your verification code
                    </p>
                    <p style="margin:0;font-family:'Courier New',Courier,monospace;font-size:38px;line-height:46px;font-weight:700;letter-spacing:12px;color:#0f172a;">
                        {{ $code }}
                    </p>
                </td>
            </tr>
        </table>

        <p style="margin:0 0 16px;color:#64748b;font-size:13px;line-height:21px;">
            This code expires in {{ $expiresInMinutes }} minutes. If it expires, request a new one on the verification page.
        </p>

        <p style="margin:0 0 16px;color:#64748b;font-size:13px;line-height:21px;">
            If you did not register this school, you can safely ignore this email — nobody can finish the registration without the code.
        </p>
    @endif

    @if ($isVerified)
        <p style="margin:0 0 16px;">
            Good news. <strong>{{ $schoolName }}</strong> has been reviewed and verified by the Unish superadmin.
            Your workspace is now fully active and your team can start using every feature.
        </p>
    @elseif ($isPending)
        <p style="margin:0 0 16px;">
            Thanks for registering <strong>{{ $schoolName }}</strong>. This message confirms that we received your
            school details. Our superadmin team will review them before your workspace goes live.
        </p>
    @elseif (! $isCode)
        <p style="margin:0 0 16px;">
            We reviewed the registration for <strong>{{ $schoolName }}</strong> and could not verify it yet.
            Please check your school details or contact our team so we can help you get approved.
        </p>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;">
        <tr>
            <td style="padding:18px 20px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;line-height:22px;color:#475569;">
                <p style="margin:0 0 8px;"><span style="color:#94a3b8;">School</span><br><strong style="color:#0f172a;">{{ $schoolName }}</strong></p>
                <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Workspace</span><br><strong style="color:#0f172a;">{{ $tenant->domain ?: 'Not set' }}</strong></p>
                <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Status</span><br><strong style="color:{{ $accent }};">{{ $isCode ? 'Email confirmation pending' : ($isPending ? 'Pending review' : ucfirst($tenant->verification_status ?? $status)) }}</strong></p>
                @if ($tenant->verified_at)
                    <p style="margin:0;"><span style="color:#94a3b8;">Reviewed</span><br><strong style="color:#0f172a;">{{ $tenant->verified_at->format('F j, Y') }}</strong></p>
                @elseif ($isCode)
                    <p style="margin:0;"><span style="color:#94a3b8;">Code expires</span><br><strong style="color:#0f172a;">{{ now()->addMinutes($expiresInMinutes)->format('F j, Y g:i A') }}</strong></p>
                @elseif ($isPending)
                    <p style="margin:0;"><span style="color:#94a3b8;">Received</span><br><strong style="color:#0f172a;">{{ optional($tenant->created_at)->format('F j, Y') ?: now()->format('F j, Y') }}</strong></p>
                @endif
            </td>
        </tr>
    </table>

    @if ($isVerified)
        <p style="margin:0 0 10px;font-weight:700;color:#0f172a;">What you can do now</p>
        <ul style="margin:0 0 22px;padding-left:20px;">
            <li style="margin-bottom:6px;">Add your teachers, students and classes.</li>
            <li style="margin-bottom:6px;">Set up courses, assignments and exams.</li>
            <li style="margin-bottom:6px;">Split classes into custom streams such as S4-A and S4-B.</li>
            <li style="margin-bottom:6px;">Start tracking attendance, results and fees.</li>
        </ul>
    @elseif ($isPending)
        <p style="margin:0 0 10px;font-weight:700;color:#0f172a;">What happens next</p>
        <ol style="margin:0 0 22px;padding-left:20px;">
            <li style="margin-bottom:6px;">The superadmin reviews your school details.</li>
            <li style="margin-bottom:6px;">We email you as soon as your workspace is verified.</li>
            <li style="margin-bottom:6px;">You sign in and start setting up classes, staff and students.</li>
        </ol>
    @elseif ($isCode)
        <p style="margin:0 0 10px;font-weight:700;color:#0f172a;">What happens next</p>
        <ol style="margin:0 0 22px;padding-left:20px;">
            <li style="margin-bottom:6px;">Enter the code on the verification page.</li>
            <li style="margin-bottom:6px;">Choose your payment plan.</li>
            <li style="margin-bottom:6px;">The superadmin reviews your school and activates your workspace.</li>
        </ol>
    @endif

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:26px 0 22px;">
        <tr>
            <td style="border-radius:12px;background-color:#4f46e5;">
                <a href="{{ $loginUrl }}" style="display:inline-block;padding:14px 26px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:12px;">
                    {{ $isCode ? 'Continue registration' : ($isVerified ? 'Sign in to your school' : 'Sign in to your account') }}
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 6px;color:#64748b;font-size:13px;line-height:21px;">
        If the button does not work, copy and paste this link into your browser:
    </p>
    <p style="margin:0;font-size:13px;line-height:21px;word-break:break-all;">
        <a href="{{ $loginUrl }}" style="color:#4f46e5;text-decoration:none;">{{ $loginUrl }}</a>
    </p>

    <p style="margin:24px 0 0;color:#64748b;font-size:13px;line-height:21px;">
        Need a hand? Contact us at
        <a href="mailto:{{ $contactEmail }}" style="color:#4f46e5;text-decoration:none;font-weight:600;">{{ $contactEmail }}</a>.
    </p>
@endsection
