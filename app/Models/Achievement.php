<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Achievement extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'icon',
        'points',
        'type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
