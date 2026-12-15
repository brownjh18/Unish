<?php

namespace App\Models;

use App\Traits\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class AssignmentSubmission extends Model
{
    use BelongsToTenant, HasTenantScope;

    protected $fillable = [
        'tenant_id',
        'assignment_id',
        'student_id',
        'file_path',
        'files',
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
            'files' => 'array',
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
        return $this->assignment && $this->assignment->due_date && $this->assignment->due_date->isPast() && ! $this->isSubmitted();
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'draft' => '<span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">Draft</span>',
            'submitted' => '<span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">Submitted</span>',
            'graded' => '<span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Graded</span>',
            default => '<span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">Unknown</span>',
        };
    }

    public function displayFileName(): string
    {
        $files = $this->fileRecords();
        if (count($files) > 0) {
            return $files[0]['original_name'] ?: basename($files[0]['path']);
        }
        return '';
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
