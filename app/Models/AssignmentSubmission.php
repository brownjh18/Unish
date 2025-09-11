<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class AssignmentSubmission extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'assignment_id',
        'student_id',
        'file_path',
        'submitted_at',
        'grade',
        'feedback',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'grade' => 'decimal:2',
        ];
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function isSubmitted()
    {
        return $this->status === 'submitted' || $this->submitted_at !== null;
    }

    public function isGraded()
    {
        return $this->grade !== null;
    }

    public function isOverdue()
    {
        return $this->assignment && $this->assignment->due_date && $this->assignment->due_date->isPast() && !$this->isSubmitted();
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'draft' => '<span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">Draft</span>',
            'submitted' => '<span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">Submitted</span>',
            'graded' => '<span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Graded</span>',
            default => '<span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">Unknown</span>',
        };
    }
}
