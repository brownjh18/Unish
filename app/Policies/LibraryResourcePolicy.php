<?php

namespace App\Policies;

use App\Models\LibraryResource;
use App\Models\User;

class LibraryResourcePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'teacher', 'student']);
    }

    public function view(User $user, LibraryResource $resource): bool
    {
        if ($user->role === 'superadmin') return true;
        if ($resource->is_global) {
            $tenant = $user->tenant_id ? \App\Models\Tenant::find($user->tenant_id) : null;
            if (! $tenant) return false;
            $level = $tenant->school_level; $cat = $tenant->school_category; $isIntl = in_array($cat, ['international','both']);
            if (in_array($resource->target_school_level, [$level, 'all'])) return true;
            if ($resource->target_school_level === 'primary_international' && $level === 'primary' && $isIntl) return true;
            if ($resource->target_school_level === 'secondary_international' && $level === 'secondary' && $isIntl) return true;
            if ($resource->target_school_level === 'international' && in_array($level, ['primary','secondary']) && $isIntl) return true;
            return false;
        }
        return $resource->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'teacher']);
    }

    public function update(User $user, LibraryResource $resource): bool
    {
        if ($user->role === 'superadmin') return (bool) $resource->is_global;
        if ($user->role === 'admin') return !$resource->is_global && $resource->tenant_id === $user->tenant_id;
        return !$resource->is_global && $resource->uploaded_by === $user->id;
    }

    public function delete(User $user, LibraryResource $resource): bool
    {
        return $this->update($user, $resource);
    }
}
