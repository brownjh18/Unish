<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\SchoolRegistrationController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [SchoolRegistrationController::class, 'showRegistrationForm'])
        ->name('register');

    Route::get('register/domain-check', [SchoolRegistrationController::class, 'checkDomain'])
        ->middleware('throttle:40,1')
        ->name('school.domain.check');

    Route::post('register', [SchoolRegistrationController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('school.register');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:10,1');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('register/verification', [SchoolRegistrationController::class, 'showVerification'])
        ->name('school.verification.show');

    Route::post('register/verification/resend', [SchoolRegistrationController::class, 'resendVerification'])
        ->middleware('throttle:5,1')
        ->name('school.verification.resend');

    Route::post('register/verification/verify', [SchoolRegistrationController::class, 'verifyCode'])
        ->middleware('throttle:12,1')
        ->name('school.verification.verify');

    Route::get('register/plans', [SchoolRegistrationController::class, 'showPlans'])
        ->name('school.plans.show');

    Route::post('register/plans', [SchoolRegistrationController::class, 'storePlan'])
        ->middleware('throttle:20,1')
        ->name('school.plans.store');

    Route::get('register/payment', [SchoolRegistrationController::class, 'showPayment'])
        ->name('school.payment.show');

    Route::post('register/payment/checkout', [SchoolRegistrationController::class, 'checkout'])
        ->middleware('throttle:20,1')
        ->name('school.payment.checkout');

    Route::get('register/payment/refresh', [SchoolRegistrationController::class, 'refreshPayment'])
        ->middleware('throttle:20,1')
        ->name('school.payment.refresh');

    Route::get('register/payment/mock/{reference}', [SchoolRegistrationController::class, 'mockPayment'])
        ->middleware('throttle:20,1')
        ->name('school.payment.mock');
});

Route::get('register/payment/callback', [SchoolRegistrationController::class, 'callback'])
    ->middleware('throttle:60,1')
    ->name('school.payment.callback');

Route::post('register/payment/ipn', [SchoolRegistrationController::class, 'ipn'])
    ->middleware('throttle:120,1')
    ->name('school.payment.ipn');

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
