<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolNameChangeRequest extends Model
{
    protected $fillable = [
        'tenant_id','requested_by','current_name','requested_name','reason',
        'status','reviewed_by','reviewed_at','review_note',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function tenant() { return $this->belongsTo(Tenant::class, 'tenant_id', 'id'); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
}
