<?php

namespace App\Models;

use App\Traits\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Course extends Model
{
    use BelongsToTenant, HasTenantScope;

    protected $fillable = [
        'tenant_id',
        'name',
        'description',
        'class_id',
        'teacher_id',
        'co_teacher_id',
        'is_compulsory',
        'curriculum',
    ];

    protected function casts(): array
    {
        return [
            'is_compulsory' => 'boolean',
        ];
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function coTeacher()
    {
        return $this->belongsTo(User::class, 'co_teacher_id');
    }

    public function hasTeacher(int $userId): bool
    {
        return (int) $this->teacher_id === $userId || (int) $this->co_teacher_id === $userId;
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'course_student', 'course_id', 'student_id')->withTimestamps();
    }
}
