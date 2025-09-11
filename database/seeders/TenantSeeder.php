<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Stancl\Tenancy\Database\Models\Tenant;
use Stancl\Tenancy\Database\Models\Domain;
use Illuminate\Support\Facades\Hash;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if tenant already exists
        $existingTenant = Tenant::find('school1');
        if ($existingTenant) {
            $this->command->info('Tenant school1 already exists. Skipping creation.');
            $tenant = $existingTenant;
        } else {
            // Create a test tenant (school)
            $tenant = Tenant::create([
                'id' => 'school1',
                'data' => [
                    'name' => 'Test School',
                    'email' => 'admin@school1.com',
                    'phone' => '+256700000000',
                    'address' => 'Kampala, Uganda',
                    'subscription_status' => 'active',
                ]
            ]);
        }

        // Check if domain already exists
        $existingDomain = Domain::where('domain', 'school1.localhost')->first();
        if ($existingDomain) {
            $this->command->info('Domain school1.localhost already exists. Skipping creation.');
            $domain = $existingDomain;
        } else {
            // Create domain for the tenant
            $domain = Domain::create([
                'domain' => 'school1.localhost',
                'tenant_id' => $tenant->id,
            ]);
        }

        // Run tenant migrations and seed data
        $tenant->run(function () {
            // Create users for this tenant (only if they don't exist)
            if (!\App\Models\User::where('email', 'school1@school.com')->exists()) {
                \App\Models\User::create([
                    'name' => 'School Admin',
                    'email' => 'school1@school.com',
                    'password' => Hash::make('password'),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]);
            }

            if (!\App\Models\User::where('email', 'teacher@school1.com')->exists()) {
                \App\Models\User::create([
                    'name' => 'John Teacher',
                    'email' => 'teacher@school1.com',
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                    'email_verified_at' => now(),
                ]);
            }

            if (!\App\Models\User::where('email', 'student@school1.com')->exists()) {
                \App\Models\User::create([
                    'name' => 'Jane Student',
                    'email' => 'student@school1.com',
                    'password' => Hash::make('password'),
                    'role' => 'student',
                    'email_verified_at' => now(),
                ]);
            }

            // Create sample data (always create since we're in a tenant context)
            try {
                // Create a test class
                $class = \App\Models\SchoolClass::create([
                    'name' => 'Grade 10A',
                    'description' => 'Mathematics and Science Class',
                    'teacher_id' => \App\Models\User::where('email', 'teacher@school1.com')->first()->id,
                ]);

                // Create a test course
                $course = \App\Models\Course::create([
                    'name' => 'Advanced Mathematics',
                    'description' => 'Advanced mathematics course for grade 10',
                    'class_id' => $class->id,
                    'teacher_id' => \App\Models\User::where('email', 'teacher@school1.com')->first()->id,
                ]);

                // Create a test assignment
                \App\Models\Assignment::create([
                    'title' => 'Algebra Homework',
                    'description' => 'Complete exercises 1-20 from chapter 5',
                    'course_id' => $course->id,
                    'due_date' => now()->addDays(7),
                    'max_score' => 100,
                ]);

                $this->command->info('Sample data created successfully for tenant.');
            } catch (\Exception $e) {
                $this->command->info('Sample data may already exist: ' . $e->getMessage());
            }
        });

        $this->command->info('Test tenant created successfully!');
        $this->command->info('Domain: school1.localhost');
        $this->command->info('Admin Login: school1@school.com / password');
        $this->command->info('Teacher Login: teacher@school1.com / password');
        $this->command->info('Student Login: student@school1.com / password');
    }
}
