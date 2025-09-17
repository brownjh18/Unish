<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class GradingScale extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'scale_type', // percentage, letter, gpa
        'min_score',
        'max_score',
        'grade',
        'description',
    ];

    protected $casts = [
        'min_score' => 'decimal:2',
        'max_score' => 'decimal:2',
    ];
}
