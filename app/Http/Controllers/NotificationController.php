<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $notifications = Notification::where('user_id', $user->id)
            ->where('tenant_id', $user->tenant_id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function getUnreadCount(): JsonResponse
    {
        $user = auth()->user();
        $count = Notification::where('user_id', $user->id)
            ->where('tenant_id', $user->tenant_id)
            ->unread()
            ->count();

        return response()->json(['count' => $count]);
    }

    public function getLatest(): JsonResponse
    {
        $user = auth()->user();
        $notifications = Notification::where('user_id', $user->id)
            ->where('tenant_id', $user->tenant_id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return response()->json([
            'notifications' => $notifications->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'read' => $notification->isRead(),
                    'created_at' => $notification->created_at->diffForHumans(),
                    'data' => $notification->data,
                ];
            })
        ]);
    }

    public function markAsRead($id): JsonResponse
    {
        $user = auth()->user();
        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->where('tenant_id', $user->tenant_id)
            ->first();

        if ($notification) {
            $notification->markAsRead();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    public function markAllAsRead(): JsonResponse
    {
        $user = auth()->user();
        Notification::where('user_id', $user->id)
            ->where('tenant_id', $user->tenant_id)
            ->unread()
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function destroy($id): JsonResponse
    {
        $user = auth()->user();
        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->where('tenant_id', $user->tenant_id)
            ->first();

        if ($notification) {
            $notification->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    // Static method to create notifications
    public static function createNotification($userId, $title, $message, $type = 'info', $data = null, $tenantId = null)
    {
        if (!$tenantId && auth()->check()) {
            $tenantId = auth()->user()->tenant_id;
        }

        return Notification::create([
            'user_id' => $userId,
            'tenant_id' => $tenantId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data,
        ]);
    }

    // Create notifications for assignment events
    public static function notifyAssignmentCreated($assignment, $course)
    {
        $students = $course->students ?? collect();

        foreach ($students as $student) {
            self::createNotification(
                $student->id,
                'New Assignment',
                "New assignment '{$assignment->title}' has been posted for {$course->name}",
                'assignment',
                ['assignment_id' => $assignment->id, 'course_id' => $course->id],
                $student->tenant_id
            );
        }
    }

    // Create notifications for exam events
    public static function notifyExamCreated($exam, $course)
    {
        $students = $course->students ?? collect();

        foreach ($students as $student) {
            self::createNotification(
                $student->id,
                'New Exam Scheduled',
                "Exam '{$exam->title}' has been scheduled for {$course->name} on " . $exam->exam_date->format('M d, Y'),
                'exam',
                ['exam_id' => $exam->id, 'course_id' => $course->id],
                $student->tenant_id
            );
        }
    }

    // Create notifications for grade updates
    public static function notifyGradeUpdated($submission, $assignment)
    {
        self::createNotification(
            $submission->student_id,
            'Grade Posted',
            "Your grade for '{$assignment->title}' has been posted: {$submission->grade}%",
            'grade',
            ['assignment_id' => $assignment->id, 'grade' => $submission->grade],
            $submission->student->tenant_id ?? null
        );
    }
}
