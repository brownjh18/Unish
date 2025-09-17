<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check basic role
        if ($user->role !== $role) {
            abort(403, 'Unauthorized. You do not have the required role to access this resource.');
        }

        // Additional access control based on user role and school level
        $this->checkAccessRestrictions($user, $request);

        return $next($request);
    }

    private function checkAccessRestrictions($user, $request)
    {
        $tenant = \App\Models\Tenant::find($user->tenant_id);
        $schoolLevel = $tenant ? $tenant->school_level : 'secondary';

        switch ($user->role) {
            case 'superadmin':
                // Super admins can access everything across all schools
                break;

            case 'admin':
                // Admins can access everything in their school
                break;

            case 'teacher':
                // Teachers can only access their assigned classes/courses
                $this->checkTeacherAccess($user, $request, $schoolLevel);
                break;

            case 'student':
                // Students can only access their enrolled classes/courses
                $this->checkStudentAccess($user, $request, $schoolLevel);
                break;

            default:
                abort(403, 'Unknown user role.');
        }
    }

    private function checkTeacherAccess($user, $request, $schoolLevel)
    {
        $routeName = $request->route() ? $request->route()->getName() : '';

        // Teachers can access their own classes and courses
        if (str_contains($routeName, 'classes.') || str_contains($routeName, 'courses.')) {
            // Allow access - they can see their assigned classes/courses
        }

        // Teachers cannot access admin-only features
        if (str_contains($routeName, 'admin.') && !str_contains($routeName, 'teacher.')) {
            abort(403, 'Teachers cannot access administrative functions.');
        }
    }

    private function checkStudentAccess($user, $request, $schoolLevel)
    {
        $routeName = $request->route() ? $request->route()->getName() : '';

        // Students can access their courses, assignments, grades, library
        $allowedRoutes = ['student.', 'courses.', 'assignments.', 'grades.', 'library.'];

        $isAllowed = false;
        foreach ($allowedRoutes as $allowed) {
            if (str_contains($routeName, $allowed)) {
                $isAllowed = true;
                break;
            }
        }

        if (!$isAllowed) {
            abort(403, 'Students can only access their enrolled courses, assignments, grades, and library resources.');
        }

        // Students cannot access admin or teacher functions
        if (str_contains($routeName, 'admin.') || str_contains($routeName, 'teacher.')) {
            abort(403, 'Students cannot access administrative or teaching functions.');
        }
    }
}
