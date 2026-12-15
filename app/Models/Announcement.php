<?php

namespace App\Models;

use App\Traits\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Announcement extends Model
{
    use BelongsToTenant, HasTenantScope;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'title',
        'body',
        'audience',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeForAudience($query, string $role)
    {
        return $query->whereIn('audience', ['all', $role]);
    }

    public function getAudienceLabelAttribute(): string
    {
        return match ($this->audience) {
            'teachers' => 'Teachers',
            'students' => 'Students',
            default => 'Everyone',
        };
    }
}
