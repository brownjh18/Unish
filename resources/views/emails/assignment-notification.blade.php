@extends('emails.layouts.base')

@section('title', 'New assignment: '.$assignment->title)
@section('preheader', 'A new assignment has been posted in '.(optional($assignment->course)->name ?? 'your class').'.')

@section('content')
    <p style="margin:0 0 16px;">
        <span style="display:inline-block;padding:5px 11px;border-radius:999px;background-color:#eef2ff;color:#4338ca;font-size:12px;font-weight:700;letter-spacing:0.3px;text-transform:uppercase;">New assignment</span>
    </p>

    <h1 style="margin:0 0 14px;font-size:26px;line-height:34px;font-weight:800;letter-spacing:-0.4px;color:#0f172a;">
        {{ $assignment->title }}
    </h1>

    <p style="margin:0 0 16px;">Hi {{ $student->name }},</p>
    <p style="margin:0 0 16px;">A new assignment has been posted in your class. Here are the details.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;">
        <tr>
            <td style="padding:18px 20px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;line-height:22px;color:#475569;">
                <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Course</span><br><strong style="color:#0f172a;">{{ optional($assignment->course)->name ?? 'N/A' }}</strong></p>
                <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Due date</span><br><strong style="color:#0f172a;">{{ $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date)->format('F j, Y') : 'No due date' }}</strong></p>
                <p style="margin:0;"><span style="color:#94a3b8;">Points</span><br><strong style="color:#0f172a;">{{ $assignment->max_points ?? 'N/A' }}</strong></p>
            </td>
        </tr>
    </table>

    @if ($assignment->description)
        <p style="margin:0 0 8px;font-weight:700;color:#0f172a;">Description</p>
        <div style="margin:0 0 20px;padding:16px 18px;background-color:#f8fafc;border-radius:12px;color:#334155;">
            {!! nl2br(e($assignment->description)) !!}
        </div>
    @endif

    @if ($assignment->attachments && count($assignment->attachments) > 0)
        <p style="margin:0 0 8px;font-weight:700;color:#0f172a;">Attachments</p>
        <ul style="margin:0 0 20px;padding-left:20px;">
            @foreach ($assignment->attachments as $attachment)
                <li style="margin-bottom:6px;">
                    <a href="{{ $attachment['url'] }}" style="color:#4f46e5;text-decoration:none;">{{ $attachment['name'] }}</a>
                </li>
            @endforeach
        </ul>
    @endif

    <p style="margin:0 0 10px;font-weight:700;color:#0f172a;">Before you submit</p>
    <ol style="margin:0 0 24px;padding-left:20px;">
        <li style="margin-bottom:6px;">Review the requirements carefully.</li>
        <li style="margin-bottom:6px;">Complete your work before the due date.</li>
        <li style="margin-bottom:6px;">Upload your submission through the portal.</li>
        <li style="margin-bottom:6px;">Confirm your submission was received.</li>
    </ol>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 22px;">
        <tr>
            <td style="border-radius:12px;background-color:#4f46e5;">
                <a href="{{ $url }}" style="display:inline-block;padding:14px 26px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:12px;">
                    Open the assignment
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:0;color:#64748b;font-size:13px;line-height:21px;">
        Don't wait until the last minute — start early and reach out to your teacher if anything is unclear.
    </p>
@endsection
