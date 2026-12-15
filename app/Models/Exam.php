<?php

namespace App\Models;

use App\Traits\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Exam extends Model
{
    use BelongsToTenant, HasTenantScope;

    protected $fillable = [
        'tenant_id',
        'title',
        'description',
        'course_id',
        'exam_date',
        'duration',
        'total_marks',
        'status',
    ];

    protected $casts = [
        'exam_date' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function results()
    {
        return $this->hasMany(ExamResult::class);
    }

    public function assessmentQuestions()
    {
        return $this->morphMany(AssessmentQuestion::class, 'assessable')->orderBy('sort_order');
    }

    public function assessmentAttempts()
    {
        return $this->morphMany(AssessmentAttempt::class, 'assessable');
    }
}
