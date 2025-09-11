<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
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
Route::middleware('auth')->group(function () {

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
        Route::get('/tenants/{id}', [SuperAdminController::class, 'showTenant'])->name('tenants.show');
        Route::get('/tenants/{id}/edit', [SuperAdminController::class, 'editTenant'])->name('tenants.edit');
        Route::put('/tenants/{id}', [SuperAdminController::class, 'updateTenant'])->name('tenants.update');
        Route::post('/tenants', [SuperAdminController::class, 'createTenant'])->name('tenants.create');
        Route::delete('/tenants/{id}', [SuperAdminController::class, 'deleteTenant'])->name('tenants.delete');
        Route::delete('/tenants/{id}/logo', [SuperAdminController::class, 'deleteTenantLogo'])->name('tenants.logo.delete');
        Route::post('/tenants/{id}/suspend', [SuperAdminController::class, 'suspendTenant'])->name('tenants.suspend');
        Route::post('/tenants/{id}/activate', [SuperAdminController::class, 'activateTenant'])->name('tenants.activate');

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

        // Course Management
        Route::get('/courses', [AdminController::class, 'courses'])->name('courses.index');
        Route::get('/courses/create', [AdminController::class, 'createCourse'])->name('courses.create');
        Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');
        Route::get('/courses/{course}/edit', [AdminController::class, 'editCourse'])->name('courses.edit');
        Route::put('/courses/{course}', [AdminController::class, 'updateCourse'])->name('courses.update');
        Route::delete('/courses/{course}', [AdminController::class, 'deleteCourse'])->name('courses.destroy');

        // Analytics
        Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    });

    // Teacher
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [TeacherController::class, 'courses'])->name('courses');

        // Class Management
        Route::get('/classes', [TeacherController::class, 'classes'])->name('classes.index');
        Route::get('/classes/{class}', [TeacherController::class, 'showClass'])->name('classes.show');

        // Assignments
        Route::get('/assignments', [TeacherController::class, 'assignments'])->name('assignments.index');
        Route::get('/assignments/create', [TeacherController::class, 'createAssignment'])->name('assignments.create');
        Route::post('/assignments', [TeacherController::class, 'storeAssignment'])->name('assignments.store');
        Route::get('/assignments/{assignment}/edit', [TeacherController::class, 'editAssignment'])->name('assignments.edit');
        Route::put('/assignments/{assignment}', [TeacherController::class, 'updateAssignment'])->name('assignments.update');
        Route::delete('/assignments/{assignment}', [TeacherController::class, 'deleteAssignment'])->name('assignments.destroy');
        Route::get('/assignments/{assignment}/submissions', [TeacherController::class, 'assignmentSubmissions'])->name('assignments.submissions');
        Route::post('/assignments/{assignment}/submissions/{submission}/grade', [TeacherController::class, 'gradeSubmission'])->name('assignments.grade');

        // Exams
        Route::get('/exams', [TeacherController::class, 'exams'])->name('exams.index');
        Route::get('/exams/create', [TeacherController::class, 'createExam'])->name('exams.create');
        Route::post('/exams', [TeacherController::class, 'storeExam'])->name('exams.store');
        Route::get('/exams/{exam}/edit', [TeacherController::class, 'editExam'])->name('exams.edit');
        Route::put('/exams/{exam}', [TeacherController::class, 'updateExam'])->name('exams.update');
        Route::delete('/exams/{exam}', [TeacherController::class, 'deleteExam'])->name('exams.destroy');
        Route::get('/exams/{exam}/results', [TeacherController::class, 'examResults'])->name('exams.results');

        // Library Resources
        Route::get('/resources', [TeacherController::class, 'resources'])->name('resources.index');
        Route::get('/resources/create', [TeacherController::class, 'createResource'])->name('resources.create');
        Route::post('/resources', [TeacherController::class, 'storeResource'])->name('resources.store');
        Route::get('/resources/{resource}/edit', [TeacherController::class, 'editResource'])->name('resources.edit');
        Route::put('/resources/{resource}', [TeacherController::class, 'updateResource'])->name('resources.update');
        Route::delete('/resources/{resource}', [TeacherController::class, 'deleteResource'])->name('resources.destroy');
    });

    // Student
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [StudentController::class, 'courses'])->name('courses.index');
        Route::get('/courses/{course}', [StudentController::class, 'showCourse'])->name('courses.show');
        Route::get('/grades', [StudentController::class, 'grades'])->name('grades.index');
        Route::get('/fees', [StudentController::class, 'fees'])->name('fees.index');
        Route::get('/fees/{invoice}', [StudentController::class, 'showInvoice'])->name('fees.show');
        Route::post('/fees/{invoice}/pay', [StudentController::class, 'payInvoice'])->name('fees.pay');

        // Assignments
        Route::get('/assignments', [StudentController::class, 'assignments'])->name('assignments.index');
        Route::get('/assignments/{assignment}', [StudentController::class, 'showAssignment'])->name('assignments.show');
        Route::post('/assignments/{assignment}/submit', [StudentController::class, 'submitAssignment'])->name('assignments.submit');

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
    });
});

// ===============================
// Post-login Redirect (Dynamic)
// ===============================
Route::get('/dashboard', function () {
    $user = auth()->user();

    // Debug: Check user role
    \Log::info('Dashboard redirect for user: ' . $user->email . ', Role: ' . ($user->role ?? 'no role'));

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
