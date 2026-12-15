<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'teacher', 'student']);
    }

    public function view(User $user, Assignment $assignment): bool
    {
        if (in_array($user->role, ['admin', 'superadmin'])) {
            return true;
        }
        if ($user->role === 'teacher') {
            return $assignment->course?->teacher_id === $user->id;
        }

        return $assignment->course?->schoolClass?->students()->where('users.id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'teacher']);
    }

    public function update(User $user, Assignment $assignment): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) || $assignment->course?->teacher_id === $user->id;
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) || $assignment->course?->teacher_id === $user->id;
    }
}
