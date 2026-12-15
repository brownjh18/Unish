@extends('emails.layouts.base')

@section('title', $title)
@section('preheader', \Illuminate\Support\Str::limit(strip_tags($message), 120))

@section('content')
    <p style="margin:0 0 16px;">
        <span style="display:inline-block;padding:5px 11px;border-radius:999px;background-color:#eef2ff;color:#4338ca;font-size:12px;font-weight:700;letter-spacing:0.3px;text-transform:uppercase;">Announcement</span>
    </p>

    <h1 style="margin:0 0 14px;font-size:26px;line-height:34px;font-weight:800;letter-spacing:-0.4px;color:#0f172a;">
        {{ $title }}
    </h1>

    <p style="margin:0 0 16px;">Hi {{ $user->name }},</p>

    <div style="margin:0 0 20px;padding:18px 20px;background-color:#f8fafc;border-left:4px solid #4f46e5;border-radius:0 12px 12px 0;color:#334155;">
        {!! nl2br(e($message)) !!}
    </div>

    @if ($user->role === 'student')
        <p style="margin:0 0 16px;">Please check your dashboard for any updates to your classes, assignments or results.</p>
    @elseif ($user->role === 'teacher')
        <p style="margin:0 0 16px;">Please review any updates that may affect your teaching responsibilities.</p>
    @elseif ($user->role === 'admin')
        <p style="margin:0 0 16px;">Please check the admin dashboard for any system updates or changes.</p>
    @endif

    <p style="margin:0 0 22px;">If you have questions about this announcement, contact your school administrator.</p>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 22px;">
        <tr>
            <td style="border-radius:12px;background-color:#4f46e5;">
                <a href="{{ url('/dashboard') }}" style="display:inline-block;padding:14px 26px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:12px;">
                    Open my dashboard
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:0;color:#64748b;font-size:13px;line-height:21px;">
        Thank you,<br>The {{ config('app.name', 'Unish') }} team
    </p>
@endsection
