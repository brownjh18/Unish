<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_only_sees_own_tenant_classes(): void
    {
        $t1 = Tenant::create(['id' => 't1', 'data' => ['school_name' => 'S1']]);
        $t2 = Tenant::create(['id' => 't2', 'data' => ['school_name' => 'S2']]);
        $admin1 = User::factory()->create(['role' => 'admin', 'tenant_id' => $t1->id]);
        User::factory()->create(['role' => 'admin', 'tenant_id' => $t2->id]);

        SchoolClass::create(['name' => 'Class A', 'tenant_id' => $t1->id]);
        SchoolClass::create(['name' => 'Class B', 'tenant_id' => $t2->id]);

        $this->actingAs($admin1);
        $this->assertCount(1, SchoolClass::all());
        $this->assertEquals('Class A', SchoolClass::first()->name);
    }

    public function test_superadmin_without_tenant_sees_all(): void
    {
        $t1 = Tenant::create(['id' => 't1', 'data' => ['school_name' => 'S1']]);
        $super = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);
        SchoolClass::create(['name' => 'Class A', 'tenant_id' => $t1->id]);
        SchoolClass::create(['name' => 'Class B', 'tenant_id' => null]);

        $this->actingAs($super);
        $this->assertCount(2, SchoolClass::withoutGlobalScopes()->get()); // without scope sees all; with scope also sees all because no tenant
        $this->assertCount(2, SchoolClass::all());
    }
}
