<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\Domain;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        // Get all tenants with their domains
        $tenants = Tenant::with('domains')->get();

        // Calculate real statistics
        $totalTenants = $tenants->count();
        $activeTenants = $tenants->where('data.suspended', '!=', true)->count();
        $suspendedTenants = $tenants->where('data.suspended', true)->count();

        // Count users by role
        $totalUsers = \App\Models\User::count();
        $adminUsers = \App\Models\User::where('role', 'admin')->count();
        $teacherUsers = \App\Models\User::where('role', 'teacher')->count();
        $studentUsers = \App\Models\User::where('role', 'student')->count();

        // Calculate revenue from payments across all tenants
        $totalRevenue = 0;
        foreach (Tenant::all() as $tenant) {
            tenancy()->initialize($tenant);
            $totalRevenue += \App\Models\Payment::where('status', 'completed')->sum('amount') ?? 0;
            tenancy()->end();
        }
        $pendingPayments = \App\Models\Invoice::where('status', 'pending')->count() ?? 0;

        // Group schools by level (stored in school_level column)
        $primarySchools = $tenants->where('school_level', 'primary')->count();
        $secondarySchools = $tenants->where('school_level', 'secondary')->count();
        $tertiarySchools = $tenants->where('school_level', 'tertiary')->count();

        // Recent activity (last 30 days)
        $recentTenants = $tenants->where('created_at', '>=', now()->subDays(30))->count();
        $recentUsers = \App\Models\User::where('created_at', '>=', now()->subDays(30))->count();

        // System health (placeholder for now)
        $systemHealth = 99.9;

        return view('superadmin.dashboard', compact(
            'tenants',
            'totalTenants',
            'activeTenants',
            'suspendedTenants',
            'totalUsers',
            'adminUsers',
            'teacherUsers',
            'studentUsers',
            'totalRevenue',
            'pendingPayments',
            'primarySchools',
            'secondarySchools',
            'tertiarySchools',
            'recentTenants',
            'recentUsers',
            'systemHealth'
        ));
    }

    public function createTenant(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'school_level' => 'required|in:primary,secondary,tertiary',
            'school_address' => 'required|string|max:255',
            'school_phone' => 'required|string|max:20',
            'school_email' => 'required|email|max:255',
            'school_website' => 'nullable|url|max:255',
            'domain' => 'required|string|unique:domains,domain',
            'admin_first_name' => 'required|string|max:255',
            'admin_last_name' => 'required|string|max:255',
            'admin_phone' => 'required|string|max:20',
            'admin_gender' => 'required|in:male,female,other',
            'admin_address' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Generate tenant ID from school name
        $tenantId = strtolower(str_replace(' ', '_', $request->school_name)) . '_' . time();

        // Create tenant
        $tenant = Tenant::create([
            'id' => $tenantId,
            'data' => [
                'school_name' => $request->school_name,
                'school_level' => $request->school_level,
                'school_address' => $request->school_address,
                'school_phone' => $request->school_phone,
                'school_email' => $request->school_email,
                'school_website' => $request->school_website,
                'created_at' => now(),
            ]
        ]);

        // Create domain
        $tenant->domains()->create(['domain' => $request->domain]);

        // Create admin user in central database (simplified for now)
        \App\Models\User::create([
            'name' => $request->admin_first_name . ' ' . $request->admin_last_name,
            'email' => $request->admin_email,
            'password' => bcrypt($request->password),
            'role' => 'admin',
            'phone_number' => $request->admin_phone,
            'gender' => $request->admin_gender,
            'address' => $request->admin_address,
            'email_verified_at' => now(),
        ]);

        return redirect()->back()->with('success', 'School tenant created successfully with admin account');
    }

    public function deleteTenant($id)
    {
        $tenant = Tenant::findOrFail($id);

        // Delete associated domains first
        $tenant->domains()->delete();

        // Delete the tenant
        $tenant->delete();

        return redirect()->back()->with('success', 'Tenant deleted successfully');
    }

    public function showTenant($id)
    {
        $tenant = Tenant::with('domains')->findOrFail($id);

        // For now, return placeholder statistics since we don't have tenant-specific databases
        $stats = [
            'users_count' => 0, // Would need tenant-specific user count
            'classes_count' => 0, // Would need tenant-specific class count
            'courses_count' => 0, // Would need tenant-specific course count
            'assignments_count' => 0, // Would need tenant-specific assignment count
        ];

        // For now, return empty users array since we don't have tenant-specific users
        $tenantUsers = collect(); // Empty collection

        return view('superadmin.tenant-show', compact('tenant', 'stats', 'tenantUsers'));
    }

    public function suspendTenant($id)
    {
        $tenant = Tenant::findOrFail($id);

        // Get current data and update suspended status
        $data = $tenant->data ?? [];
        $data['suspended'] = true;

        // Update directly in database
        \DB::table('tenants')->where('id', $id)->update(['data' => json_encode($data)]);

        $redirectTo = request('redirect_to') ?: route('superadmin.tenants.show', $tenant->id);
        return redirect($redirectTo)->with('success', 'School suspended successfully');
    }

    public function activateTenant($id)
    {
        $tenant = Tenant::findOrFail($id);

        // Get current data and update suspended status
        $data = $tenant->data ?? [];
        $data['suspended'] = false;

        // Update directly in database
        \DB::table('tenants')->where('id', $id)->update(['data' => json_encode($data)]);

        $redirectTo = request('redirect_to') ?: route('superadmin.tenants.show', $tenant->id);
        return redirect($redirectTo)->with('success', 'School activated successfully');
    }

    public function editTenant($id)
    {
        $tenant = Tenant::with('domains')->findOrFail($id);
        return view('superadmin.tenant-edit', compact('tenant'));
    }

    public function updateTenant(Request $request, $id)
    {
        // Simple debug - write to a file to confirm method is called
        file_put_contents(storage_path('logs/update_debug.log'), now() . " - UpdateTenant called for ID: {$id}\n", FILE_APPEND);

        // Debug logging
        \Log::info('UpdateTenant called', [
            'id' => $id,
            'request_data' => $request->all(),
            'method' => $request->method(),
            'has_file' => $request->hasFile('logo'),
            'user_agent' => $request->userAgent(),
            'ip' => $request->ip()
        ]);

        // Check if tenant exists
        $tenant = Tenant::find($id);
        if (!$tenant) {
            \Log::error('Tenant not found', ['id' => $id]);
            return back()->withErrors(['tenant' => 'School not found'])->withInput();
        }

        \Log::info('Tenant found', ['tenant_id' => $tenant->id, 'tenant_data' => $tenant->data]);

        try {
            $request->validate([
                'school_name' => 'required|string|max:255',
                'school_level' => 'required|in:primary,secondary,tertiary',
                'address' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'website' => 'nullable|url|max:255',
                'domain' => 'required|string|unique:domains,domain,' . $tenant->id . ',tenant_id',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            \Log::info('Validation passed for tenant update', ['id' => $id]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed for tenant update', [
                'id' => $id,
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Unexpected error during validation', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['general' => 'An unexpected error occurred during validation'])->withInput();
        }

        $tenant = Tenant::findOrFail($id);

        // Handle logo upload
        $logoPath = $tenant->logo; // Keep existing logo by default
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($tenant->logo && \Storage::disk('public')->exists($tenant->logo)) {
                \Storage::disk('public')->delete($tenant->logo);
            }

            // Store new logo
            $logoPath = $request->file('logo')->store('school-logos', 'public');
        }

        // Update tenant data
        $updatedData = [
            'logo' => $logoPath,
            'data' => array_merge($tenant->data ?? [], [
                'school_name' => $request->school_name,
                'school_level' => $request->school_level,
                'address' => $request->address,
                'phone' => $request->phone,
                'email' => $request->email,
                'website' => $request->website,
                'updated_at' => now(),
            ])
        ];

        \Log::info('Updating tenant with data', ['id' => $id, 'data' => $updatedData]);

        try {
            $result = $tenant->update($updatedData);
            \Log::info('Update result', ['success' => $result]);

            // Verify the update
            $tenant->refresh();
            \Log::info('Tenant after update', [
                'id' => $tenant->id,
                'school_level' => $tenant->school_level,
                'data' => $tenant->data
            ]);

        } catch (\Exception $e) {
            \Log::error('Database update failed', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['database' => 'Failed to save changes to database'])->withInput();
        }

        // Update domain if changed
        $domain = $tenant->domains()->first();
        if ($domain && $domain->domain !== $request->domain) {
            \Log::info('Updating domain', ['old' => $domain->domain, 'new' => $request->domain]);
            $domain->update(['domain' => $request->domain]);
        } else {
            \Log::info('Domain not changed or not found', ['domain_exists' => $domain ? true : false, 'current_domain' => $domain ? $domain->domain : null, 'requested_domain' => $request->domain]);
        }

        \Log::info('Redirecting to tenant show page', ['tenant_id' => $tenant->id]);
        return redirect()->route('superadmin.tenants.show', $tenant->id)->with('success', 'Tenant updated successfully');
    }

    // Test method to verify routing is working
    public function testUpdate()
    {
        file_put_contents(storage_path('logs/update_debug.log'), now() . " - Test method called\n", FILE_APPEND);
        return response()->json(['message' => 'Test route working', 'timestamp' => now()]);
    }

    public function deleteTenantLogo($id)
    {
        $tenant = Tenant::findOrFail($id);

        if ($tenant->logo && \Storage::disk('public')->exists($tenant->logo)) {
            \Storage::disk('public')->delete($tenant->logo);
            $tenant->update(['logo' => null]);
        }

        return redirect()->back()->with('success', 'School logo deleted successfully');
    }

    public function analytics()
    {
        $totalTenants = Tenant::count();
        $activeTenants = Tenant::where('data->suspended', '!=', true)->count();
        $suspendedTenants = Tenant::where('data->suspended', true)->count();

        // For now, use placeholder statistics since we don't have tenant-specific databases
        $totalUsers = \App\Models\User::count(); // Central database users
        $totalClasses = 0; // Would need tenant-specific data
        $totalCourses = 0; // Would need tenant-specific data
        // Calculate revenue from payments across all tenants
        $totalRevenue = 0;
        foreach (Tenant::all() as $tenant) {
            tenancy()->initialize($tenant);
            $totalRevenue += \App\Models\Payment::where('status', 'completed')->sum('amount') ?? 0;
            tenancy()->end();
        }
        $pendingPayments = \App\Models\Invoice::where('status', 'unpaid')->count() ?? 0;
        $activeSessions = rand(50, 200); // Placeholder for now

        return view('superadmin.analytics', compact(
            'totalTenants',
            'activeTenants',
            'suspendedTenants',
            'totalUsers',
            'totalClasses',
            'totalCourses',
            'totalRevenue',
            'pendingPayments',
            'activeSessions'
        ));
    }

    public function schools()
    {
        // Get all tenants with their domains and statistics
        $tenants = Tenant::with('domains')->get();

        // Calculate statistics for each school
        $schools = $tenants->map(function ($tenant) {
            // Get tenant-specific statistics (simplified for now)
            $tenantId = $tenant->id;

            // Count users for this tenant
            $userCount = \App\Models\User::where('tenant_id', $tenantId)->count();

            // Count classes for this tenant (would need tenant-specific query in real implementation)
            $classCount = 0; // Placeholder

            // Count courses for this tenant (would need tenant-specific query in real implementation)
            $courseCount = 0; // Placeholder

            // Count assignments for this tenant (would need tenant-specific query in real implementation)
            $assignmentCount = 0; // Placeholder

            // Get revenue for this tenant
            $revenue = \App\Models\Payment::where('tenant_id', $tenantId)
                ->where('status', 'completed')
                ->sum('amount') ?? 0;

            return [
                'tenant' => $tenant,
                'domain' => $tenant->domains->first(),
                'stats' => [
                    'users' => $userCount,
                    'classes' => $classCount,
                    'courses' => $courseCount,
                    'assignments' => $assignmentCount,
                    'revenue' => $revenue,
                ],
                'status' => isset($tenant->data['suspended']) && $tenant->data['suspended'] ? 'suspended' : 'active',
                'level' => $tenant->school_level ?? 'unknown',
            ];
        });

        // Group schools by level
        $schoolsByLevel = [
            'primary' => $schools->where('level', 'primary'),
            'secondary' => $schools->where('level', 'secondary'),
            'tertiary' => $schools->where('level', 'tertiary'),
        ];

        // Overall statistics
        $totalSchools = $schools->count();
        $activeSchools = $schools->where('status', 'active')->count();
        $suspendedSchools = $schools->where('status', 'suspended')->count();
        $totalUsers = $schools->sum('stats.users');
        $totalRevenue = $schools->sum('stats.revenue');

        return view('superadmin.schools', compact(
            'schools',
            'schoolsByLevel',
            'totalSchools',
            'activeSchools',
            'suspendedSchools',
            'totalUsers',
            'totalRevenue'
        ));
    }

    public function settings()
    {
        $superadmin = auth()->user();
        return view('superadmin.settings.index', compact('superadmin'));
    }

    public function updateSettings(Request $request)
    {
        $superadmin = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $superadmin->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $superadmin->update($request->only([
            'name', 'email', 'phone_number', 'address', 'gender'
        ]));

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $superadmin = auth()->user();

        if (!\Hash::check($request->current_password, $superadmin->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $superadmin->update([
            'password' => \Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Password updated successfully!');
    }

    public function uploadProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $superadmin = auth()->user();

        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($superadmin->profile_picture && \Storage::disk('public')->exists('profile-pictures/' . $superadmin->profile_picture)) {
                \Storage::disk('public')->delete('profile-pictures/' . $superadmin->profile_picture);
            }

            $file = $request->file('profile_picture');
            $fileName = time() . '_' . $superadmin->id . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profile-pictures', $fileName, 'public');

            $superadmin->update(['profile_picture' => $filePath]);
        }

        return redirect()->back()->with('success', 'Profile picture updated successfully!');
    }

    public function deleteProfilePicture()
    {
        $superadmin = auth()->user();

        if ($superadmin->profile_picture && \Storage::disk('public')->exists('profile-pictures/' . $superadmin->profile_picture)) {
            \Storage::disk('public')->delete('profile-pictures/' . $superadmin->profile_picture);
            $superadmin->update(['profile_picture' => null]);
        }

        return redirect()->back()->with('success', 'Profile picture removed successfully!');
    }

    public function updatePreferences(Request $request)
    {
        $superadmin = auth()->user();

        $request->validate([
            'email_notifications' => 'nullable|boolean',
            'profile_visibility' => 'nullable|boolean',
            'timezone' => 'nullable|string|in:UTC,America/New_York,America/Chicago,America/Denver,America/Los_Angeles,Europe/London,Europe/Paris,Asia/Tokyo,Australia/Sydney,Africa/Kampala',
        ]);

        $preferences = [
            'email_notifications' => $request->has('email_notifications') ? true : false,
            'profile_visibility' => $request->has('profile_visibility') ? true : false,
            'timezone' => $request->input('timezone', 'Africa/Kampala'),
        ];

        $superadmin->update($preferences);

        return redirect()->back()->with('success', 'Preferences updated successfully!');
    }
}
