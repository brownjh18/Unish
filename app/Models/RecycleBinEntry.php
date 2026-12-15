<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecycleBinEntry extends Model
{
    protected $fillable = [
        'tenant_id',
        'school_name',
        'school_email',
        'admin_email',
        'users_count',
        'snapshot',
        'deleted_by',
        'deleted_at',
        'restored_at',
        'restored_by',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'users_count' => 'integer',
        'deleted_at' => 'datetime',
        'restored_at' => 'datetime',
    ];

    public function scopePending($query)
    {
        return $query->whereNull('restored_at')->latest('deleted_at');
    }

    public function isRestored(): bool
    {
        return $this->restored_at !== null;
    }

    public function domainList(): array
    {
        return array_values((array) ($this->snapshot['domains'] ?? []));
    }

    public function userEmails(): array
    {
        $users = (array) ($this->snapshot['users'] ?? []);

        return collect($users)->pluck('email')->filter()->values()->all();
    }
}
