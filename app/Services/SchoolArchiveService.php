<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\RecycleBinEntry;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

/**
 * Moves a school to the recycle bin (archives it) without destroying its data.
 *
 * Archived schools are hidden from every normal query via the Tenant global
 * scope, their login e-mails are tombstoned so the addresses can be reused by
 * new accounts, and their domains are released. Everything is reversible from
 * the recycle bin.
 */
class SchoolArchiveService
{
    /**
     * Archive a school and return the recycle-bin entry.
     */
    public function archive(Tenant $tenant, ?User $actor = null): RecycleBinEntry
    {
        return DB::transaction(function () use ($tenant, $actor) {
            $tenant = Tenant::withoutGlobalScopes()->with('domains')->findOrFail($tenant->id);

            $users = User::withoutGlobalScopes()
                ->where('tenant_id', $tenant->id)
                ->get();

            $domains = $tenant->domains->pluck('domain')->all();

            $counts = [];
            foreach ($this->tenantTables() as $table) {
                $counts[$table] = (int) DB::table($table)->where('tenant_id', $tenant->id)->count();
            }

            $snapshot = [
                'tenant' => $tenant->getAttributes(),
                'domains' => $domains,
                'users' => $users->map(fn (User $user) => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'phone_number' => $user->phone_number,
                    'gender' => $user->gender,
                    'address' => $user->address,
                    'password' => $user->getAttributes()['password'] ?? null,
                    'email_verified_at' => optional($user->email_verified_at)->toDateTimeString(),
                    'created_at' => optional($user->created_at)->toDateTimeString(),
                ])->all(),
                'counts' => $counts,
                'archived_at' => now()->toDateTimeString(),
            ];

            // Free up every login e-mail so it can be reused immediately.
            foreach ($users as $user) {
                DB::table('users')->where('id', $user->id)->update([
                    'email' => $this->tombstoneEmail($user),
                    'updated_at' => now(),
                ]);
            }

            // Release the school domain(s) for reuse.
            DB::table('domains')->where('tenant_id', $tenant->id)->delete();

            $data = $tenant->data ?? [];
            $data['status'] = 'archived';

            DB::table('tenants')->where('id', $tenant->id)->update([
                'archived_at' => now(),
                'archived_by' => $actor?->id,
                'data' => json_encode($data),
                'updated_at' => now(),
            ]);

            $admin = $users->firstWhere('role', 'admin') ?? $users->first();

            return RecycleBinEntry::create([
                'tenant_id' => $tenant->id,
                'school_name' => $tenant->school_name,
                'school_email' => $tenant->email ?: null,
                'admin_email' => $admin?->email,
                'users_count' => $users->count(),
                'snapshot' => $snapshot,
                'deleted_by' => $actor?->id,
                'deleted_at' => now(),
            ]);
        });
    }

    /**
     * Restore an archived school and its accounts.
     *
     * @return array{ok: bool, message: string}
     */
    public function restore(RecycleBinEntry $entry, ?User $actor = null): array
    {
        $tenant = Tenant::withoutGlobalScopes()->find($entry->tenant_id);

        if (! $tenant) {
            return ['ok' => false, 'message' => 'The archived school record could not be found.'];
        }

        return DB::transaction(function () use ($entry, $tenant, $actor) {
            $snapshot = $entry->snapshot ?? [];
            $conflicts = [];

            // Restore original login e-mails where the address is still free.
            foreach ((array) ($snapshot['users'] ?? []) as $row) {
                $userId = $row['id'] ?? null;
                $original = $row['email'] ?? null;

                if (! $userId || ! $original) {
                    continue;
                }

                $current = User::withoutGlobalScopes()->find($userId);
                if (! $current) {
                    continue;
                }

                $taken = User::withoutGlobalScopes()
                    ->where('email', $original)
                    ->where('id', '!=', $userId)
                    ->exists();

                if ($taken) {
                    $conflicts[] = $original;

                    continue;
                }

                DB::table('users')->where('id', $userId)->update([
                    'email' => $original,
                    'updated_at' => now(),
                ]);
            }

            // Recreate domains that are still free.
            foreach ((array) ($snapshot['domains'] ?? []) as $domain) {
                if (! $domain) {
                    continue;
                }
                if (! Domain::where('domain', $domain)->exists()) {
                    Domain::create(['domain' => $domain, 'tenant_id' => $tenant->id]);
                } else {
                    $conflicts[] = $domain;
                }
            }

            // Restore the original school data/status, minus the archive flag.
            $data = (array) ($snapshot['tenant']['data'] ?? $tenant->data ?? []);
            if (is_string($data)) {
                $data = json_decode($data, true) ?: [];
            }
            if (($data['status'] ?? null) === 'archived') {
                $data['status'] = 'active';
            }

            DB::table('tenants')->where('id', $tenant->id)->update([
                'archived_at' => null,
                'archived_by' => null,
                'data' => json_encode($data),
                'updated_at' => now(),
            ]);

            $entry->update([
                'restored_at' => now(),
                'restored_by' => $actor?->id,
            ]);

            $message = 'School restored with its original data.';
            if ($conflicts) {
                $message .= ' Some e-mails/domains were already in use and were left as-is: '.implode(', ', array_unique($conflicts)).'.';
            }

            return ['ok' => true, 'message' => $message];
        });
    }

    /**
     * Permanently remove an archived school and every related record.
     */
    public function purge(RecycleBinEntry $entry): void
    {
        $tenantId = $entry->tenant_id;
        $tables = $this->tenantTables();

        // Delete child tables before users/tenants to satisfy FK constraints.
        $ordered = collect($tables)
            ->sortBy(fn (string $table) => match ($table) {
                'domains' => 90,
                'users' => 95,
                default => 10,
            })
            ->values()
            ->all();

        $this->withoutForeignKeyChecks(function () use ($tenantId, $ordered, $entry) {
            DB::transaction(function () use ($tenantId, $ordered, $entry) {
                foreach ($ordered as $table) {
                    DB::table($table)->where('tenant_id', $tenantId)->delete();
                }

                DB::table('tenants')->where('id', $tenantId)->delete();
                $entry->delete();
            });
        });
    }

    /**
     * Every table that stores tenant-scoped rows.
     *
     * @return array<int, string>
     */
    public function tenantTables(): array
    {
        static $cached = null;

        if (is_array($cached)) {
            return $cached;
        }

        try {
            $tables = Schema::getTableListing();
        } catch (Throwable $e) {
            $tables = [];
        }

        if (! $tables) {
            try {
                $tables = collect(DB::select("select name from sqlite_master where type = 'table'"))
                    ->map(fn ($row) => $row->name)
                    ->all();
            } catch (Throwable $e) {
                $tables = [];
            }
        }

        $tables = collect($tables)
            ->map(fn ($table) => str_contains((string) $table, '.') ? Str::afterLast((string) $table, '.') : (string) $table)
            ->filter(fn ($table) => $table !== '' && ! Str::startsWith($table, 'sqlite_'))
            ->filter(fn ($table) => Schema::hasColumn($table, 'tenant_id'))
            ->unique()
            ->values()
            ->all();

        return $cached = $tables;
    }

    private function tombstoneEmail(User $user): string
    {
        return sprintf(
            'deleted+%s+%s@deleted.unish.local',
            $user->id,
            Str::lower(Str::random(10))
        );
    }

    private function withoutForeignKeyChecks(callable $callback): void
    {
        $driver = DB::connection()->getDriverName();
        $disabled = false;

        try {
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = OFF');
                $disabled = true;
            } elseif ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
                $disabled = true;
            }
        } catch (Throwable $e) {
            $disabled = false;
        }

        try {
            $callback();
        } finally {
            if ($disabled) {
                try {
                    if ($driver === 'sqlite') {
                        DB::statement('PRAGMA foreign_keys = ON');
                    } elseif ($driver === 'mysql') {
                        DB::statement('SET FOREIGN_KEY_CHECKS=1');
                    }
                } catch (Throwable $e) {
                    // Ignore - the connection is closing anyway.
                }
            }
        }
    }
}
