<?php

namespace App\Policies;

use App\Models\Exam;
use App\Models\User;

class ExamPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'teacher', 'student']);
    }

    public function view(User $user, Exam $exam): bool
    {
        if (in_array($user->role, ['admin', 'superadmin'])) {
            return true;
        }
        if ($user->role === 'teacher') {
            return $exam->course?->teacher_id === $user->id;
        }

        return $exam->course?->schoolClass?->students()->where('users.id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'teacher']);
    }

    public function update(User $user, Exam $exam): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) || $exam->course?->teacher_id === $user->id;
    }

    public function delete(User $user, Exam $exam): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) || $exam->course?->teacher_id === $user->id;
    }
}
