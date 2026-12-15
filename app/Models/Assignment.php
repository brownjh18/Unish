<?php

namespace App\Models;

use App\Traits\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Assignment extends Model
{
    use BelongsToTenant, HasTenantScope;

    protected $fillable = [
        'tenant_id',
        'title',
        'description',
        'course_id',
        'due_date',
        'file_path',
        'files',
        'submissions_closed',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
            'submissions_closed' => 'boolean',
            'files' => 'array',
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

    public function assessmentQuestions()
    {
        return $this->morphMany(AssessmentQuestion::class, 'assessable')->orderBy('sort_order');
    }

    public function assessmentAttempts()
    {
        return $this->morphMany(AssessmentAttempt::class, 'assessable');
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

    public function acceptsSubmissions(): bool
    {
        if ($this->submissions_closed) {
            return false;
        }

        return ! ($this->due_date && $this->due_date->isPast());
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

    public function fileRecords(): array
    {
        $files = $this->files;
        if (is_array($files) && count($files) > 0) {
            return array_values(array_map(function ($f) {
                $path = is_array($f) ? ($f['path'] ?? '') : (string) $f;
                $original = is_array($f) ? ($f['original_name'] ?? basename($path)) : basename($path);
                return ['path' => $path, 'original_name' => $original];
            }, $files));
        }
        if ($this->file_path) {
            return [['path' => $this->file_path, 'original_name' => basename($this->file_path)]];
        }
        return [];
    }
}
