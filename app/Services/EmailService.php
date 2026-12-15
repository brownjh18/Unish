<?php

namespace App\Services;

use App\Mail\AssignmentNotification;
use App\Mail\GradeNotification;
use App\Mail\PaymentReminder;
use App\Mail\WelcomeEmail;
use App\Models\Assignment;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    /**
     * Send welcome email to new user
     */
    public function sendWelcomeEmail(User $user)
    {
        try {
            Mail::to($user->email)->send(new WelcomeEmail($user));

            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send welcome email: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Send assignment notification to students
     */
    public function sendAssignmentNotification(Assignment $assignment, User $student)
    {
        try {
            Mail::to($student->email)->send(new AssignmentNotification($assignment, $student));

            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send assignment notification: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Send grade notification to student
     */
    public function sendGradeNotification(User $student, $grade, $assignment = null)
    {
        try {
            Mail::to($student->email)->send(new GradeNotification($student, $grade, $assignment));

            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send grade notification: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Send payment reminder to student/parent
     */
    public function sendPaymentReminder(User $user, $invoice)
    {
        try {
            Mail::to($user->email)->send(new PaymentReminder($user, $invoice));

            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to send payment reminder: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Send bulk assignment notifications to all students in a class
     */
    public function sendBulkAssignmentNotifications(Assignment $assignment, $students)
    {
        $successCount = 0;
        $failureCount = 0;

        foreach ($students as $student) {
            if ($this->sendAssignmentNotification($assignment, $student)) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }

        \Log::info("Bulk assignment notifications sent: {$successCount} success, {$failureCount} failures");

        return ['success' => $successCount, 'failed' => $failureCount];
    }
}
