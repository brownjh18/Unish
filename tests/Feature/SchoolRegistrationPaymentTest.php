<?php

namespace Tests\Feature;

use App\Mail\SchoolVerificationMail;
use App\Models\RegistrationPayment;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SchoolRegistrationPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.pesapal.mock' => true,
            'registration.fee' => 50000,
            'registration.currency' => 'UGX',
        ]);
    }

    public function test_school_details_step_creates_tenant_and_redirects_to_payment(): void
    {
        $response = $this->post('/register', $this->registrationPayload());

        $response->assertRedirect(route('school.payment.show'));
        $this->assertAuthenticated();

        $admin = User::where('email', 'admin@testacademy.test')->firstOrFail();
        $tenant = Tenant::findOrFail($admin->tenant_id);

        $this->assertSame('self_service', $tenant->data['registration_source']);
        $this->assertSame('pending', $tenant->verification_status);
        $this->assertSame('unpaid', $tenant->payment_status);
        $this->assertNotNull($tenant->domain()->first());
    }

    public function test_payment_page_shows_the_registration_fee(): void
    {
        $tenant = $this->makeTenant();
        $admin = $this->makeAdmin($tenant);

        $response = $this->actingAs($admin)->get(route('school.payment.show'));

        $response->assertOk();
        $response->assertSee('Complete your payment');
        $response->assertSee('50,000');
        $response->assertSee('Pesapal');
    }

    public function test_checkout_and_mock_payment_mark_the_school_as_paid(): void
    {
        $tenant = $this->makeTenant();
        $admin = $this->makeAdmin($tenant);

        $response = $this->actingAs($admin)->post(route('school.payment.checkout'));

        $response->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertStringContainsString('/register/payment/mock/', $location);

        $payment = RegistrationPayment::where('tenant_id', $tenant->id)->firstOrFail();
        $this->assertSame('pending', $payment->status);
        $this->assertNotNull($payment->tracking_id);

        $this->get($location)
            ->assertRedirect(route('tenant.pending'));

        $this->assertSame('paid', $tenant->fresh()->payment_status);
        $this->assertSame('completed', $payment->fresh()->status);
    }

    public function test_callback_marks_payment_and_tenant_as_paid(): void
    {
        $tenant = $this->makeTenant();
        $admin = $this->makeAdmin($tenant);

        $payment = RegistrationPayment::create([
            'tenant_id' => $tenant->id,
            'reference' => 'UNISH-CALLBACK01',
            'tracking_id' => 'MOCK-UNISH-CALLBACK01',
            'amount' => 50000,
            'currency' => 'UGX',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->get(route('school.payment.callback', [
            'OrderTrackingId' => $payment->tracking_id,
            'OrderMerchantReference' => $payment->reference,
        ]))->assertRedirect(route('tenant.pending'));

        $this->assertSame('completed', $payment->fresh()->status);
        $this->assertSame('paid', $tenant->fresh()->payment_status);
    }

    public function test_unpaid_school_cannot_be_verified(): void
    {
        $tenant = $this->makeTenant();
        $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

        $response = $this->actingAs($superadmin)
            ->post(route('superadmin.tenants.verify', $tenant->id));

        $response->assertRedirect(route('superadmin.tenants.show', $tenant->id));
        $response->assertSessionHas('error');

        $this->assertSame('pending', $tenant->fresh()->verification_status);
        $this->assertSame('unpaid', $tenant->fresh()->payment_status);
    }

    public function test_paid_school_can_be_verified_and_gets_an_email(): void
    {
        Mail::fake();

        $tenant = $this->makeTenant();
        $tenant->update(['payment_status' => 'paid', 'paid_at' => now()]);
        $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

        $response = $this->actingAs($superadmin)
            ->post(route('superadmin.tenants.verify', $tenant->id));

        $response->assertRedirect(route('superadmin.tenants.show', $tenant->id));
        $response->assertSessionHas('success');

        $this->assertSame('verified', $tenant->fresh()->verification_status);
        Mail::assertSent(SchoolVerificationMail::class);
    }

    public function test_pending_school_is_redirected_to_verification_but_can_reach_payment(): void
    {
        $tenant = $this->makeTenant();
        $admin = $this->makeAdmin($tenant);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertRedirect(route('tenant.pending'));

        $this->actingAs($admin)
            ->get(route('school.payment.show'))
            ->assertOk();
    }

    private function makeTenant(): Tenant
    {
        return Tenant::create([
            'id' => 'test-academy-'.uniqid(),
            'school_level' => 'secondary',
            'school_category' => 'both',
            'verification_status' => 'pending',
            'payment_status' => 'unpaid',
            'data' => [
                'school_name' => 'Test Academy',
                'address' => 'Kampala, Uganda',
                'phone' => '+256700000000',
                'email' => 'info@testacademy.test',
                'registration_source' => 'self_service',
                'status' => 'pending_verification',
            ],
        ]);
    }

    private function makeAdmin(Tenant $tenant): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'tenant_id' => $tenant->id,
        ]);
    }

    private function registrationPayload(): array
    {
        return [
            'school_name' => 'Test Academy',
            'school_level' => 'secondary',
            'school_category' => 'both',
            'school_address' => 'Kampala, Uganda',
            'school_phone' => '+256700000000',
            'school_email' => 'info@testacademy.test',
            'school_website' => null,
            'domain' => 'testacademy.unish.test',
            'admin_first_name' => 'Test',
            'admin_last_name' => 'Admin',
            'admin_phone' => '+256700000001',
            'admin_gender' => 'male',
            'admin_address' => 'Kampala, Uganda',
            'admin_email' => 'admin@testacademy.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ];
    }
}
