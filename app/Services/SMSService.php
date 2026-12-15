<?php

namespace App\Services;

use AfricasTalking\SDK\AfricasTalking;
use Illuminate\Support\Facades\Log;

class SMSService
{
    protected $AT;

    public function __construct()
    {
        $username = config('services.africastalking.username', env('AFRICASTALKING_USERNAME'));
        $apiKey = config('services.africastalking.api_key', env('AFRICASTALKING_API_KEY'));

        if ($username && $apiKey) {
            $this->AT = new AfricasTalking($username, $apiKey);
        }
    }

    /**
     * Send SMS to a single recipient
     */
    public function sendSMS($phoneNumber, $message)
    {
        try {
            if (! $this->AT) {
                Log::warning('Africa\'s Talking not configured');

                return false;
            }

            $sms = $this->AT->sms();
            $result = $sms->send([
                'to' => $this->formatPhoneNumber($phoneNumber),
                'message' => $message,
                'from' => config('services.africastalking.sender_id', env('AFRICASTALKING_SENDER_ID', 'UNISH')),
            ]);

            Log::info('SMS sent successfully', [
                'recipient' => $phoneNumber,
                'status' => $result['status'],
                'message_id' => $result['data']->SMSMessageData->Recipients[0]->messageId ?? null,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send SMS: '.$e->getMessage(), [
                'recipient' => $phoneNumber,
                'message' => substr($message, 0, 100).'...',
            ]);

            return false;
        }
    }

    /**
     * Send bulk SMS to multiple recipients
     */
    public function sendBulkSMS(array $recipients, $message)
    {
        $successCount = 0;
        $failureCount = 0;

        foreach ($recipients as $recipient) {
            if ($this->sendSMS($recipient, $message)) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }

        Log::info("Bulk SMS sent: {$successCount} success, {$failureCount} failures");

        return ['success' => $successCount, 'failed' => $failureCount];
    }

    /**
     * Send assignment notification via SMS
     */
    public function sendAssignmentNotification($phoneNumber, $assignmentTitle, $dueDate = null)
    {
        $message = "New assignment: {$assignmentTitle}";
        if ($dueDate) {
            $message .= ". Due: {$dueDate->format('M d, Y')}";
        }
        $message .= '. Login to view details.';

        return $this->sendSMS($phoneNumber, $message);
    }

    /**
     * Send grade notification via SMS
     */
    public function sendGradeNotification($phoneNumber, $subject, $grade, $remarks = null)
    {
        $message = "Grade posted for {$subject}: {$grade}";
        if ($remarks) {
            $message .= ". Note: {$remarks}";
        }

        return $this->sendSMS($phoneNumber, $message);
    }

    /**
     * Send payment reminder via SMS
     */
    public function sendPaymentReminder($phoneNumber, $amount, $dueDate)
    {
        $message = "Payment reminder: UGX {$amount} due by {$dueDate->format('M d, Y')}. Pay now to avoid penalties.";

        return $this->sendSMS($phoneNumber, $message);
    }

    /**
     * Send attendance alert via SMS
     */
    public function sendAttendanceAlert($phoneNumber, $studentName, $status, $date)
    {
        $message = "{$studentName} was marked {$status} on {$date->format('M d, Y')}.";

        return $this->sendSMS($phoneNumber, $message);
    }

    /**
     * Send welcome SMS to new users
     */
    public function sendWelcomeSMS($phoneNumber, $userName)
    {
        $message = "Welcome to Unish, {$userName}! Your school portal is ready. Visit the dashboard to get started.";

        return $this->sendSMS($phoneNumber, $message);
    }

    /**
     * Format phone number to international format
     */
    private function formatPhoneNumber($phoneNumber)
    {
        // Remove any spaces, dashes, or brackets
        $phoneNumber = preg_replace('/[\s\-\(\)]/', '', $phoneNumber);

        // If it starts with 0, replace with +256 (Uganda)
        if (strpos($phoneNumber, '0') === 0) {
            $phoneNumber = '+256'.substr($phoneNumber, 1);
        }

        // If it doesn't start with +, add +
        if (strpos($phoneNumber, '+') !== 0) {
            $phoneNumber = '+'.$phoneNumber;
        }

        return $phoneNumber;
    }

    /**
     * Check SMS balance
     */
    public function checkBalance()
    {
        try {
            if (! $this->AT) {
                return null;
            }

            $application = $this->AT->application();
            $result = $application->fetchApplicationData();

            return $result['data']->UserData->balance ?? null;
        } catch (\Exception $e) {
            Log::error('Failed to check SMS balance: '.$e->getMessage());

            return null;
        }
    }
}
