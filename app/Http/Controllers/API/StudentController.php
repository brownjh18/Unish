<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Invoice;
use App\Models\LibraryResource;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Get student dashboard data
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Get student's classes
        $classes = $user->classes()->where('tenant_id', $tenantId)->get();

        // Get assignments for student's classes
        $assignments = Assignment::whereHas('course.schoolClass.students', function ($query) use ($user) {
            $query->where('student_id', $user->id);
        })
        ->with(['course.schoolClass', 'course.teacher'])
        ->where('tenant_id', $tenantId)
        ->get();

        // Get student's submissions
        $submissions = AssignmentSubmission::where('student_id', $user->id)
            ->with(['assignment.course'])
            ->get();

        // Performance statistics
        $totalAssignments = AssignmentSubmission::where('student_id', $user->id)->count();
        $gradedAssignments = AssignmentSubmission::where('student_id', $user->id)
            ->whereNotNull('grade')
            ->count();
        $averageGrade = AssignmentSubmission::where('student_id', $user->id)
            ->whereNotNull('grade')
            ->avg('grade');

        // Upcoming assignments (next 7 days)
        $upcomingAssignments = Assignment::whereHas('course.schoolClass.students', function ($query) use ($user) {
            $query->where('student_id', $user->id);
        })
        ->where('due_date', '>', now())
        ->where('due_date', '<=', now()->addDays(7))
        ->with(['course.schoolClass', 'course.teacher'])
        ->where('tenant_id', $tenantId)
        ->orderBy('due_date')
        ->get();

        // Pending payments
        $pendingInvoices = Invoice::where('student_id', $user->id)
            ->where('status', 'pending')
            ->where('tenant_id', $tenantId)
            ->sum('amount');

        // Recent notifications
        $recentNotifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'classes' => $classes,
                'assignments' => $assignments,
                'submissions' => $submissions,
                'totalAssignments' => $totalAssignments,
                'gradedAssignments' => $gradedAssignments,
                'averageGrade' => $averageGrade,
                'upcomingAssignments' => $upcomingAssignments,
                'pendingInvoices' => $pendingInvoices,
                'recentNotifications' => $recentNotifications,
            ]
        ]);
    }

    /**
     * Get student's assignments
     */
    public function assignments(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $assignments = Assignment::whereHas('course.schoolClass.students', function ($query) use ($user) {
            $query->where('student_id', $user->id);
        })
        ->with(['course.schoolClass', 'course.teacher', 'submissions' => function ($query) use ($user) {
            $query->where('student_id', $user->id);
        }])
        ->where('tenant_id', $tenantId)
        ->orderBy('due_date', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }

    /**
     * Submit assignment
     */
    public function submitAssignment(Request $request, Assignment $assignment)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if student has access to this assignment
        $hasAccess = $assignment->course->schoolClass->students()
            ->where('student_id', $user->id)
            ->exists();

        if (!$hasAccess) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this assignment.'
            ], 403);
        }

        $request->validate([
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png|max:10240',
        ]);

        // Get or create submission
        $submission = AssignmentSubmission::firstOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => $user->id
            ],
            ['tenant_id' => $tenantId]
        );

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments', $fileName, 'public');
            $submission->file_path = $filePath;
        }

        $submission->submitted_at = now();
        $submission->status = 'submitted';
        $submission->save();

        return response()->json([
            'success' => true,
            'data' => $submission,
            'message' => 'Assignment submitted successfully!'
        ]);
    }

    /**
     * Get student's courses
     */
    public function courses(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $courses = Course::whereHas('schoolClass.students', function ($query) use ($user) {
            $query->where('student_id', $user->id);
        })
        ->with(['schoolClass', 'teacher'])
        ->where('tenant_id', $tenantId)
        ->get();

        return response()->json([
            'success' => true,
            'data' => $courses
        ]);
    }

    /**
     * Get course details
     */
    public function showCourse(Request $request, Course $course)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Check if student has access to this course
        $hasAccess = $course->schoolClass->students()
            ->where('student_id', $user->id)
            ->exists();

        if (!$hasAccess) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this course.'
            ], 403);
        }

        $course->load(['schoolClass', 'teacher', 'assignments' => function ($query) use ($user) {
            $query->with(['submissions' => function ($subQuery) use ($user) {
                $subQuery->where('student_id', $user->id);
            }]);
        }]);

        return response()->json([
            'success' => true,
            'data' => $course
        ]);
    }

    /**
     * Get student's grades
     */
    public function grades(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        // Get all graded submissions
        $gradedSubmissions = AssignmentSubmission::where('student_id', $user->id)
            ->whereNotNull('grade')
            ->with(['assignment.course'])
            ->whereHas('assignment', function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId);
            })
            ->get();

        // Get pending submissions
        $pendingSubmissions = AssignmentSubmission::where('student_id', $user->id)
            ->whereNull('grade')
            ->with(['assignment.course'])
            ->whereHas('assignment', function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId);
            })
            ->get();

        // Calculate average grade
        $averageGrade = $gradedSubmissions->avg('grade');

        // Get courses for organization
        $courses = Course::whereHas('schoolClass.students', function ($query) use ($user) {
            $query->where('student_id', $user->id);
        })
        ->with('schoolClass')
        ->where('tenant_id', $tenantId)
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'gradedSubmissions' => $gradedSubmissions,
                'pendingSubmissions' => $pendingSubmissions,
                'averageGrade' => $averageGrade,
                'courses' => $courses,
            ]
        ]);
    }

    /**
     * Get student's fees/invoices
     */
    public function fees(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $invoices = Invoice::where('student_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->with('payments')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $invoices
        ]);
    }

    /**
     * Get invoice details
     */
    public function showInvoice(Request $request, Invoice $invoice)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        if ($invoice->student_id !== $user->id || $invoice->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this invoice.'
            ], 403);
        }

        $invoice->load('payments');

        return response()->json([
            'success' => true,
            'data' => $invoice
        ]);
    }

    /**
     * Pay invoice
     */
    public function payInvoice(Request $request, Invoice $invoice)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        if ($invoice->student_id !== $user->id || $invoice->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have access to this invoice.'
            ], 403);
        }

        if ($invoice->status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'This invoice is already paid.'
            ], 400);
        }

        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $invoice->amount,
            'payment_method' => 'required|string|in:card,bank_transfer,cash',
        ]);

        // Create payment record
        $payment = \App\Models\Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => 'TXN_' . time() . '_' . rand(1000, 9999),
            'status' => 'completed',
            'tenant_id' => $tenantId,
        ]);

        // Check if invoice is fully paid
        $totalPaid = $invoice->payments()->sum('amount');
        if ($totalPaid >= $invoice->amount) {
            $invoice->update(['status' => 'paid']);
        }

        return response()->json([
            'success' => true,
            'data' => $payment,
            'message' => 'Payment processed successfully!'
        ]);
    }

    /**
     * Get library resources
     */
    public function library(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $query = LibraryResource::where('tenant_id', $tenantId);

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $resources = $query->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $resources
        ]);
    }

    /**
     * Borrow library resource
     */
    public function borrowResource(Request $request, LibraryResource $resource)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        if ($resource->tenant_id !== $tenantId) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found.'
            ], 404);
        }

        // Check if resource is available
        if ($resource->status === 'borrowed') {
            return response()->json([
                'success' => false,
                'message' => 'This resource is currently borrowed by another student.'
            ], 400);
        }

        // Borrow the resource
        $resource->update([
            'borrowed_by' => $user->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14), // 2 weeks due date
            'status' => 'borrowed',
        ]);

        return response()->json([
            'success' => true,
            'data' => $resource,
            'message' => 'Resource borrowed successfully! Due date: ' . $resource->due_date->format('Y-m-d')
        ]);
    }

    /**
     * Get student's achievements
     */
    public function achievements(Request $request)
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $achievements = \App\Models\Achievement::where('student_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->orderBy('earned_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $achievements
        ]);
    }

    /**
     * Get student settings
     */
    public function settings(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * Update student settings
     */
    public function updateSettings(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $user->update($request->only([
            'name', 'email', 'phone_number', 'address', 'gender'
        ]));

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Profile updated successfully!'
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!\Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.'
            ], 400);
        }

        $user->update([
            'password' => \Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully!'
        ]);
    }

    /**
     * Upload profile picture
     */
    public function uploadProfilePicture(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && \Storage::disk('public')->exists($user->profile_picture)) {
                \Storage::disk('public')->delete($user->profile_picture);
            }

            $file = $request->file('profile_picture');
            $fileName = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profile-pictures', $fileName, 'public');

            $user->update(['profile_picture' => $filePath]);

            return response()->json([
                'success' => true,
                'data' => [
                    'profile_picture' => $filePath
                ],
                'message' => 'Profile picture updated successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No file uploaded'
        ], 400);
    }

    /**
     * Delete profile picture
     */
    public function deleteProfilePicture(Request $request)
    {
        $user = $request->user();

        if ($user->profile_picture && \Storage::disk('public')->exists($user->profile_picture)) {
            \Storage::disk('public')->delete($user->profile_picture);
            $user->update(['profile_picture' => null]);

            return response()->json([
                'success' => true,
                'message' => 'Profile picture removed successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No profile picture to remove'
        ], 400);
    }

    /**
     * Update preferences
     */
    public function updatePreferences(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'email_notifications' => 'nullable|boolean',
            'profile_visibility' => 'nullable|boolean',
            'timezone' => 'nullable|string|in:UTC,America/New_York,America/Chicago,America/Denver,America/Los_Angeles,Europe/London,Europe/Paris,Asia/Tokyo,Australia/Sydney,Africa/Kampala',
        ]);

        $preferences = [
            'email_notifications' => $request->has('email_notifications') ? true : false,
            'profile_visibility' => $request->has('profile_visibility') ? true : false,
            'timezone' => $request->input('timezone', 'Africa/Kampala'),
        ];

        $user->update($preferences);

        return response()->json([
            'success' => true,
            'message' => 'Preferences updated successfully!'
        ]);
    }
}