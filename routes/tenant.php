<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Comprehensive routing for all Unish portal functionality.
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {

    // Authentication Routes
    require __DIR__.'/auth.php';

    // Public Routes
    Route::get('/', function () {
        return view('tenant.welcome');
    })->name('tenant.home');

    // Protected Routes
    Route::middleware('auth')->group(function () {

        // Profile Management
        Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

        // Role-based Dashboard Routing
        Route::get('/dashboard', function () {
            $user = auth()->user();

            switch ($user->role) {
                case 'admin':
                    return app(App\Http\Controllers\Admin\DashboardController::class)->index();
                case 'teacher':
                    return app(App\Http\Controllers\Teacher\DashboardController::class)->index();
                case 'student':
                    return app(App\Http\Controllers\Student\DashboardController::class)->index();
                default:
                    return view('dashboard');
            }
        })->name('dashboard');

        // Admin Routes
        Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
            // User Management
            Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('users.index');
            Route::get('/users/create', [App\Http\Controllers\AdminController::class, 'createUser'])->name('users.create');
            Route::post('/users', [App\Http\Controllers\AdminController::class, 'storeUser'])->name('users.store');
            Route::get('/users/{user}/edit', [App\Http\Controllers\AdminController::class, 'editUser'])->name('users.edit');
            Route::put('/users/{user}', [App\Http\Controllers\AdminController::class, 'updateUser'])->name('users.update');
            Route::delete('/users/{user}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('users.destroy');

            // Bulk Operations
            Route::post('/users/bulk-delete', [App\Http\Controllers\AdminController::class, 'bulkDeleteUsers'])->name('users.bulk-delete');
            Route::post('/users/bulk-assign-role', [App\Http\Controllers\AdminController::class, 'bulkAssignRole'])->name('users.bulk-assign-role');

            // Password Management
            Route::get('/users/{user}/change-password', [App\Http\Controllers\AdminController::class, 'changePassword'])->name('users.change-password');
            Route::put('/users/{user}/update-password', [App\Http\Controllers\AdminController::class, 'updatePassword'])->name('users.update-password');

            // Class Management
            Route::get('/classes', [App\Http\Controllers\Admin\DashboardController::class, 'classes'])->name('classes.index');
            Route::get('/classes/create', [App\Http\Controllers\Admin\DashboardController::class, 'createClass'])->name('classes.create');
            Route::post('/classes', [App\Http\Controllers\Admin\DashboardController::class, 'storeClass'])->name('classes.store');
            Route::get('/classes/{class}/edit', [App\Http\Controllers\Admin\DashboardController::class, 'editClass'])->name('classes.edit');
            Route::put('/classes/{class}', [App\Http\Controllers\Admin\DashboardController::class, 'updateClass'])->name('classes.update');
            Route::delete('/classes/{class}', [App\Http\Controllers\Admin\DashboardController::class, 'deleteClass'])->name('classes.destroy');

            // Course Management
            Route::get('/courses', [App\Http\Controllers\Admin\DashboardController::class, 'courses'])->name('courses.index');
            Route::get('/courses/create', [App\Http\Controllers\Admin\DashboardController::class, 'createCourse'])->name('courses.create');
            Route::post('/courses', [App\Http\Controllers\Admin\DashboardController::class, 'storeCourse'])->name('courses.store');
            Route::get('/courses/{course}/edit', [App\Http\Controllers\Admin\DashboardController::class, 'editCourse'])->name('courses.edit');
            Route::put('/courses/{course}', [App\Http\Controllers\Admin\DashboardController::class, 'updateCourse'])->name('courses.update');
            Route::delete('/courses/{course}', [App\Http\Controllers\Admin\DashboardController::class, 'deleteCourse'])->name('courses.destroy');

            // Grading Scales
            Route::get('/grading-scales', [App\Http\Controllers\Admin\GradingController::class, 'index'])->name('grading-scales.index');
            Route::get('/grading-scales/create', [App\Http\Controllers\Admin\GradingController::class, 'create'])->name('grading-scales.create');
            Route::post('/grading-scales', [App\Http\Controllers\Admin\GradingController::class, 'store'])->name('grading-scales.store');
            Route::get('/grading-scales/{gradingScale}/edit', [App\Http\Controllers\Admin\GradingController::class, 'edit'])->name('grading-scales.edit');
            Route::put('/grading-scales/{gradingScale}', [App\Http\Controllers\Admin\GradingController::class, 'update'])->name('grading-scales.update');
            Route::delete('/grading-scales/{gradingScale}', [App\Http\Controllers\Admin\GradingController::class, 'destroy'])->name('grading-scales.destroy');
            Route::post('/grading-scales/{gradingScale}/set-default', [App\Http\Controllers\Admin\GradingController::class, 'setDefault'])->name('grading-scales.set-default');
            Route::post('/grading-scales/create-preset', [App\Http\Controllers\Admin\GradingController::class, 'createPreset'])->name('grading-scales.create-preset');

            // Finance Management
            Route::get('/finance', [App\Http\Controllers\Admin\FinanceController::class, 'index'])->name('finance.index');
            Route::get('/finance/invoices', [App\Http\Controllers\Admin\FinanceController::class, 'invoices'])->name('finance.invoices');
            Route::get('/finance/payments', [App\Http\Controllers\Admin\FinanceController::class, 'payments'])->name('finance.payments');
            Route::get('/finance/create-invoice', [App\Http\Controllers\Admin\FinanceController::class, 'createInvoice'])->name('finance.create-invoice');
            Route::post('/finance/invoices', [App\Http\Controllers\Admin\FinanceController::class, 'storeInvoice'])->name('finance.store-invoice');
            Route::get('/finance/invoices/{invoice}', [App\Http\Controllers\Admin\FinanceController::class, 'showInvoice'])->name('finance.show-invoice');
            Route::get('/finance/invoices/{invoice}/edit', [App\Http\Controllers\Admin\FinanceController::class, 'editInvoice'])->name('finance.edit-invoice');
            Route::put('/finance/invoices/{invoice}', [App\Http\Controllers\Admin\FinanceController::class, 'updateInvoice'])->name('finance.update-invoice');
            Route::delete('/finance/invoices/{invoice}', [App\Http\Controllers\Admin\FinanceController::class, 'destroyInvoice'])->name('finance.destroy-invoice');
            Route::post('/finance/invoices/{invoice}/process-payment', [App\Http\Controllers\Admin\FinanceController::class, 'processPayment'])->name('finance.process-payment');
            Route::post('/finance/payments/{payment}/refund', [App\Http\Controllers\Admin\FinanceController::class, 'refundPayment'])->name('finance.refund-payment');
            Route::get('/finance/analytics', [App\Http\Controllers\Admin\FinanceController::class, 'analytics'])->name('finance.analytics');

            // Analytics
            Route::get('/analytics', [App\Http\Controllers\Admin\DashboardController::class, 'analytics'])->name('analytics');
        });

        // Teacher Routes
        Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
            // Class Management
            Route::get('/classes', [App\Http\Controllers\Teacher\DashboardController::class, 'classes'])->name('classes.index');
            Route::get('/classes/{class}', [App\Http\Controllers\Teacher\DashboardController::class, 'showClass'])->name('classes.show');

            // Assignments
            Route::get('/assignments', [App\Http\Controllers\TeacherAssignmentController::class, 'index'])->name('assignments.index');
            Route::get('/assignments/create', [App\Http\Controllers\TeacherAssignmentController::class, 'create'])->name('assignments.create');
            Route::post('/assignments', [App\Http\Controllers\TeacherAssignmentController::class, 'store'])->name('assignments.store');
            Route::get('/assignments/{assignment}', [App\Http\Controllers\TeacherAssignmentController::class, 'show'])->name('assignments.show');
            Route::get('/assignments/{assignment}/edit', [App\Http\Controllers\TeacherAssignmentController::class, 'edit'])->name('assignments.edit');
            Route::put('/assignments/{assignment}', [App\Http\Controllers\TeacherAssignmentController::class, 'update'])->name('assignments.update');
            Route::delete('/assignments/{assignment}', [App\Http\Controllers\TeacherAssignmentController::class, 'destroy'])->name('assignments.destroy');
            Route::get('/assignments/{assignment}/submissions', [App\Http\Controllers\TeacherAssignmentController::class, 'submissions'])->name('assignments.submissions');
            Route::post('/assignments/{assignment}/submissions/{submission}/grade', [App\Http\Controllers\TeacherAssignmentController::class, 'gradeSubmission'])->name('assignments.grade');
            Route::get('/assignments/{assignment}/submissions/{submission}/download', [App\Http\Controllers\TeacherAssignmentController::class, 'downloadSubmission'])->name('assignments.download-submission');

            // Exams
            Route::get('/exams', [App\Http\Controllers\TeacherExamController::class, 'index'])->name('exams.index');
            Route::get('/exams/create', [App\Http\Controllers\TeacherExamController::class, 'create'])->name('exams.create');
            Route::post('/exams', [App\Http\Controllers\TeacherExamController::class, 'store'])->name('exams.store');
            Route::get('/exams/{exam}', [App\Http\Controllers\TeacherExamController::class, 'show'])->name('exams.show');
            Route::get('/exams/{exam}/edit', [App\Http\Controllers\TeacherExamController::class, 'edit'])->name('exams.edit');
            Route::put('/exams/{exam}', [App\Http\Controllers\TeacherExamController::class, 'update'])->name('exams.update');
            Route::delete('/exams/{exam}', [App\Http\Controllers\TeacherExamController::class, 'destroy'])->name('exams.destroy');
            Route::get('/exams/{exam}/results', [App\Http\Controllers\TeacherExamController::class, 'results'])->name('exams.results');
            Route::post('/exams/{exam}/results/{result}/grade', [App\Http\Controllers\TeacherExamController::class, 'gradeResult'])->name('exams.grade-result');
            Route::post('/exams/{exam}/publish-results', [App\Http\Controllers\TeacherExamController::class, 'publishResults'])->name('exams.publish-results');

            // Timetable
            Route::get('/timetable', [App\Http\Controllers\TeacherTimetableController::class, 'index'])->name('timetable.index');
            Route::get('/timetable/create', [App\Http\Controllers\TeacherTimetableController::class, 'create'])->name('timetable.create');
            Route::post('/timetable', [App\Http\Controllers\TeacherTimetableController::class, 'store'])->name('timetable.store');
            Route::get('/timetable/{timetable}/edit', [App\Http\Controllers\TeacherTimetableController::class, 'edit'])->name('timetable.edit');
            Route::put('/timetable/{timetable}', [App\Http\Controllers\TeacherTimetableController::class, 'update'])->name('timetable.update');
            Route::delete('/timetable/{timetable}', [App\Http\Controllers\TeacherTimetableController::class, 'destroy'])->name('timetable.destroy');

            // Library Resources
            Route::get('/resources', [App\Http\Controllers\TeacherLibraryController::class, 'index'])->name('resources.index');
            Route::get('/resources/create', [App\Http\Controllers\TeacherLibraryController::class, 'create'])->name('resources.create');
            Route::post('/resources', [App\Http\Controllers\TeacherLibraryController::class, 'store'])->name('resources.store');
            Route::get('/resources/{resource}', [App\Http\Controllers\TeacherLibraryController::class, 'show'])->name('resources.show');
            Route::get('/resources/{resource}/edit', [App\Http\Controllers\TeacherLibraryController::class, 'edit'])->name('resources.edit');
            Route::put('/resources/{resource}', [App\Http\Controllers\TeacherLibraryController::class, 'update'])->name('resources.update');
            Route::delete('/resources/{resource}', [App\Http\Controllers\TeacherLibraryController::class, 'deleteResource'])->name('resources.destroy');
            Route::get('/resources/{resource}/download', [App\Http\Controllers\TeacherLibraryController::class, 'download'])->name('resources.download');
        });

        // Student Routes
        Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
            // Courses
            Route::get('/courses', [App\Http\Controllers\Student\DashboardController::class, 'courses'])->name('courses.index');
            Route::get('/courses/{course}', [App\Http\Controllers\Student\DashboardController::class, 'showCourse'])->name('courses.show');

            // Assignments
            Route::get('/assignments', [App\Http\Controllers\Student\DashboardController::class, 'assignments'])->name('assignments.index');
            Route::get('/assignments/{assignment}', [App\Http\Controllers\Student\DashboardController::class, 'showAssignment'])->name('assignments.show');
            Route::post('/assignments/{assignment}/submit', [App\Http\Controllers\Student\DashboardController::class, 'submitAssignment'])->name('assignments.submit');

            // Exams
            Route::get('/exams', [App\Http\Controllers\Student\DashboardController::class, 'exams'])->name('exams.index');
            Route::get('/exams/{exam}', [App\Http\Controllers\Student\DashboardController::class, 'showExam'])->name('exams.show');
            Route::post('/exams/{exam}/submit', [App\Http\Controllers\Student\DashboardController::class, 'submitExam'])->name('exams.submit');

            // Grades
            Route::get('/grades', [App\Http\Controllers\Student\DashboardController::class, 'grades'])->name('grades.index');

            // Library
            Route::get('/library', [App\Http\Controllers\Student\DashboardController::class, 'library'])->name('library.index');
            Route::get('/library/{resource}', [App\Http\Controllers\Student\DashboardController::class, 'showResource'])->name('library.show');
            Route::post('/library/{resource}/borrow', [App\Http\Controllers\Student\DashboardController::class, 'borrowResource'])->name('library.borrow');

            // Fees & Payments
            Route::get('/fees', [App\Http\Controllers\Student\DashboardController::class, 'fees'])->name('fees.index');
            Route::get('/fees/{invoice}', [App\Http\Controllers\Student\DashboardController::class, 'showInvoice'])->name('fees.show');
            Route::post('/fees/{invoice}/pay', [App\Http\Controllers\Student\DashboardController::class, 'payInvoice'])->name('fees.pay');

            // Achievements
            Route::get('/achievements', [App\Http\Controllers\Student\DashboardController::class, 'achievements'])->name('achievements.index');
        });

        // Shared Routes (accessible by all authenticated users)
        Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

        // Payment Routes
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/invoice/{invoice}', [App\Http\Controllers\PaymentController::class, 'show'])->name('show');
            Route::post('/create-intent/{invoice}', [App\Http\Controllers\PaymentController::class, 'createPaymentIntent'])->name('create-intent');
            Route::get('/success', [App\Http\Controllers\PaymentController::class, 'success'])->name('success');
            Route::get('/history', [App\Http\Controllers\PaymentController::class, 'history'])->name('history');
            Route::post('/refund/{payment}', [App\Http\Controllers\PaymentController::class, 'refund'])->name('refund');
            Route::get('/methods', [App\Http\Controllers\PaymentController::class, 'paymentMethods'])->name('methods');
            Route::get('/invoice/{invoice}/download', [App\Http\Controllers\PaymentController::class, 'downloadInvoice'])->name('download-invoice');
            Route::get('/analytics', [App\Http\Controllers\PaymentController::class, 'analytics'])->name('analytics')->middleware('role:admin');
        });

        // Timetable (accessible by teachers and students)
        Route::get('/timetable', [App\Http\Controllers\TimetableController::class, 'index'])->name('timetable.index');

        // AI Assistant (accessible by all authenticated users)
        Route::get('/ai-assistant', [App\Http\Controllers\AIAssistantController::class, 'index'])->name('ai-assistant.index');
        Route::post('/ai-assistant/ask', [App\Http\Controllers\AIAssistantController::class, 'ask'])->name('ai-assistant.ask');
        Route::get('/ai-assistant/resources', [App\Http\Controllers\AIAssistantController::class, 'suggestResources'])->name('ai-assistant.resources');
        Route::get('/ai-assistant/study-plan', [App\Http\Controllers\AIAssistantController::class, 'studyPlan'])->name('ai-assistant.study-plan');

        // Support Routes
        Route::get('/support', function () {
            return view('support.index');
        })->name('support.index');

        Route::get('/help', function () {
            return view('help.index');
        })->name('help.index');

        Route::get('/faq', function () {
            return view('faq.index');
        })->name('faq.index');

        // Quick Actions Routes
        Route::get('/quick-actions', function () {
            return view('quick-actions.index');
        })->name('quick-actions.index');

        // Settings Routes
        Route::get('/settings', function () {
            return view('settings.index');
        })->name('settings.index');

        Route::get('/settings/profile', function () {
            return view('settings.profile');
        })->name('settings.profile');

        Route::get('/settings/security', function () {
            return view('settings.security');
        })->name('settings.security');

        Route::get('/settings/notifications', function () {
            return view('settings.notifications');
        })->name('settings.notifications');
    });
});

// Webhook routes (outside tenant middleware for security)
Route::post('/stripe/webhook', [App\Http\Controllers\PaymentController::class, 'webhook'])->name('stripe.webhook');
