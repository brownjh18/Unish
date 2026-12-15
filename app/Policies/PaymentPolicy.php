<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'student']);
    }

    public function view(User $user, Payment $payment): bool
    {
        return in_array($user->role, ['admin', 'superadmin']) || $payment->invoice?->student_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin', 'student']);
    }

    public function refund(User $user, Payment $payment): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }
}
