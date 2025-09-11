<x-mail::message>
# New Assignment: {{ $assignment->title }} 📝

Hi {{ $student->name }},

A new assignment has been posted in your class!

## Assignment Details

**Title:** {{ $assignment->title }}
**Course:** {{ $assignment->course->name ?? 'N/A' }}
**Due Date:** {{ $assignment->due_date ? $assignment->due_date->format('M d, Y') : 'No due date' }}
**Points:** {{ $assignment->max_points ?? 'N/A' }}

@if($assignment->description)
## Description
{{ $assignment->description }}
@endif

@if($assignment->attachments && count($assignment->attachments) > 0)
## Attachments
@foreach($assignment->attachments as $attachment)
- [{{ $attachment['name'] }}]({{ $attachment['url'] }})
@endforeach
@endif

## Instructions
1. Review the assignment requirements carefully
2. Complete your work before the due date
3. Submit your assignment through the portal
4. Check your submission after uploading

**Submit your assignment here:** [{{ $url }}]({{ $url }})

Don't wait until the last minute! Start working on this assignment today.

Best regards,<br>
Your Teacher
</x-mail::message>
