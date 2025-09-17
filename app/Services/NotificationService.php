<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Send a notification to a user
     */
    public function sendNotification(User $user, string $title, string $message, string $type = 'general', array $data = [])
    {
        return Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data,
        ]);
    }

    /**
     * Send assignment notification to student
     */
    public function sendAssignmentNotification(User $student, $assignment, string $type = 'assignment_created')
    {
        $messages = [
            'assignment_created' => "New assignment '{$assignment->title}' has been posted in {$assignment->course->name}",
            'assignment_due' => "Assignment '{$assignment->title}' is due soon",
            'assignment_graded' => "Your assignment '{$assignment->title}' has been graded",
        ];

        $title = match($type) {
            'assignment_created' => 'New Assignment',
            'assignment_due' => 'Assignment Due Soon',
            'assignment_graded' => 'Assignment Graded',
            default => 'Assignment Update',
        };

        return $this->sendNotification($student, $title, $messages[$type] ?? $messages['assignment_created'], $type, [
            'assignment_id' => $assignment->id,
            'course_id' => $assignment->course_id,
        ]);
    }

    /**
     * Send exam notification to student
     */
    public function sendExamNotification(User $student, $exam, string $type = 'exam_scheduled')
    {
        $messages = [
            'exam_scheduled' => "New exam '{$exam->title}' has been scheduled for {$exam->exam_date->format('M j, Y')}",
            'exam_reminder' => "Exam '{$exam->title}' is tomorrow",
            'exam_graded' => "Your exam results for '{$exam->title}' are now available",
        ];

        $title = match($type) {
            'exam_scheduled' => 'New Exam Scheduled',
            'exam_reminder' => 'Exam Reminder',
            'exam_graded' => 'Exam Results Available',
            default => 'Exam Update',
        };

        return $this->sendNotification($student, $title, $messages[$type] ?? $messages['exam_scheduled'], $type, [
            'exam_id' => $exam->id,
            'course_id' => $exam->course_id,
        ]);
    }

    /**
     * Send payment confirmation notification
     */
    public function sendPaymentConfirmation(User $user, $payment)
    {
        $title = 'Payment Successful';
        $message = "Your payment of {$payment->amount} {$payment->currency} has been processed successfully.";

        return $this->sendNotification($user, $title, $message, 'payment', [
            'payment_id' => $payment->id,
            'invoice_id' => $payment->invoice_id,
            'amount' => $payment->amount,
        ]);
    }

    /**
     * Send fee reminder notification
     */
    public function sendFeeReminder(User $user, $invoice)
    {
        $title = 'Fee Payment Reminder';
        $message = "You have an outstanding payment of {$invoice->amount} {$invoice->currency} for {$invoice->description}.";

        return $this->sendNotification($user, $title, $message, 'fee_reminder', [
            'invoice_id' => $invoice->id,
            'amount' => $invoice->amount,
        ]);
    }

    /**
     * Send notification to all students in a class
     */
    public function sendToClass($class, string $title, string $message, string $type = 'announcement', array $data = [])
    {
        $students = $class->students;

        foreach ($students as $student) {
            $this->sendNotification($student, $title, $message, $type, $data);
        }
    }

    /**
     * Send notification to all students in a course
     */
    public function sendToCourse($course, string $title, string $message, string $type = 'announcement', array $data = [])
    {
        $students = $course->schoolClass->students;

        foreach ($students as $student) {
            $this->sendNotification($student, $title, $message, $type, $data);
        }
    }

    /**
     * Get unread notification count for user
     */
    public function getUnreadCount(User $user)
    {
        return $user->notifications()->unread()->count();
    }

    /**
     * Mark all notifications as read for user
     */
    public function markAllAsRead(User $user)
    {
        return $user->notifications()->unread()->update(['read_at' => now()]);
    }
}