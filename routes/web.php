<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// ===============================
// Public Routes
// ===============================
Route::get('/', function () {
    return view('welcome'); // Landing page of Unish
})->name('welcome');

// Authentication Routes
require __DIR__.'/auth.php';
// (includes login, register, password reset routes from Breeze/Jetstream)

// Static Pages
Route::get('/about', [App\Http\Controllers\PageController::class, 'about'])->name('about');
Route::get('/features', [App\Http\Controllers\PageController::class, 'features'])->name('features');
Route::get('/pricing', [App\Http\Controllers\PageController::class, 'pricing'])->name('pricing');
Route::get('/contact', [App\Http\Controllers\PageController::class, 'contact'])->name('contact');
Route::get('/documentation', [App\Http\Controllers\PageController::class, 'documentation'])->name('documentation');
Route::get('/api', [App\Http\Controllers\PageController::class, 'api'])->name('api');
Route::get('/status', [App\Http\Controllers\PageController::class, 'status'])->name('status');
Route::get('/privacy-policy', [App\Http\Controllers\PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms', [App\Http\Controllers\PageController::class, 'terms'])->name('terms');
Route::get('/cookie-policy', [App\Http\Controllers\PageController::class, 'cookiePolicy'])->name('cookie-policy');

// ===============================
// Authenticated Routes
// ===============================
Route::get('/library/resource/{resource}/file-signed', [\App\Http\Controllers\LibraryController::class, 'signedFile'])->name('library.file.signed')->middleware('signed');

// Pesapal redirect + IPN endpoints (must stay public).
Route::get('/pesapal/callback', [\App\Http\Controllers\PesapalWebhookController::class, 'callback'])
    ->middleware('throttle:120,1')
    ->name('pesapal.callback');

Route::post('/pesapal/ipn', [\App\Http\Controllers\PesapalWebhookController::class, 'ipn'])
    ->middleware('throttle:240,1')
    ->name('pesapal.ipn');

Route::middleware('auth')->group(function () {
    Route::get('/library/resource/{resource}/file', [\App\Http\Controllers\LibraryController::class, 'file'])->name('library.file');
    Route::get('/library/resource/{resource}/pdf', [\App\Http\Controllers\LibraryController::class, 'pdf'])->name('library.file.pdf');
    Route::get('/library/resource/{resource}/view', [\App\Http\Controllers\LibraryController::class, 'view'])->name('library.file.view');
    Route::get('/tenant/pending-verification', function () {
        $user = auth()->user();
        $tenant = $user && $user->tenant_id ? \App\Models\Tenant::find($user->tenant_id) : null;

        if ($tenant && ($tenant->data['registration_source'] ?? null) === 'self_service' && ! $tenant->isVerified()) {
            if (! $tenant->isEmailVerified()) {
                return redirect()->route('school.verification.show')
                    ->with('error', 'Confirm your school email with the 6-digit code before continuing.');
            }

            $planKey = $tenant->data['payment_plan_key'] ?? $tenant->data['payment_plan'] ?? null;
            $planAmount = isset($tenant->data['payment_plan_amount']) ? (float) $tenant->data['payment_plan_amount'] : null;

            // Infer amount for older records that don't have it stored.
            if ($planAmount === null && $planKey) {
                $plans = \App\Models\Plan::registrationPlans();
                $lookupKey = str_contains((string) $planKey, ':') ? explode(':', (string) $planKey, 2)[0] : (string) $planKey;
                $plan = $plans[$lookupKey] ?? null;
                if ($plan) {
                    $planAmount = (float) ($plan['price'] ?? 0);
                    $years = isset($tenant->data['payment_plan_years']) ? (int) $tenant->data['payment_plan_years'] : null;
                    if (($plan['period'] ?? null) === \App\Models\Plan::PERIOD_MULTI_YEAR && $years) {
                        $manual = is_array($plan['year_prices'] ?? null) ? ($plan['year_prices'][$years] ?? $plan['year_prices'][(string) $years] ?? null) : null;
                        $planAmount = ($manual !== null && $manual !== '') ? (float) $manual : round($planAmount * $years, 2);
                    }
                } else {
                    $planAmount = 0.0;
                }
            }
            $planAmount = (float) ($planAmount ?? 0);

            // If no plan selected yet, resume at plan selection.
            if (! $planKey) {
                return redirect()->route('school.plans.show')
                    ->with('error', 'Select a plan to continue your school registration.');
            }

            // Paid plan selected but not paid: resume at payment.
            if ($planAmount > 0 && ! $tenant->hasPaidRegistrationFee() && $tenant->payment_status !== 'demo') {
                return redirect()->route('school.payment.show')
                    ->with('error', 'Complete your Pesapal payment to continue registration.');
            }
        }

        return view('auth.tenant-pending');
    })->name('tenant.pending');

    // ===========================
    // Profile Management
    // ===========================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profile Picture Management
    Route::post('/profile/picture', [ProfileController::class, 'uploadProfilePicture'])->name('profile.picture.upload');
    Route::delete('/profile/picture', [ProfileController::class, 'deleteProfilePicture'])->name('profile.picture.delete');

    // ===========================
    // Help & Support
    // ===========================
    Route::get('/help', [App\Http\Controllers\HelpController::class, 'index'])->name('help.index');
    Route::get('/faq', [App\Http\Controllers\FaqController::class, 'index'])->name('faq.index');
    Route::get('/support', [App\Http\Controllers\SupportController::class, 'index'])->name('support.index');

    // ===========================
    // System Settings
    // ===========================
    Route::get('/system-settings', [App\Http\Controllers\SystemSettingsController::class, 'index'])->name('system-settings.index');
    Route::post('/system-settings', [App\Http\Controllers\SystemSettingsController::class, 'update'])->name('system-settings.update');
    Route::post('/system-settings/clear-cache', [App\Http\Controllers\SystemSettingsController::class, 'clearCache'])->name('system-settings.clear-cache');
    Route::post('/system-settings/backup', [App\Http\Controllers\SystemSettingsController::class, 'backup'])->name('system-settings.backup');

    // ===========================
    // Role-based Dashboards
    // ===========================

    // Super Admin (Unish team only)
    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/analytics', [SuperAdminController::class, 'analytics'])->name('analytics');

        // Tenant Management
        Route::get('/tenants', [SuperAdminController::class, 'tenants'])->name('tenants.index');
        Route::get('/tenants/pending', [SuperAdminController::class, 'pendingTenants'])->name('tenants.pending');
        Route::get('/tenants/create', [SuperAdminController::class, 'createTenantForm'])->name('tenants.create');
        Route::post('/tenants', [SuperAdminController::class, 'createTenant'])->name('tenants.store');
        Route::get('/activity', [SuperAdminController::class, 'activity'])->name('activity');
        Route::get('/library', [SuperAdminController::class, 'library'])->name('library.index');
        Route::get('/library/create', [SuperAdminController::class, 'createLibraryResource'])->name('library.create');
        Route::get('/library/{resource}', [SuperAdminController::class, 'showLibraryResource'])->name('library.show');
        Route::post('/library', [SuperAdminController::class, 'storeLibraryResource'])->name('library.store');
        Route::delete('/library/{resource}', [SuperAdminController::class, 'destroyLibraryResource'])->name('library.destroy');
        Route::get('/users', [SuperAdminController::class, 'users'])->name('users.index');
        Route::get('/tenants/{id}', [SuperAdminController::class, 'showTenant'])->name('tenants.show');
        Route::get('/tenants/{id}/edit', [SuperAdminController::class, 'editTenant'])->name('tenants.edit');
        Route::put('/tenants/{id}', [SuperAdminController::class, 'updateTenant'])->name('tenants.update');
        Route::post('/tenants/{tenant}/name-change/{request}/approve', [SuperAdminController::class, 'approveSchoolNameChange'])->name('tenants.name-change.approve');
        Route::post('/tenants/{tenant}/name-change/{request}/reject', [SuperAdminController::class, 'rejectSchoolNameChange'])->name('tenants.name-change.reject');
        Route::delete('/tenants/{id}', [SuperAdminController::class, 'deleteTenant'])->name('tenants.delete');
        Route::delete('/tenants/{id}/logo', [SuperAdminController::class, 'deleteTenantLogo'])->name('tenants.logo.delete');
        Route::post('/tenants/{id}/verify', [SuperAdminController::class, 'verifyTenant'])->name('tenants.verify');
        Route::post('/tenants/{id}/reject', [SuperAdminController::class, 'rejectTenant'])->name('tenants.reject');
        Route::post('/tenants/{id}/name-change/approve', [SuperAdminController::class, 'approveSchoolNameChange'])->name('tenants.name-change.approve');
        Route::post('/tenants/{id}/name-change/reject', [SuperAdminController::class, 'rejectSchoolNameChange'])->name('tenants.name-change.reject');
        Route::post('/tenants/{id}/suspend', [SuperAdminController::class, 'suspendTenant'])->name('tenants.suspend');
        Route::post('/tenants/{id}/activate', [SuperAdminController::class, 'activateTenant'])->name('tenants.activate');

        // Platform finance / subscriptions (registration fees)
        Route::get('/finance', [SuperAdminController::class, 'finance'])->name('finance.index');
        Route::get('/finance/registrations', [SuperAdminController::class, 'registrationPayments'])->name('finance.registrations');

        // Subscription plans
        Route::get('/plans', [SuperAdminController::class, 'plans'])->name('plans.index');
        Route::get('/plans/create', [SuperAdminController::class, 'createPlan'])->name('plans.create');
        Route::post('/plans', [SuperAdminController::class, 'storePlan'])->name('plans.store');
        Route::get('/plans/{plan}/edit', [SuperAdminController::class, 'editPlan'])->name('plans.edit');
        Route::put('/plans/{plan}', [SuperAdminController::class, 'updatePlan'])->name('plans.update');
        Route::delete('/plans/{plan}', [SuperAdminController::class, 'destroyPlan'])->name('plans.destroy');

        // Recycle bin
        Route::get('/recycle-bin', [SuperAdminController::class, 'recycleBin'])->name('recycle-bin.index');
        Route::post('/recycle-bin/{entry}/restore', [SuperAdminController::class, 'restoreRecycleBin'])->name('recycle-bin.restore');
        Route::delete('/recycle-bin/{entry}', [SuperAdminController::class, 'purgeRecycleBin'])->name('recycle-bin.purge');

        // Test route
        Route::get('/test-update', [SuperAdminController::class, 'testUpdate'])->name('test.update');
    });

    // School Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // User Management
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.destroy');

        // Class Management
        Route::get('/classes', [AdminController::class, 'classes'])->name('classes.index');
        Route::get('/classes/create', [AdminController::class, 'createClass'])->name('classes.create');
        Route::post('/classes', [AdminController::class, 'storeClass'])->name('classes.store');
        Route::get('/classes/{class}/edit', [AdminController::class, 'editClass'])->name('classes.edit');
        Route::put('/classes/{class}', [AdminController::class, 'updateClass'])->name('classes.update');
        Route::delete('/classes/{class}', [AdminController::class, 'deleteClass'])->name('classes.destroy');
        Route::post('/classes/{class}/streams', [AdminController::class, 'storeClassStream'])->name('classes.streams.store');
        Route::put('/classes/{class}/streams/{stream}', [AdminController::class, 'updateClassStream'])->name('classes.streams.update');
        Route::delete('/classes/{class}/streams/{stream}', [AdminController::class, 'deleteClassStream'])->name('classes.streams.destroy');

        // Course Management
        Route::get('/courses', [AdminController::class, 'courses'])->name('courses.index');
        Route::get('/courses/create', [AdminController::class, 'createCourse'])->name('courses.create');
        Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');
        Route::get('/courses/{course}', [AdminController::class, 'showCourse'])->name('courses.show');
        Route::get('/courses/{course}/edit', [AdminController::class, 'editCourse'])->name('courses.edit');
        Route::put('/courses/{course}', [AdminController::class, 'updateCourse'])->name('courses.update');
        Route::delete('/courses/{course}', [AdminController::class, 'deleteCourse'])->name('courses.destroy');
        Route::post('/courses/{course}/enroll', [AdminController::class, 'enrollCourseStudent'])->name('courses.enroll');
        Route::delete('/courses/{course}/students/{student}', [AdminController::class, 'unenrollCourseStudent'])->name('courses.unenroll');

        // Analytics
        Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');

        // School profile
        Route::get('/school', [AdminController::class, 'school'])->name('school.edit');
        Route::put('/school', [AdminController::class, 'updateSchool'])->name('school.update');
        Route::post('/school/name-change', [AdminController::class, 'submitSchoolNameChangeRequest'])->name('school.name-change-request');

        // Library
        Route::get('/library', [AdminController::class, 'library'])->name('library.index');
        Route::get('/library/create', [AdminController::class, 'createLibraryResource'])->name('library.create');
        Route::get('/library/{resource}', [AdminController::class, 'showLibraryResource'])->name('library.show');
        Route::post('/library', [AdminController::class, 'storeLibraryResource'])->name('library.store');
        Route::delete('/library/{resource}', [AdminController::class, 'destroyLibraryResource'])->name('library.destroy');

        // Announcements
        Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements.index');
        Route::post('/announcements', [AdminController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [AdminController::class, 'destroyAnnouncement'])->name('announcements.destroy');

        // Reports
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports.index');
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs.index');

        // Grading Scales
        Route::get('/grading-scales', [AdminController::class, 'gradingScales'])->name('grading-scales.index');
        Route::get('/grading-scales/create', [AdminController::class, 'createGradingScale'])->name('grading-scales.create');
        Route::post('/grading-scales', [AdminController::class, 'storeGradingScale'])->name('grading-scales.store');

        // Grading (AdminGradingController)
        Route::get('/grading', [App\Http\Controllers\AdminGradingController::class, 'index'])->name('grading.index');
        Route::get('/grading/create', [App\Http\Controllers\AdminGradingController::class, 'create'])->name('grading.create');
        Route::post('/grading', [App\Http\Controllers\AdminGradingController::class, 'store'])->name('grading.store');
        Route::get('/grading/{gradingScale}', [App\Http\Controllers\AdminGradingController::class, 'show'])->name('grading.show');
        Route::get('/grading/{gradingScale}/edit', [App\Http\Controllers\AdminGradingController::class, 'edit'])->name('grading.edit');
        Route::put('/grading/{gradingScale}', [App\Http\Controllers\AdminGradingController::class, 'update'])->name('grading.update');
        Route::delete('/grading/{gradingScale}', [App\Http\Controllers\AdminGradingController::class, 'destroy'])->name('grading.destroy');

        // Finance
        Route::get('/finance', [App\Http\Controllers\AdminFinanceController::class, 'index'])->name('finance.index');
        Route::get('/finance/invoices', [App\Http\Controllers\AdminFinanceController::class, 'invoices'])->name('finance.invoices');
        Route::get('/finance/payments', [App\Http\Controllers\AdminFinanceController::class, 'payments'])->name('finance.payments');
        Route::get('/finance/create-invoice', [App\Http\Controllers\AdminFinanceController::class, 'createInvoice'])->name('finance.create-invoice');
        Route::post('/finance/invoices', [App\Http\Controllers\AdminFinanceController::class, 'storeInvoice'])->name('finance.store-invoice');
        Route::get('/finance/invoices/{invoice}', [App\Http\Controllers\AdminFinanceController::class, 'showInvoice'])->name('finance.show-invoice');
        Route::get('/finance/invoices/{invoice}/edit', [App\Http\Controllers\AdminFinanceController::class, 'editInvoice'])->name('finance.edit-invoice');
        Route::put('/finance/invoices/{invoice}', [App\Http\Controllers\AdminFinanceController::class, 'updateInvoice'])->name('finance.update-invoice');
        Route::delete('/finance/invoices/{invoice}', [App\Http\Controllers\AdminFinanceController::class, 'destroyInvoice'])->name('finance.destroy-invoice');
        Route::post('/finance/invoices/{invoice}/process-payment', [App\Http\Controllers\AdminFinanceController::class, 'processPayment'])->name('finance.process-payment');
        Route::post('/finance/payments/{payment}/refund', [App\Http\Controllers\AdminFinanceController::class, 'refundPayment'])->name('finance.refund-payment');
        Route::get('/finance/analytics', [App\Http\Controllers\AdminFinanceController::class, 'analytics'])->name('finance.analytics');
        Route::get('/finance/fees', [App\Http\Controllers\AdminFinanceController::class, 'fees'])->name('finance.fees.index');
        Route::get('/finance/fees/create', [App\Http\Controllers\AdminFinanceController::class, 'createFee'])->name('finance.fees.create');
        Route::post('/finance/fees', [App\Http\Controllers\AdminFinanceController::class, 'storeFee'])->name('finance.fees.store');
        Route::get('/finance/fees/{schoolFee}/edit', [App\Http\Controllers\AdminFinanceController::class, 'editFee'])->name('finance.fees.edit');
        Route::put('/finance/fees/{schoolFee}', [App\Http\Controllers\AdminFinanceController::class, 'updateFee'])->name('finance.fees.update');
        Route::delete('/finance/fees/{schoolFee}', [App\Http\Controllers\AdminFinanceController::class, 'destroyFee'])->name('finance.fees.destroy');
        Route::post('/finance/fees/{schoolFee}/generate', [App\Http\Controllers\AdminFinanceController::class, 'generateFeeInvoices'])->name('finance.fees.generate');
    });

    // Teacher
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [TeacherController::class, 'courses'])->name('courses');
        Route::get('/courses/{course}', [TeacherController::class, 'showCourse'])->name('courses.show');
        Route::post('/courses/{course}/enroll', [TeacherController::class, 'enrollStudent'])->name('courses.enroll');
        Route::delete('/courses/{course}/students/{student}', [TeacherController::class, 'unenrollStudent'])->name('courses.unenroll');

        // Class Management
        Route::get('/classes', [TeacherController::class, 'classes'])->name('classes.index');
        Route::get('/classes/{class}', [TeacherController::class, 'showClass'])->name('classes.show');

        // Students & Gradebook
        Route::get('/students', [TeacherController::class, 'students'])->name('students.index');
        Route::get('/gradebook', [TeacherController::class, 'gradebook'])->name('gradebook');

        // Assignments
        Route::get('/assignments', [TeacherController::class, 'assignments'])->name('assignments.index');
        Route::get('/assignments/create', [TeacherController::class, 'createAssignment'])->name('assignments.create');
        Route::post('/assignments', [TeacherController::class, 'storeAssignment'])->name('assignments.store');
        Route::get('/assignments/{assignment}/edit', [TeacherController::class, 'editAssignment'])->name('assignments.edit');
        Route::put('/assignments/{assignment}', [TeacherController::class, 'updateAssignment'])->name('assignments.update');
        Route::post('/assignments/{assignment}/toggle-submissions', [TeacherController::class, 'toggleAssignmentSubmissions'])->name('assignments.toggle-submissions');
        Route::delete('/assignments/{assignment}', [TeacherController::class, 'deleteAssignment'])->name('assignments.destroy');
        Route::get('/assignments/{assignment}/submissions', [TeacherController::class, 'assignmentSubmissions'])->name('assignments.submissions');
        Route::post('/assignments/{assignment}/grades', [TeacherController::class, 'storeAssignmentGrade'])->name('assignments.grades.store');
        Route::post('/assignments/{assignment}/submissions/{submission}/grade', [TeacherController::class, 'gradeSubmission'])->name('assignments.grade');

        // Exams
        Route::get('/exams', [TeacherController::class, 'exams'])->name('exams.index');
        Route::get('/exams/create', [TeacherController::class, 'createExam'])->name('exams.create');
        Route::post('/exams', [TeacherController::class, 'storeExam'])->name('exams.store');
        Route::get('/exams/{exam}/edit', [TeacherController::class, 'editExam'])->name('exams.edit');
        Route::put('/exams/{exam}', [TeacherController::class, 'updateExam'])->name('exams.update');
        Route::post('/exams/{exam}/toggle-status', [TeacherController::class, 'toggleExamStatus'])->name('exams.toggle-status');
        Route::delete('/exams/{exam}', [TeacherController::class, 'deleteExam'])->name('exams.destroy');
        Route::get('/exams/{exam}/results', [TeacherController::class, 'examResults'])->name('exams.results');
        Route::post('/exams/{exam}/results', [TeacherController::class, 'storeExamResult'])->name('exams.results.store');

        // Library Resources
        Route::get('/resources', [TeacherController::class, 'resources'])->name('resources.index');
        Route::get('/resources/create', [TeacherController::class, 'createResource'])->name('resources.create');
        Route::get('/resources/{resource}', [TeacherController::class, 'showResource'])->name('resources.show');
        Route::post('/resources', [TeacherController::class, 'storeResource'])->name('resources.store');
        Route::get('/resources/{resource}/edit', [TeacherController::class, 'editResource'])->name('resources.edit');
        Route::put('/resources/{resource}', [TeacherController::class, 'updateResource'])->name('resources.update');
        Route::delete('/resources/{resource}', [TeacherController::class, 'deleteResource'])->name('resources.destroy');
    });

    // Student
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [StudentController::class, 'courses'])->name('courses.index');
        Route::get('/subjects', fn () => redirect()->route('student.courses.index'))->name('subjects.index');
        Route::get('/courses/{course}', [StudentController::class, 'showCourse'])->name('courses.show');
        Route::post('/courses/{course}/enroll', [StudentController::class, 'enrollCourse'])->name('courses.enroll');
        Route::delete('/courses/{course}/enroll', [StudentController::class, 'unenrollCourse'])->name('courses.unenroll');
        Route::get('/grades', [StudentController::class, 'grades'])->name('grades.index');
        Route::get('/fees', [StudentController::class, 'fees'])->name('fees.index');
        Route::get('/fees/{invoice}', [StudentController::class, 'showInvoice'])->name('fees.show');
        Route::post('/fees/{invoice}/pay', [StudentController::class, 'payInvoice'])->name('fees.pay');
        Route::get('/fees/{invoice}/payment/status', [StudentController::class, 'refreshInvoicePayment'])->name('fees.payment.status');

        // Assignments
        Route::get('/assignments', [StudentController::class, 'assignments'])->name('assignments.index');
        Route::get('/assignments/{assignment}', [StudentController::class, 'showAssignment'])->name('assignments.show');
        Route::post('/assignments/{assignment}/submit', [StudentController::class, 'submitAssignment'])->name('assignments.submit');
        Route::delete('/assignments/{assignment}/submission', [StudentController::class, 'removeSubmission'])->name('assignments.submission.remove');
        Route::post('/assignments/{assignment}/attempt', [StudentController::class, 'submitAssignmentAttempt'])->name('assignments.attempt.submit');
        Route::post('/exams/{exam}/attempt', [StudentController::class, 'submitExamAttempt'])->name('exams.attempt.submit');

        // Exams
        Route::get('/exams', [StudentController::class, 'exams'])->name('exams.index');
        Route::get('/exams/{exam}', [StudentController::class, 'showExam'])->name('exams.show');
        Route::post('/exams/{exam}/submit', [StudentController::class, 'submitExam'])->name('exams.submit');

        // Library
        Route::get('/library', [StudentController::class, 'library'])->name('library.index');
        Route::get('/library/{resource}', [StudentController::class, 'showResource'])->name('library.show');
        Route::post('/library/{resource}/borrow', [StudentController::class, 'borrowResource'])->name('library.borrow');

        // Achievements
        Route::get('/achievements', [StudentController::class, 'achievements'])->name('achievements.index');

        // Report card
        Route::get('/report-card', [StudentController::class, 'reportCard'])->name('report-card');
    });

    // Attendance
    Route::get('/attendance', [App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/scan', [App\Http\Controllers\AttendanceController::class, 'scanPage'])->name('attendance.scan')->middleware('role:admin,superadmin');
    Route::post('/attendance/scan', [App\Http\Controllers\AttendanceController::class, 'scan'])->name('attendance.scan.process')->middleware('role:admin,superadmin');
    Route::get('/my-attendance', [App\Http\Controllers\AttendanceController::class, 'student'])->name('attendance.student');
    Route::get('/attendance/export', [App\Http\Controllers\AttendanceController::class, 'export'])->name('attendance.export')->middleware('role:admin,superadmin');

    // Timetable
    Route::get('/timetable', [App\Http\Controllers\TimetableController::class, 'index'])->name('timetable.index');
    Route::middleware('role:admin,superadmin')->group(function () {
        Route::get('/timetable/create', [App\Http\Controllers\TimetableController::class, 'create'])->name('timetable.create');
        Route::post('/timetable', [App\Http\Controllers\TimetableController::class, 'store'])->name('timetable.store');
        Route::get('/timetable/{timetable}/edit', [App\Http\Controllers\TimetableController::class, 'edit'])->name('timetable.edit');
        Route::put('/timetable/{timetable}', [App\Http\Controllers\TimetableController::class, 'update'])->name('timetable.update');
        Route::delete('/timetable/{timetable}', [App\Http\Controllers\TimetableController::class, 'destroy'])->name('timetable.destroy');
    });

    // Notifications
    Route::get('/submissions/{submission}/download', [App\Http\Controllers\SubmissionFileController::class, 'download'])->name('submissions.download');
    Route::get('/submissions/{submission}/view', [App\Http\Controllers\SubmissionFileController::class, 'view'])->name('submissions.view');
    Route::get('/assignments/{assignment}/instruction/download', [App\Http\Controllers\SubmissionFileController::class, 'downloadAssignment'])->name('assignments.instruction.download');
    Route::get('/assignments/{assignment}/instruction/view', [App\Http\Controllers\SubmissionFileController::class, 'viewAssignment'])->name('assignments.instruction.view');

    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Notification preferences
    Route::get('/notification-preferences', [App\Http\Controllers\NotificationPreferenceController::class, 'edit'])->name('notifications.preferences.edit');
    Route::put('/notification-preferences', [App\Http\Controllers\NotificationPreferenceController::class, 'update'])->name('notifications.preferences.update');

    // Shared announcements
    Route::get('/announcements', [App\Http\Controllers\AnnouncementController::class, 'index'])->name('announcements.index');

    // Exports (admin)
    Route::middleware('role:admin')->prefix('exports')->name('exports.')->group(function () {
        Route::get('/users', [App\Http\Controllers\ExportController::class, 'users'])->name('users');
        Route::get('/invoices', [App\Http\Controllers\ExportController::class, 'invoices'])->name('invoices');
        Route::get('/payments', [App\Http\Controllers\ExportController::class, 'payments'])->name('payments');
    });
});

// ===============================
// Post-login Redirect (Dynamic)
// ===============================
Route::get('/dashboard', function () {
    $user = auth()->user();

    // Debug: Check user role
    \Log::info('Dashboard redirect for user: '.$user->email.', Role: '.($user->role ?? 'no role'));

    if ($user->role === 'superadmin') {
        return redirect()->route('superadmin.dashboard');
    } elseif ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'teacher') {
        return redirect()->route('teacher.dashboard');
    } elseif ($user->role === 'student') {
        return redirect()->route('student.dashboard');
    }

    // Default fallback
    return redirect()->route('student.dashboard');
})->middleware('auth')->name('dashboard');
