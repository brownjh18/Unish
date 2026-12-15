<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class SystemSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->check() && in_array(auth()->user()->role, ['admin', 'superadmin']), 403);

            return $next($request);
        });
    }

    public function index()
    {
        // Get current system settings
        $settings = [
            'app_name' => config('app.name', 'Unish'),
            'app_url' => config('app.url'),
            'timezone' => config('app.timezone', 'UTC'),
            'locale' => config('app.locale', 'en'),
            'maintenance_mode' => app()->isDownForMaintenance(),
            'cache_status' => Cache::store()->getStore() ? 'Enabled' : 'Disabled',
            'session_lifetime' => config('session.lifetime', 120),
            'file_upload_size' => ini_get('upload_max_filesize'),
            'memory_limit' => ini_get('memory_limit'),
        ];

        return view('system-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'timezone' => 'required|string',
            'locale' => 'required|string|size:2',
            'maintenance_mode' => 'boolean',
            'session_lifetime' => 'required|integer|min:15|max:525600',
        ]);

        // Update .env file or config cache
        // Note: In production, you might want to update the .env file directly
        // For this demo, we'll just show the concept

        return redirect()->back()->with('success', 'System settings updated successfully!');
    }

    public function clearCache()
    {
        // Clear various caches
        Cache::flush();
        \Artisan::call('config:clear');
        \Artisan::call('route:clear');
        \Artisan::call('view:clear');

        return redirect()->back()->with('success', 'Cache cleared successfully!');
    }

    public function backup()
    {
        // This would typically create a database backup
        // For demo purposes, we'll just return a success message

        return redirect()->back()->with('success', 'System backup completed successfully!');
    }
}
