<?php

namespace Database\Seeders;

use App\Http\Controllers\NotificationController;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        // Get some users to create notifications for
        $students = User::where('role', 'student')->take(5)->get();
        $teachers = User::where('role', 'teacher')->take(3)->get();
        $admins = User::where('role', 'admin')->take(2)->get();

        $allUsers = $students->merge($teachers)->merge($admins);

        // Create sample notifications
        $notifications = [
            [
                'title' => 'Welcome to Unish!',
                'message' => 'Welcome to the Unish School Portal. Get started by exploring your dashboard and courses.',
                'type' => 'info',
            ],
            [
                'title' => 'New Assignment Posted',
                'message' => 'A new assignment has been posted in your Mathematics course. Due date: Tomorrow',
                'type' => 'assignment',
            ],
            [
                'title' => 'Exam Scheduled',
                'message' => 'Your Physics exam is scheduled for next week. Please prepare accordingly.',
                'type' => 'exam',
            ],
            [
                'title' => 'Grade Posted',
                'message' => 'Your grade for the recent assignment has been posted. Check your grades section.',
                'type' => 'grade',
            ],
            [
                'title' => 'System Maintenance',
                'message' => 'The system will undergo maintenance tonight from 2 AM to 4 AM. Some features may be unavailable.',
                'type' => 'warning',
            ],
            [
                'title' => 'Payment Reminder',
                'message' => 'Your school fees payment is due in 3 days. Please complete the payment to avoid late fees.',
                'type' => 'info',
            ],
            [
                'title' => 'New Course Material',
                'message' => 'New study materials have been uploaded to your Chemistry course.',
                'type' => 'success',
            ],
            [
                'title' => 'Profile Update Required',
                'message' => 'Please update your profile information to ensure we have your current contact details.',
                'type' => 'warning',
            ],
        ];

        foreach ($allUsers as $user) {
            // Create 2-4 random notifications for each user
            $numNotifications = rand(2, 4);

            for ($i = 0; $i < $numNotifications; $i++) {
                $notification = $notifications[array_rand($notifications)];

                NotificationController::createNotification(
                    $user->id,
                    $notification['title'],
                    $notification['message'],
                    $notification['type'],
                    null,
                    $user->tenant_id
                );
            }
        }

        $this->command->info('Sample notifications created successfully!');
    }
}