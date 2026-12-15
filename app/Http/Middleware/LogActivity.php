<?php

namespace App\Http\Middleware;

use App\Support\Audit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            $user = auth()->user();
            if (! $user) return;

            $method = strtoupper($request->method());
            if (in_array($method, ['HEAD','OPTIONS'])) return;

            $route = $request->route();
            $routeName = $route?->getName() ?? $request->path();
            $action = strtolower($method) . '.' . $routeName;

            // Avoid logging sensitive fields
            $input = $request->except(['password','password_confirmation','current_password','_token','_method']);
            $new = [
                'route' => $routeName,
                'method' => $method,
                'status' => $response->getStatusCode(),
                'input' => $input,
            ];

            Audit::log($action, null, [], $new);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
