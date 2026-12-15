<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        if ($user->role === 'superadmin' || ! $user->tenant_id) {
            return $next($request);
        }

        $tenant = Tenant::find($user->tenant_id);
        if (! $tenant || $tenant->isVerified()) {
            return $next($request);
        }

        if ($request->routeIs('tenant.pending', 'logout', 'profile.*', 'password.*', 'school.payment.*', 'school.verification.*', 'school.plans.*', 'verification.*')) {
            return $next($request);
        }

        return redirect()->route('tenant.pending');
    }
}
