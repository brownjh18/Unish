<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Exam extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'title',
        'description',
        'course_id',
        'exam_date',
        'duration',
        'total_marks',
        'tenant_id',
    ];

    protected function casts(): array
    {
        return [
            'exam_date' => 'datetime',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function results()
    {
        return $this->hasMany(ExamResult::class);
    }
}
