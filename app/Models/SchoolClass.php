<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class SchoolClass extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'description',
        'teacher_id',
        'tenant_id',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'class_student', 'class_id', 'student_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'class_id');
    }
}
