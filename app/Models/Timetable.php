<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Timetable extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'class_id',
        'course_id',
        'day_of_week',
        'start_time',
        'end_time',
        'room',
    ];

    public function class()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
