<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Program extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'description',
        'code',
        'department_id',
        'duration_years',
        'duration_unit',
        'tuition_fee',
        'tenant_id',
    ];

    protected $casts = [
        'tuition_fee' => 'decimal:2',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function getDurationAttribute()
    {
        return $this->duration_years . ' ' . $this->duration_unit;
    }
}
