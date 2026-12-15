<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    protected $fillable = ['user_id', 'email_assignments', 'email_grades', 'email_payments', 'email_announcements', 'sms_urgent'];

    protected $casts = [
        'email_assignments' => 'boolean',
        'email_grades' => 'boolean',
        'email_payments' => 'boolean',
        'email_announcements' => 'boolean',
        'sms_urgent' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
