<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Stancl\Tenancy\Database\Models\Tenant;

class ListUserEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:list-user-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all user emails from all tenants';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('📧 Listing all user emails from all tenants...');

        // Get all tenants
        $tenants = Tenant::all();

        $allEmails = [];

        // First, get super admin
        $superAdmin = User::where('role', 'superadmin')->first();
        if ($superAdmin) {
            $allEmails[] = [
                'email' => $superAdmin->email,
                'role' => 'superadmin',
                'school' => 'Central',
                'name' => $superAdmin->name
            ];
        }

        // Then get users from each tenant
        foreach ($tenants as $tenant) {
            $tenant->run(function () use ($tenant, &$allEmails) {
                $users = User::all();
                foreach ($users as $user) {
                    $allEmails[] = [
                        'email' => $user->email,
                        'role' => $user->role,
                        'school' => $tenant->data['school_abbrev'] ?? $tenant->id,
                        'name' => $user->name
                    ];
                }
            });
        }

        // Display the emails
        $this->info('📧 All User Login Emails:');
        $this->info('=====================================');

        foreach ($allEmails as $user) {
            $this->line("{$user['email']} - {$user['role']} - {$user['school']} - {$user['name']}");
        }

        $this->info('');
        $this->info("Total users: " . count($allEmails));
        $this->info('Default password for all users: password');
    }
}
