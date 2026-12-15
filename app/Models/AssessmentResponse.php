<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AssessmentResponse extends Model
{
    protected $fillable = ['attempt_id','question_id','option_id','answer_text','is_correct','points_awarded'];
    protected $casts = ['is_correct'=>'boolean','points_awarded'=>'decimal:2'];
    public function attempt(){ return $this->belongsTo(AssessmentAttempt::class, 'attempt_id'); }
    public function question(){ return $this->belongsTo(AssessmentQuestion::class, 'question_id'); }
    public function option(){ return $this->belongsTo(AssessmentOption::class, 'option_id'); }
}
