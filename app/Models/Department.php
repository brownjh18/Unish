<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Department extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'description',
        'head_of_department',
        'school_level',
        'tenant_id',
    ];

    public function programs()
    {
        return $this->hasMany(Program::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
