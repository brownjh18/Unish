<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AssessmentQuestion extends Model
{
    protected $fillable = ['tenant_id','assessable_type','assessable_id','question','type','points','sort_order'];
    public function assessable(){ return $this->morphTo(); }
    public function options(){ return $this->hasMany(AssessmentOption::class, 'question_id')->orderBy('label'); }
    public function correctOptions(){ return $this->options()->where('is_correct', true); }
    public function isText(): bool { return ($this->type ?? 'objective') === 'text'; }
}
