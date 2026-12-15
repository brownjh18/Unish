<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    public function view(User $user, User $model): bool
    {
        return $user->id === $model->id || in_array($user->role, ['admin', 'superadmin']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    public function update(User $user, User $model): bool
    {
        return $user->id === $model->id || in_array($user->role, ['admin', 'superadmin']);
    }

    public function delete(User $user, User $model): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) && $user->id !== $model->id;
    }
}
