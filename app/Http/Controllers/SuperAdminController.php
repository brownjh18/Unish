<?php

namespace App\Http\Controllers;

use App\Mail\SchoolVerificationMail;
use App\Models\Domain;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\RecycleBinEntry;
use App\Models\RegistrationPayment;
use App\Models\Tenant;
use App\Models\User;
use App\Services\SchoolArchiveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->check() && auth()->user()->role === 'superadmin', 403);

            return $next($request);
        });
    }

    public function dashboard()
    {
        $tenants = Tenant::with('domains')->orderByDesc('created_at')->take(6)->get();

        $totalTenants = Tenant::count();
        $activeTenants = Tenant::where('verification_status', 'verified')->count();
        $pendingTenants = Tenant::where('verification_status', 'pending')->count();
        $suspendedTenants = Tenant::where('data->suspended', true)->count();

        $totalUsers = User::withoutGlobalScopes()->count();
        $totalStudents = User::withoutGlobalScopes()->where('role', 'student')->count();
        $totalTeachers = User::withoutGlobalScopes()->where('role', 'teacher')->count();
        $totalRevenue = \App\Models\Payment::withoutGlobalScopes()->where('status', 'completed')->sum('amount');

        $recentPayments = \App\Models\RegistrationPayment::latest()->take(5)->get();

        return view('superadmin.dashboard', compact(
            'tenants',
            'totalTenants',
            'activeTenants',
            'pendingTenants',
            'suspendedTenants',
            'totalUsers',
            'totalStudents',
            'totalTeachers',
            'totalRevenue',
            'recentPayments'
        ));
    }

    public function tenants(Request $request)
    {
        $query = Tenant::with('domains')->withCount('users');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('data->school_name', 'like', '%'.$search.'%')
                    ->orWhere('id', 'like', '%'.$search.'%')
                    ->orWhereHas('domains', fn ($domain) => $domain->where('domain', 'like', '%'.$search.'%'));
            });
        }

        if ($request->filled('status')) {
            if ($request->get('status') === 'suspended') {
                $query->where('data->suspended', true);
            } else {
                $query->where('verification_status', $request->get('status'));
            }
        }

        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'name_asc' => $query->orderBy('data->school_name'),
            'name_desc' => $query->orderByDesc('data->school_name'),
            default => $query->orderByDesc('created_at'),
        };

        $tenants = $query->paginate(12)->withQueryString();

        $stats = [
            'total' => Tenant::count(),
            'verified' => Tenant::where('verification_status', 'verified')->count(),
            'pending' => Tenant::where('verification_status', 'pending')->count(),
            'suspended' => Tenant::where('data->suspended', true)->count(),
        ];

        return view('superadmin.tenants.index', compact('tenants', 'stats'));
    }

    public function pendingTenants()
    {
        $tenants = Tenant::with('domains')
            ->withCount('users')
            ->where('verification_status', 'pending')
            ->orderBy('created_at')
            ->paginate(12);

        return view('superadmin.tenants.pending', compact('tenants'));
    }

    public function createTenantForm()
    {
        return view('superadmin.tenants.create');
    }

    public function activity()
    {
        $logs = \App\Models\AuditLog::with('user')->latest()->paginate(25);

        return view('superadmin.activity', compact('logs'));
    }

    public function users(Request $request)
    {
        $query = \App\Models\User::withoutGlobalScopes()->with('tenant');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }

        if ($request->filled('tenant_id')) {
            $query->where('tenant_id', $request->string('tenant_id'));
        }

        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            default => $query->orderByDesc('created_at'),
        };

        $users = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => \App\Models\User::withoutGlobalScopes()->count(),
            'students' => \App\Models\User::withoutGlobalScopes()->where('role', 'student')->count(),
            'teachers' => \App\Models\User::withoutGlobalScopes()->where('role', 'teacher')->count(),
            'admins' => \App\Models\User::withoutGlobalScopes()->whereIn('role', ['admin', 'superadmin'])->count(),
        ];

        $tenants = \App\Models\Tenant::orderBy('id')->get(['id', 'data', 'school_level']);

        return view('superadmin.users.index', compact('users', 'stats', 'tenants'));
    }

    public function createTenant(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'school_level' => 'required|in:primary,secondary,tertiary',
            'school_category' => 'nullable|string|max:50',
            'school_category' => 'nullable|string|max:50',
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
        $tenantId = strtolower(str_replace(' ', '_', $request->school_name)).'_'.time();

        // Create tenant
        $tenant = Tenant::create([
            'id' => $tenantId,
            'school_level' => $request->school_level,
            'school_category' => $request->school_category,
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'payment_status' => 'paid',
            'paid_at' => now(),
            'data' => [
                'school_name' => $request->school_name,
                'school_code' => \App\Models\Tenant::generateSchoolCode($request->school_name),
                'address' => $request->school_address,
                'phone' => $request->school_phone,
                'email' => $request->school_email,
                'website' => $request->school_website,
                'status' => 'active',
                'created_at' => now()->toDateTimeString(),
            ],
        ]);

        // Create domain
        $tenant->domains()->create(['domain' => $request->domain]);

        // Create admin user in central database (simplified for now)
        \App\Models\User::create([
            'name' => $request->admin_first_name.' '.$request->admin_last_name,
            'email' => $request->admin_email,
            'password' => bcrypt($request->password),
            'role' => 'admin',
            'tenant_id' => $tenant->id,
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

        $entry = app(\App\Services\SchoolArchiveService::class)->archive($tenant, auth()->user());

        return redirect()->route('superadmin.recycle-bin.index')
            ->with('success', 'School "'.$entry->school_name.'" moved to the recycle bin. Its data is preserved and the email addresses can now be reused.');
    }

    public function showTenant($id)
    {
        $tenant = Tenant::with(['domains', 'latestRegistrationPayment'])->findOrFail($id);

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

    public function verifyTenant($id)
    {
        $tenant = Tenant::findOrFail($id);
        $redirectTo = request('redirect_to') ?: route('superadmin.tenants.show', $tenant->id);

        if ($tenant->requiresPaymentBeforeVerification()) {
            return redirect($redirectTo)
                ->with('error', 'This school has not completed its registration payment yet.');
        }

        $tenant->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'data' => array_merge($tenant->data ?? [], ['status' => 'active']),
        ]);

        $mailed = $this->sendVerificationEmail($tenant, 'verified');

        $message = 'School verified successfully. Essential functions are now active.';
        $message .= $mailed
            ? ' A confirmation email has been sent to the school email address.'
            : ' The confirmation email could not be sent — please check the mail configuration.';

        return redirect($redirectTo)->with('success', $message);
    }

    public function rejectTenant($id)
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->update([
            'verification_status' => 'rejected',
            'verified_at' => null,
            'verified_by' => auth()->id(),
            'data' => array_merge($tenant->data ?? [], ['status' => 'rejected']),
        ]);

        $mailed = $this->sendVerificationEmail($tenant, 'rejected');
        $redirectTo = request('redirect_to') ?: route('superadmin.tenants.show', $tenant->id);

        $message = 'School verification rejected.';
        $message .= $mailed
            ? ' The school email address has been notified.'
            : ' The notification email could not be sent — please check the mail configuration.';

        return redirect($redirectTo)->with('success', $message);
    }

    public function approveSchoolNameChange($id)
    {
        $tenant = Tenant::findOrFail($id);
        $data = $tenant->data ?? [];
        $req = $data['name_change_request'] ?? null;
        if (! $req || ($req['status'] ?? '') !== 'pending') {
            return back()->withErrors(['name_change' => 'No pending school name change request.']);
        }
        $oldName = $data['school_name'] ?? $tenant->school_name;
        $data['school_name'] = $req['requested_name'];
        $data['name_change_request'] = array_merge($req, [
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now()->toDateTimeString(),
            'old_name' => $oldName,
        ]);
        $tenant->data = $data;
        $tenant->save();

        $redirectTo = request('redirect_to') ?: route('superadmin.tenants.show', $tenant->id);
        return redirect($redirectTo)->with('success', 'School name change approved.');
    }

    public function rejectSchoolNameChange(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);
        $data = $tenant->data ?? [];
        $req = $data['name_change_request'] ?? null;
        if (! $req || ($req['status'] ?? '') !== 'pending') {
            return back()->withErrors(['name_change' => 'No pending school name change request.']);
        }
        $data['name_change_request'] = array_merge($req, [
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now()->toDateTimeString(),
            'review_note' => $request->input('review_note'),
        ]);
        $tenant->data = $data;
        $tenant->save();

        $redirectTo = request('redirect_to') ?: route('superadmin.tenants.show', $tenant->id);
        return redirect($redirectTo)->with('success', 'School name change request rejected.');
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
        $nameChangeRequests = \App\Models\SchoolNameChangeRequest::where('tenant_id', $tenant->id)->latest()->take(10)->get();

        return view('superadmin.tenant-edit', compact('tenant', 'nameChangeRequests'));
    }

    public function updateTenant(Request $request, $id)
    {
        // Simple debug - write to a file to confirm method is called
        file_put_contents(storage_path('logs/update_debug.log'), now()." - UpdateTenant called for ID: {$id}\n", FILE_APPEND);

        // Debug logging
        \Log::info('UpdateTenant called', [
            'id' => $id,
            'request_data' => $request->all(),
            'method' => $request->method(),
            'has_file' => $request->hasFile('logo'),
            'user_agent' => $request->userAgent(),
            'ip' => $request->ip(),
        ]);

        // Check if tenant exists
        $tenant = Tenant::find($id);
        if (! $tenant) {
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
                'student_number_format' => 'nullable|string|max:64',
                'domain' => 'required|string|unique:domains,domain,'.$tenant->id.',tenant_id',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            \Log::info('Validation passed for tenant update', ['id' => $id]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed for tenant update', [
                'id' => $id,
                'errors' => $e->errors(),
                'request_data' => $request->all(),
            ]);

            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Unexpected error during validation', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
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
        $mergedData = array_merge($tenant->data ?? [], [
                'school_name' => $request->school_name,
                'address' => $request->address,
                'phone' => $request->phone,
                'email' => $request->email,
                'website' => $request->website,
                'student_number_format' => $request->input('student_number_format'),
                'updated_at' => now(),
            ]);
        if (empty($mergedData['school_code'])) {
            $mergedData['school_code'] = \App\Models\Tenant::generateSchoolCode($request->school_name);
        }
        $updatedData = [
            'school_level' => $request->school_level,
            'school_category' => $request->school_category,
            'logo' => $logoPath,
            'data' => $mergedData,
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
                'data' => $tenant->data,
            ]);

        } catch (\Exception $e) {
            \Log::error('Database update failed', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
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
        file_put_contents(storage_path('logs/update_debug.log'), now()." - Test method called\n", FILE_APPEND);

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
        $pendingTenants = Tenant::where('verification_status', 'pending')->count();

        $totalUsers = \App\Models\User::withoutGlobalScopes()->count();
        $totalStudents = \App\Models\User::withoutGlobalScopes()->where('role', 'student')->count();
        $totalTeachers = \App\Models\User::withoutGlobalScopes()->where('role', 'teacher')->count();
        $totalAdmins = \App\Models\User::withoutGlobalScopes()->where('role', 'admin')->count();
        $totalClasses = \App\Models\SchoolClass::withoutGlobalScopes()->count();
        $totalCourses = \App\Models\Course::withoutGlobalScopes()->count();
        $totalRevenue = \App\Models\Payment::withoutGlobalScopes()->where('status', 'completed')->sum('amount') ?? 0;
        $pendingPayments = \App\Models\Invoice::withoutGlobalScopes()->whereIn('status', ['pending', 'unpaid', 'overdue'])->count();

        $levelBreakdown = Tenant::selectRaw('school_level, COUNT(*) as total')
            ->groupBy('school_level')
            ->get();

        $recentTenants = Tenant::with('domains')->orderByDesc('created_at')->take(8)->get();

        return view('superadmin.analytics', compact(
            'totalTenants',
            'activeTenants',
            'suspendedTenants',
            'pendingTenants',
            'totalUsers',
            'totalStudents',
            'totalTeachers',
            'totalAdmins',
            'totalClasses',
            'totalCourses',
            'totalRevenue',
            'pendingPayments',
            'levelBreakdown',
            'recentTenants'
        ));
    }

    /**
     * Notify the school about a verification decision.
     */
    private function sendVerificationEmail(Tenant $tenant, string $status): bool
    {
        try {
            $admin = User::withoutGlobalScopes()
                ->where('tenant_id', $tenant->id)
                ->where('role', 'admin')
                ->orderBy('id')
                ->first();

            // Verification updates go to the school's official email first,
            // falling back to the administrator account if none was provided.
            $to = $tenant->data['email'] ?? null;

            if (! $to) {
                $to = $admin?->email;
            }

            if (! $to) {
                return false;
            }

            Mail::to($to)->send(new SchoolVerificationMail($tenant, $status, $tenant->school_name));

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    // -----------------------------------------------------------------
    // Platform finance
    // -----------------------------------------------------------------

    public function finance(Request $request)
    {
        $currency = strtoupper((string) config('registration.currency', 'UGX'));

        $stats = [
            'registration_revenue' => (float) RegistrationPayment::where('status', 'completed')->sum('amount'),
            'registration_pending' => (float) RegistrationPayment::where('status', 'pending')->sum('amount'),
            'fees_collected' => (float) Payment::withoutGlobalScopes()->where('status', 'completed')->sum('amount'),
            'fees_pending' => (float) Payment::withoutGlobalScopes()->where('status', 'pending')->sum('amount'),
            'schools_paid' => (int) RegistrationPayment::where('status', 'completed')->distinct('tenant_id')->count('tenant_id'),
            'transactions' => (int) Payment::withoutGlobalScopes()->where('status', 'completed')->count(),
        ];

        $recentRegistrations = RegistrationPayment::with('tenant')
            ->latest()
            ->take(8)
            ->get();

        $recentPayments = Payment::withoutGlobalScopes()
            ->with(['invoice.student'])
            ->latest()
            ->take(8)
            ->get();

        $monthly = Payment::withoutGlobalScopes()
            ->selectRaw("strftime('%Y-%m', COALESCE(processed_at, created_at)) as month, SUM(amount) as total")
            ->where('status', 'completed')
            ->groupBy('month')
            ->orderByDesc('month')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        return view('superadmin.finance.index', compact('stats', 'recentRegistrations', 'recentPayments', 'monthly', 'currency'));
    }

    public function payments(Request $request)
    {
        $currency = strtoupper((string) config('registration.currency', 'UGX'));
        $query = Payment::withoutGlobalScopes()->with(['invoice.student']);

        if ($request->filled('search')) {
            $search = trim((string) $request->get('search'));
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('transaction_id', 'like', "%{$search}%")
                    ->orWhere('payment_method', 'like', "%{$search}%")
                    ->orWhereHas('invoice.student', function ($s) use ($search) {
                        $s->withoutGlobalScopes()->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'amount_desc' => $query->orderByDesc('amount'),
            'amount_asc' => $query->orderBy('amount'),
            default => $query->orderByDesc('created_at'),
        };

        $payments = $query->paginate(20)->withQueryString();

        $stats = [
            'completed' => (float) Payment::withoutGlobalScopes()->where('status', 'completed')->sum('amount'),
            'pending' => (float) Payment::withoutGlobalScopes()->where('status', 'pending')->sum('amount'),
            'failed' => (float) Payment::withoutGlobalScopes()->where('status', 'failed')->sum('amount'),
            'count' => (int) Payment::withoutGlobalScopes()->count(),
        ];

        return view('superadmin.finance.payments', compact('payments', 'stats', 'currency'));
    }

    public function registrationPayments(Request $request)
    {
        $currency = strtoupper((string) config('registration.currency', 'UGX'));
        $query = RegistrationPayment::with('tenant');

        if ($request->filled('search')) {
            $search = trim((string) $request->get('search'));
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('tracking_id', 'like', "%{$search}%")
                    ->orWhere('tenant_id', 'like', "%{$search}%")
                    ->orWhereHas('tenant', function ($t) use ($search) {
                        $t->where('data->school_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'amount_desc' => $query->orderByDesc('amount'),
            'amount_asc' => $query->orderBy('amount'),
            default => $query->orderByDesc('created_at'),
        };

        $payments = $query->paginate(20)->withQueryString();

        $stats = [
            'completed' => (float) RegistrationPayment::where('status', 'completed')->sum('amount'),
            'pending' => (float) RegistrationPayment::where('status', 'pending')->sum('amount'),
            'failed' => (float) RegistrationPayment::where('status', 'failed')->sum('amount'),
            'count' => (int) RegistrationPayment::count(),
        ];

        return view('superadmin.finance.registrations', compact('payments', 'stats', 'currency'));
    }

    // -----------------------------------------------------------------
    // Subscription plans
    // -----------------------------------------------------------------

    public function plans()
    {
        $plans = Plan::orderBy('sort_order')->orderBy('price')->get();

        return view('superadmin.plans.index', compact('plans'));
    }

    public function createPlan()
    {
        $plan = new Plan([
            'currency' => strtoupper((string) config('registration.currency', 'UGX')),
            'period' => 'term',
            'active' => true,
            'sort_order' => (int) Plan::max('sort_order') + 1,
        ]);

        return view('superadmin.plans.form', compact('plan'));
    }

    public function storePlan(Request $request)
    {
        $data = $this->validatePlan($request);
        $data['key'] = $this->uniquePlanKey($data['name']);

        Plan::create($data);

        return redirect()->route('superadmin.plans.index')->with('success', 'Plan created.');
    }

    public function editPlan(Plan $plan)
    {
        return view('superadmin.plans.form', compact('plan'));
    }

    public function updatePlan(Request $request, Plan $plan)
    {
        $data = $this->validatePlan($request, $plan);
        $plan->update($data);

        return redirect()->route('superadmin.plans.index')->with('success', 'Plan updated.');
    }

    public function destroyPlan(Plan $plan)
    {
        $plan->delete();

        return redirect()->route('superadmin.plans.index')->with('success', 'Plan removed.');
    }

    private function validatePlan(Request $request, ?Plan $plan = null): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:8',
            'period' => 'required|string|max:30',
            'tagline' => 'nullable|string|max:160',
            'features_text' => 'nullable|string|max:4000',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'popular' => 'nullable|boolean',
            'active' => 'nullable|boolean',
        ]);

        $features = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['features_text'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        return [
            'name' => $validated['name'],
            'price' => $validated['price'],
            'currency' => strtoupper($validated['currency']),
            'period' => Str::lower(trim($validated['period'])),
            'tagline' => $validated['tagline'] ?: null,
            'features' => $features,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'popular' => $request->boolean('popular'),
            'active' => $request->boolean('active'),
        ];
    }

    private function uniquePlanKey(string $name): string
    {
        $base = Str::slug($name);
        $base = $base !== '' ? $base : 'plan';
        $key = $base;
        $i = 2;

        while (Plan::where('key', $key)->exists()) {
            $key = $base.'-'.$i;
            $i++;
        }

        return $key;
    }

    // -----------------------------------------------------------------
    // Recycle bin
    // -----------------------------------------------------------------

    public function recycleBin()
    {
        $entries = RecycleBinEntry::pending()->paginate(20);
        $restored = RecycleBinEntry::whereNotNull('restored_at')->latest('restored_at')->take(10)->get();

        return view('superadmin.recycle-bin.index', compact('entries', 'restored'));
    }

    public function restoreRecycleBin(RecycleBinEntry $entry)
    {
        if ($entry->isRestored()) {
            return back()->with('error', 'This school has already been restored.');
        }

        $result = app(SchoolArchiveService::class)->restore($entry, auth()->user());

        return redirect()->route('superadmin.recycle-bin.index')
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function purgeRecycleBin(RecycleBinEntry $entry)
    {
        $name = $entry->school_name;
        app(SchoolArchiveService::class)->purge($entry);

        return redirect()->route('superadmin.recycle-bin.index')
            ->with('success', 'School "'.$name.'" was permanently deleted.');
    }

    // Library
    public function library()
    {
        $resources = \App\Models\LibraryResource::withoutGlobalScope(\App\Scopes\TenantScope::class)->with('uploader')->latest()->get();
        return view('superadmin.library.index', compact('resources'));
    }
    public function createLibraryResource()
    {
        return view('superadmin.library.create');
    }
    public function storeLibraryResource(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'target_school_level' => 'required|in:primary,secondary,tertiary,primary_international,secondary_international,all',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,mp4,webm,mov,avi,mkv,mp3,wav,jpg,jpeg,png,gif,webp|max:51200',
        ]);
        $file = $request->file('file');
        $path = $file->store('library', 'public');
        \App\Models\LibraryResource::withoutGlobalScope(\App\Scopes\TenantScope::class)->create([
            'tenant_id' => null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'],
            'target_school_level' => $data['target_school_level'],
            'file_path' => $path,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
            'is_public' => true,
            'is_global' => true,
        ]);
        return redirect()->route('superadmin.library.index')->with('success', 'Global resource uploaded.');
    }
    public function showLibraryResource(\App\Models\LibraryResource $resource)
    {
        $resource->load('uploader');
        return view('superadmin.library.show', compact('resource'));
    }
    public function destroyLibraryResource(\App\Models\LibraryResource $resource)
    {
        if ($resource->file_path && \Storage::disk('public')->exists($resource->file_path)) \Storage::disk('public')->delete($resource->file_path);
        $resource->delete();
        return redirect()->route('superadmin.library.index')->with('success', 'Resource deleted.');
    }

}
