<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AssessmentOption extends Model
{
    protected $fillable = ['question_id','label','option_text','is_correct'];
    protected $casts = ['is_correct'=>'boolean'];
    public function question(){ return $this->belongsTo(AssessmentQuestion::class, 'question_id'); }
}
