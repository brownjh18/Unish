<?php

namespace App\Support;

use App\Mail\PortalNotificationMail;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class Notify
{
    public static function shouldSend(User $user, string $channel): bool
    {
        $pref = NotificationPreference::firstOrCreate(['user_id' => $user->id]);

        return (bool) ($pref->{$channel} ?? true);
    }

    public static function email(User $user, string $channel, string $subject, string $body): void
    {
        if (! self::shouldSend($user, $channel)) {
            return;
        }
        try {
            Mail::to($user->email)->send(new PortalNotificationMail($user, $subject, $body));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
