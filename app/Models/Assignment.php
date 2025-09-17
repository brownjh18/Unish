<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Assignment extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'title',
        'description',
        'course_id',
        'due_date',
        'file_path',
        'tenant_id',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function getSubmittedSubmissions()
    {
        return $this->submissions()->where('status', 'submitted')->get();
    }

    public function getGradedSubmissions()
    {
        return $this->submissions()->whereNotNull('grade')->get();
    }

    public function getPendingSubmissions()
    {
        return $this->submissions()->where('status', 'draft')->get();
    }

    public function isOverdue()
    {
        return $this->due_date && $this->due_date->isPast();
    }

    public function getSubmissionCount()
    {
        return $this->submissions()->count();
    }

    public function getAverageGrade()
    {
        return $this->submissions()->whereNotNull('grade')->avg('grade');
    }

    public function getStatusBadgeAttribute()
    {
        if ($this->isOverdue()) {
            return '<span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Overdue</span>';
        }

        return '<span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Active</span>';
    }
}
