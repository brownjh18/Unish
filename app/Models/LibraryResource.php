<?php

namespace App\Models;

use App\Traits\HasTenantScope;
use Illuminate\Database\Eloquent\Model;

class LibraryResource extends Model
{
    use HasTenantScope;

    protected $fillable = [
        'tenant_id',
        'title',
        'description',
        'type',
        'file_path',
        'file_type',
        'file_size',
        'url',
        'category',
        'target_school_level',
        'is_global',
        'uploaded_by',
        'course_id',
        'is_public',
        'borrowed_by',
        'borrowed_at',
        'due_date',
        'status',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_global' => 'boolean',
        'borrowed_at' => 'datetime',
        'due_date' => 'date',
        'file_size' => 'integer',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrowed_by');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->withoutGlobalScope(\App\Scopes\TenantScope::class)
            ->where($field ?? $this->getRouteKeyName(), $value)->first();
    }
}
