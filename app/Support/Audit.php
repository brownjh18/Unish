<?php

namespace App\Support;

use App\Models\AuditLog;

class Audit
{
    public static function log(string $action, $auditable = null, array $old = [], array $new = []): void
    {
        try {
            $user = auth()->user();

            AuditLog::create([
                'user_id' => $user?->id,
                'tenant_id' => $user?->tenant_id,
                'action' => $action,
                'auditable_type' => $auditable ? get_class($auditable) : null,
                'auditable_id' => $auditable?->getKey(),
                'old_values' => $old ?: null,
                'new_values' => $new ?: null,
                'ip_address' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 1000),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
