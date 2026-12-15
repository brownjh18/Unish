<?php

namespace App\Providers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Invoice;
use App\Models\LibraryResource;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\User;
use App\Policies\AssignmentPolicy;
use App\Policies\CoursePolicy;
use App\Policies\ExamPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\LibraryResourcePolicy;
use App\Policies\PaymentPolicy;
use App\Policies\SchoolClassPolicy;
use App\Policies\UserPolicy;
use App\Support\Audit;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(SchoolClass::class, SchoolClassPolicy::class);
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Assignment::class, AssignmentPolicy::class);
        Gate::policy(Exam::class, ExamPolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(LibraryResource::class, LibraryResourcePolicy::class);

        Gate::define('admin-access', fn (User $user) => in_array($user->role, ['admin', 'superadmin']));
        Gate::define('teacher-access', fn (User $user) => $user->role === 'teacher');
        Gate::define('student-access', fn (User $user) => $user->role === 'student');

        Event::listen(Login::class, function (Login $event) {
            Audit::log('auth.login', $event->user, [], ['email' => $event->user->email]);
        });
        Event::listen(Logout::class, function (Logout $event) {
            if ($event->user) {
                Audit::log('auth.logout', $event->user, [], ['email' => $event->user->email]);
            }
        });
    }
}
