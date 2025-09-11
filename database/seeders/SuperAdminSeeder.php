<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create superadmin user if it doesn't exist
        if (!User::where('email', 'superadmin@unish.com')->exists()) {
            User::create([
                'name' => 'Unish Super Admin',
                'email' => 'superadmin@unish.com',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'email_verified_at' => now(),
            ]);

            $this->command->info('Superadmin user created successfully!');
            $this->command->info('Email: superadmin@unish.com');
            $this->command->info('Password: password');
        } else {
            $this->command->info('Superadmin user already exists.');
        }
    }
}
