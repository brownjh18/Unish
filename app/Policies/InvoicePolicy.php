<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'student']);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) || $invoice->student_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }
}
