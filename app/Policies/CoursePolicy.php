<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'teacher', 'student']);
    }

    public function view(User $user, Course $course): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) || $course->teacher_id === $user->id || $course->co_teacher_id === $user->id || $course->schoolClass?->students()->where('users.id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    public function update(User $user, Course $course): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    public function delete(User $user, Course $course): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }
}
