<?php

namespace App\Http\Controllers;

use App\Models\NotificationPreference;
use Illuminate\Http\Request;

class NotificationPreferenceController extends Controller
{
    public function edit()
    {
        $pref = NotificationPreference::firstOrCreate(['user_id' => auth()->id()]);

        return view('notifications.preferences', compact('pref'));
    }

    public function update(Request $request)
    {
        $pref = NotificationPreference::firstOrCreate(['user_id' => auth()->id()]);
        $pref->update([
            'email_assignments' => $request->boolean('email_assignments'),
            'email_grades' => $request->boolean('email_grades'),
            'email_payments' => $request->boolean('email_payments'),
            'email_announcements' => $request->boolean('email_announcements'),
            'sms_urgent' => $request->boolean('sms_urgent'),
        ]);

        return back()->with('success', 'Notification preferences updated.');
    }
}
