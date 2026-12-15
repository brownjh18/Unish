<?php

namespace App\Policies;

use App\Models\SchoolClass;
use App\Models\User;

class SchoolClassPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'teacher']);
    }

    public function view(User $user, SchoolClass $class): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) || $class->teacher_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    public function update(User $user, SchoolClass $class): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    public function delete(User $user, SchoolClass $class): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }
}
