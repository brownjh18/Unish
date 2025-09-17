<x-mail::message>
# Welcome to Unish, {{ $user->name }}! 🎓

Welcome to your school's digital portal! We're excited to have you join our learning community.

## Getting Started

**Your Account Details:**
- **Email:** {{ $user->email }}
- **Role:** {{ ucfirst($user->role) }}
- **Login URL:** [{{ $url }}]({{ $url }})

## What You Can Do

@if($user->role === 'student')
**As a Student:**
- View your class schedule and assignments
- Submit homework and track your progress
- Access study materials and resources
- View your grades and academic performance
- Communicate with teachers and classmates
@elseif($user->role === 'teacher')
**As a Teacher:**
- Create and manage courses and assignments
- Grade student submissions
- Track student progress and attendance
- Communicate with students and parents
- Access teaching resources and analytics
@elseif($user->role === 'admin')
**As a School Admin:**
- Manage teachers, students, and classes
- Oversee academic activities and performance
- Handle school finances and fee management
- Generate reports and analytics
- Configure school settings and policies
@endif

## Need Help?

If you have any questions or need assistance, please don't hesitate to contact your school administrator or our support team.

**Happy Learning!** 📚✨

Thanks,<br>
{{ config('app.name') }} Team
</x-mail::message>