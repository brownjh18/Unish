<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AssessmentAttempt extends Model
{
    protected $fillable = ['tenant_id','assessable_type','assessable_id','user_id','started_at','submitted_at','score','total_points','status'];
    protected $casts = ['started_at'=>'datetime','submitted_at'=>'datetime','score'=>'decimal:2','total_points'=>'decimal:2'];
    public function assessable(){ return $this->morphTo(); }
    public function user(){ return $this->belongsTo(User::class); }
    public function responses(){ return $this->hasMany(AssessmentResponse::class, 'attempt_id'); }
}
