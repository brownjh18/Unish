<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, BelongsToTenant;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
        'tenant_id',
        'role',
        'stripe_customer_id',
        'phone_number',
        'gender',
        'address',
        'email_notifications',
        'profile_visibility',
        'timezone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationships
     */
    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'class_student', 'student_id', 'class_id');
    }

    public function taughtClasses()
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function assignmentSubmissions()
    {
        return $this->hasMany(AssignmentSubmission::class, 'student_id');
    }


    /**
     * Get the profile picture URL attribute
     */
    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile_picture) {
            return asset('storage/profile-pictures/' . $this->profile_picture);
        }

        return null;
    }

    /**
     * Get the profile picture path for storage
     */
    public function getProfilePicturePathAttribute()
    {
        if ($this->profile_picture) {
            return storage_path('app/public/profile-pictures/' . $this->profile_picture);
        }

        return null;
    }

    /**
     * Get the appropriate term for student based on school level
     */
    public function getStudentTermAttribute()
    {
        if ($this->role !== 'student') {
            return 'user';
        }

        $tenant = \App\Models\Tenant::find($this->tenant_id);
        if ($tenant && $tenant->school_level === 'primary') {
            return 'pupil';
        }
        return 'student';
    }

    /**
     * Get the display term for student/pupil
     */
    public function getDisplayStudentTermAttribute()
    {
        return ucfirst($this->student_term);
    }
}
