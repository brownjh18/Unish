<?php

namespace App\Models;

use App\Traits\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Invoice extends Model
{
    use BelongsToTenant, HasTenantScope;

    protected $fillable = [
        'tenant_id',
        'student_id',
        'school_fee_id',
        'amount',
        'description',
        'due_date',
        'status',
        'items',
    ];

    protected $casts = [
        'due_date' => 'date',
        'items' => 'array',
        'amount' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function schoolFee()
    {
        return $this->belongsTo(SchoolFee::class, 'school_fee_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
