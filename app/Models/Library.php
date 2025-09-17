<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Library extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'description',
        'school_level',
        'librarian',
        'total_books',
        'available_books',
        'tenant_id',
    ];

    public function resources()
    {
        return $this->hasMany(LibraryResource::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function librarian()
    {
        return $this->belongsTo(User::class, 'librarian');
    }
}
