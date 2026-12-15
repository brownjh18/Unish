<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeatureCoverageTest extends TestCase
{
    use RefreshDatabase;

    public function test_timetable_page_loads_for_admin(): void
    {
        $tenant = Tenant::create(['id' => 't1', 'data' => ['school_name' => 'S1']]);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $this->actingAs($admin)->get('/timetable')->assertStatus(200);
    }

    public function test_attendance_export_requires_admin_or_teacher(): void
    {
        $tenant = Tenant::create(['id' => 't1', 'data' => ['school_name' => 'S1']]);
        $student = User::factory()->create(['role' => 'student', 'tenant_id' => $tenant->id]);
        $this->actingAs($student)->get('/attendance/export')->assertStatus(403);
    }

    public function test_notification_preferences_page_loads(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $this->actingAs($user)->get('/notification-preferences')->assertStatus(200);
    }

    public function test_student_cannot_export_attendance(): void
    {
        $tenant = Tenant::create(['id' => 't2', 'data' => ['school_name' => 'S2']]);
        $student = User::factory()->create(['role' => 'student', 'tenant_id' => $tenant->id]);
        $this->actingAs($student)->get('/attendance/export')->assertStatus(403);
    }
}
