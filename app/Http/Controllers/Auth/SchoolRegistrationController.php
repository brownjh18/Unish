<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Database\Models\Tenant;

class SchoolRegistrationController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register-school');
    }

    public function register(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'school_address' => 'required|string|max:500',
            'school_phone' => 'required|string|max:20',
            'school_email' => 'required|email',
            'school_website' => 'nullable|url',
            'domain' => 'required|string|unique:domains,domain',
            'admin_first_name' => 'required|string|max:255',
            'admin_last_name' => 'required|string|max:255',
            'admin_phone' => 'required|string|max:20',
            'admin_gender' => 'required|in:male,female,other',
            'admin_address' => 'required|string|max:500',
            'admin_email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::beginTransaction();

        try {
            // Generate unique tenant ID
            $tenantId = Str::uuid();

            // Create tenant
            $tenant = Tenant::create([
                'id' => $tenantId,
                'data' => [
                    'school_name' => $request->school_name,
                    'school_address' => $request->school_address,
                    'school_phone' => $request->school_phone,
                    'school_email' => $request->school_email,
                    'school_website' => $request->school_website,
                    'status' => 'active',
                    'subscription_status' => 'trial',
                    'created_at' => now(),
                ]
            ]);

            // Create domain for the tenant
            $domain = Domain::create([
                'domain' => $request->domain,
                'tenant_id' => $tenant->id,
            ]);

            // Create the admin user in the tenant database
            tenancy()->initialize($tenant);

            User::create([
                'name' => $request->admin_first_name . ' ' . $request->admin_last_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->password),
                'role' => 'admin',
                'phone_number' => $request->admin_phone,
                'gender' => $request->admin_gender,
                'address' => $request->admin_address,
                'email_verified_at' => now(),
            ]);

            tenancy()->end();

            DB::commit();

            return redirect()->route('login')
                ->with('success', 'School registered successfully! Your school domain is: ' . $request->domain)
                ->with('domain', $request->domain)
                ->with('admin_email', $request->admin_email);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()]);
        }
    }

}
