<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\StudentController;
use App\Http\Controllers\API\TeacherController;
use App\Http\Controllers\API\AdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {

    // User Profile Routes
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user', [AuthController::class, 'updateProfile']);
    Route::put('/user/password', [AuthController::class, 'updatePassword']);
    Route::post('/user/profile-picture', [AuthController::class, 'uploadProfilePicture']);
    Route::delete('/user/profile-picture', [AuthController::class, 'deleteProfilePicture']);
    Route::post('/user/preferences', [AuthController::class, 'updatePreferences']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // Student Routes
    Route::middleware('role:student')->prefix('student')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard']);
        Route::get('/assignments', [StudentController::class, 'assignments']);
        Route::post('/assignments/{assignment}/submit', [StudentController::class, 'submitAssignment']);
        Route::get('/courses', [StudentController::class, 'courses']);
        Route::get('/courses/{course}', [StudentController::class, 'showCourse']);
        Route::get('/grades', [StudentController::class, 'grades']);
        Route::get('/fees', [StudentController::class, 'fees']);
        Route::get('/fees/{invoice}', [StudentController::class, 'showInvoice']);
        Route::post('/fees/{invoice}/pay', [StudentController::class, 'payInvoice']);
        Route::get('/library', [StudentController::class, 'library']);
        Route::post('/library/{resource}/borrow', [StudentController::class, 'borrowResource']);
        Route::get('/achievements', [StudentController::class, 'achievements']);
        Route::get('/settings', [StudentController::class, 'settings']);
        Route::put('/settings', [StudentController::class, 'updateSettings']);
        Route::post('/settings/password', [StudentController::class, 'updatePassword']);
        Route::post('/settings/picture', [StudentController::class, 'uploadProfilePicture']);
        Route::delete('/settings/picture', [StudentController::class, 'deleteProfilePicture']);
        Route::post('/settings/preferences', [StudentController::class, 'updatePreferences']);
    });

    // Teacher Routes
    Route::middleware('role:teacher')->prefix('teacher')->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'dashboard']);
        Route::get('/assignments', [TeacherController::class, 'assignments']);
        Route::post('/assignments', [TeacherController::class, 'createAssignment']);
        Route::put('/assignments/{assignment}', [TeacherController::class, 'updateAssignment']);
        Route::delete('/assignments/{assignment}', [TeacherController::class, 'deleteAssignment']);
        Route::get('/assignments/{assignment}/submissions', [TeacherController::class, 'assignmentSubmissions']);
        Route::post('/assignments/{assignment}/submissions/{submission}/grade', [TeacherController::class, 'gradeSubmission']);
        Route::get('/courses', [TeacherController::class, 'courses']);
        Route::get('/classes', [TeacherController::class, 'classes']);
        Route::get('/classes/{class}', [TeacherController::class, 'showClass']);
        Route::get('/exams', [TeacherController::class, 'exams']);
        Route::post('/exams', [TeacherController::class, 'createExam']);
        Route::put('/exams/{exam}', [TeacherController::class, 'updateExam']);
        Route::delete('/exams/{exam}', [TeacherController::class, 'deleteExam']);
        Route::get('/exams/{exam}/results', [TeacherController::class, 'examResults']);
        Route::get('/resources', [TeacherController::class, 'resources']);
        Route::post('/resources', [TeacherController::class, 'createResource']);
        Route::put('/resources/{resource}', [TeacherController::class, 'updateResource']);
        Route::delete('/resources/{resource}', [TeacherController::class, 'deleteResource']);
        Route::get('/settings', [TeacherController::class, 'settings']);
        Route::put('/settings', [TeacherController::class, 'updateSettings']);
        Route::post('/settings/password', [TeacherController::class, 'updatePassword']);
        Route::post('/settings/picture', [TeacherController::class, 'uploadProfilePicture']);
        Route::delete('/settings/picture', [TeacherController::class, 'deleteProfilePicture']);
        Route::post('/settings/preferences', [TeacherController::class, 'updatePreferences']);
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/users', [AdminController::class, 'users']);
        Route::post('/users', [AdminController::class, 'createUser']);
        Route::put('/users/{user}', [AdminController::class, 'updateUser']);
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
        Route::get('/classes', [AdminController::class, 'classes']);
        Route::post('/classes', [AdminController::class, 'createClass']);
        Route::put('/classes/{class}', [AdminController::class, 'updateClass']);
        Route::delete('/classes/{class}', [AdminController::class, 'deleteClass']);
        Route::get('/courses', [AdminController::class, 'courses']);
        Route::post('/courses', [AdminController::class, 'createCourse']);
        Route::put('/courses/{course}', [AdminController::class, 'updateCourse']);
        Route::delete('/courses/{course}', [AdminController::class, 'deleteCourse']);
        Route::get('/analytics', [AdminController::class, 'analytics']);
        Route::get('/settings', [AdminController::class, 'settings']);
        Route::put('/settings', [AdminController::class, 'updateSettings']);
        Route::post('/settings/password', [AdminController::class, 'updatePassword']);
        Route::post('/settings/picture', [AdminController::class, 'uploadProfilePicture']);
        Route::delete('/settings/picture', [AdminController::class, 'deleteProfilePicture']);
        Route::post('/settings/preferences', [AdminController::class, 'updatePreferences']);
    });

    // Shared Routes (accessible by authenticated users)
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'getUnreadCount']);
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [App\Http\Controllers\NotificationController::class, 'destroy']);

    Route::get('/search', [App\Http\Controllers\SearchController::class, 'search']);
    Route::get('/search/global', [App\Http\Controllers\SearchController::class, 'globalSearch']);

    // File Upload Route
    Route::post('/upload/{type}', [App\Http\Controllers\FileUploadController::class, 'upload'])
        ->where('type', 'assignment|resource|profile');
});

// Super Admin Routes (Unish team only)
Route::middleware(['auth:sanctum', 'role:superadmin'])->prefix('superadmin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\SuperAdminController::class, 'dashboard']);
    Route::get('/schools', [App\Http\Controllers\SuperAdminController::class, 'schools']);
    Route::get('/analytics', [App\Http\Controllers\SuperAdminController::class, 'analytics']);
    Route::get('/tenants/{id}', [App\Http\Controllers\SuperAdminController::class, 'showTenant']);
    Route::put('/tenants/{id}', [App\Http\Controllers\SuperAdminController::class, 'updateTenant']);
    Route::post('/tenants', [App\Http\Controllers\SuperAdminController::class, 'createTenant']);
    Route::delete('/tenants/{id}', [App\Http\Controllers\SuperAdminController::class, 'deleteTenant']);
    Route::delete('/tenants/{id}/logo', [App\Http\Controllers\SuperAdminController::class, 'deleteTenantLogo']);
    Route::post('/tenants/{id}/suspend', [App\Http\Controllers\SuperAdminController::class, 'suspendTenant']);
    Route::post('/tenants/{id}/activate', [App\Http\Controllers\SuperAdminController::class, 'activateTenant']);
});

// Tenant Management (for multi-tenant setup)
Route::get('/tenants', [App\Http\Controllers\TenantController::class, 'index']);
Route::post('/switch-tenant', [App\Http\Controllers\TenantController::class, 'switchTenant']);

// Health Check
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});