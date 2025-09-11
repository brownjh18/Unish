<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\Domain;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $tenants = Tenant::with('domains')->get();
        return view('superadmin.dashboard', compact('tenants'));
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
            'school_level' => $request->school_level,
            'data' => [
                'school_name' => $request->school_name,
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
        $tenant->update(['data->suspended' => true]);

        $redirectTo = request('redirect_to') ?: route('superadmin.tenants.show', $tenant->id);
        return redirect($redirectTo)->with('success', 'School suspended successfully');
    }

    public function activateTenant($id)
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->update(['data->suspended' => false]);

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
            'school_level' => $request->school_level,
            'logo' => $logoPath,
            'data' => array_merge($tenant->data ?? [], [
                'school_name' => $request->school_name,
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
        $totalRevenue = \App\Models\Payment::where('status', 'completed')->sum('amount') ?? 0;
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
}
