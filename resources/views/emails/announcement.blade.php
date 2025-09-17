<x-mail::message>
# {{ $title }}

Hi {{ $user->name }},

## Important Announcement

{{ $message }}

@if($user->role === 'student')
**For Students:** Please check your dashboard for any updates related to your classes or assignments.
@elseif($user->role === 'teacher')
**For Teachers:** Please review any updates that may affect your teaching responsibilities.
@elseif($user->role === 'admin')
**For Administrators:** Please check the admin dashboard for system updates or changes.
@endif

If you have any questions about this announcement, please contact your school administrator.

Thank you for your attention.

Best regards,<br>
{{ config('app.name') }} Administration
</x-mail::message>
