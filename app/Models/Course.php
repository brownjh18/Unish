<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Course extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'description',
        'class_id',
        'program_id',
        'teacher_id',
        'tenant_id',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function getStudentsAttribute()
    {
        if ($this->class) {
            return $this->class->students;
        }
        return collect();
    }

    /**
     * Get the appropriate term for this course based on school level
     */
    public function getTermAttribute()
    {
        $tenant = \App\Models\Tenant::find($this->tenant_id);
        if ($tenant && in_array($tenant->school_level, ['primary', 'secondary'])) {
            return 'subject';
        }
        return 'course';
    }

    /**
     * Get the display name for the course/subject
     */
    public function getDisplayNameAttribute()
    {
        return $this->name;
    }

    /**
     * Get the display term (Course/Subject)
     */
    public function getDisplayTermAttribute()
    {
        return ucfirst($this->term);
    }
}
