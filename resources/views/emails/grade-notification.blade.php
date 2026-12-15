@extends('emails.layouts.base')

@php
    $studentName = is_object($student) ? ($student->name ?? 'there') : 'there';
    $assignmentTitle = is_object($assignment) ? ($assignment->title ?? 'Assignment') : 'Assignment';
    $courseName = is_object($assignment) ? (optional($assignment->course)->name ?? null) : null;
    $score = is_object($grade) ? ($grade->score ?? $grade->marks ?? null) : $grade;
@endphp

@section('title', 'Grade posted: '.$assignmentTitle)
@section('preheader', 'A grade has been posted for '.$assignmentTitle.'.')

@section('content')
    <p style="margin:0 0 16px;">
        <span style="display:inline-block;padding:5px 11px;border-radius:999px;background-color:#ecfdf5;color:#047857;font-size:12px;font-weight:700;letter-spacing:0.3px;text-transform:uppercase;">Grade posted</span>
    </p>

    <h1 style="margin:0 0 14px;font-size:26px;line-height:34px;font-weight:800;letter-spacing:-0.4px;color:#0f172a;">
        Your grade is ready
    </h1>

    <p style="margin:0 0 16px;">Hi {{ $studentName }},</p>
    <p style="margin:0 0 16px;">A grade has been posted for <strong>{{ $assignmentTitle }}</strong>{{ $courseName ? ' in '.$courseName : '' }}.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;">
        <tr>
            <td style="padding:18px 20px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;line-height:22px;color:#475569;">
                <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Assignment</span><br><strong style="color:#0f172a;">{{ $assignmentTitle }}</strong></p>
                @if ($courseName)
                    <p style="margin:0 0 8px;"><span style="color:#94a3b8;">Course</span><br><strong style="color:#0f172a;">{{ $courseName }}</strong></p>
                @endif
                <p style="margin:0;"><span style="color:#94a3b8;">Score</span><br><strong style="color:#047857;font-size:18px;">{{ $score !== null && $score !== '' ? $score : 'View in portal' }}</strong></p>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 22px;">Sign in to see the full feedback, your overall progress and any next steps from your teacher.</p>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 22px;">
        <tr>
            <td style="border-radius:12px;background-color:#4f46e5;">
                <a href="{{ $url }}" style="display:inline-block;padding:14px 26px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:12px;">
                    View my results
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:0;color:#64748b;font-size:13px;line-height:21px;">
        Keep going — every result is a step forward.
    </p>
@endsection
