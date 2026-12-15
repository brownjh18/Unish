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
    use BelongsToTenant, HasFactory, Notifiable;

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
        'attendance_qr_token',
        'student_number',
        'security_email',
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

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (in_array($user->role, ['student', 'teacher'])) {
                if (! $user->attendance_qr_token) {
                    $user->attendance_qr_token = (string) \Illuminate\Support\Str::uuid();
                }
                if (! $user->student_number) {
                    $user->student_number = static::generateStudentNumber($user->tenant_id, $user->role, $user);
                }
                if (empty($user->email)) {
                    $user->email = static::generateUserEmail($user->name, $user->role, $user->tenant_id);
                }
            }
        });

        static::updating(function (User $user) {
            // Student/staff number is a permanent identity once assigned.
            if ($user->getOriginal('student_number') && $user->isDirty('student_number')) {
                $user->student_number = $user->getOriginal('student_number');
            }
            // Email is not changeable once created.
            if ($user->getOriginal('email') && $user->isDirty('email')) {
                $user->email = $user->getOriginal('email');
            }
        });
    }

    public static function generateUserEmail(string $name, string $role, ?string $tenantId = null, ?int $ignoreId = null): string
    {
        $tenant = $tenantId ? \App\Models\Tenant::find($tenantId) : null;
        $domain = $tenant?->domains()->first()?->domain;
        if (! $domain) {
            $domain = ($tenant?->data['email_domain'] ?? null) ?: (($tenantId ?: 'unish') . '.unish.test');
        }
        $domain = strtolower(preg_replace('/[^a-z0-9.\-]/i', '', $domain));
        $rolePart = $role === 'teacher' ? 'teacher' : 'student';

        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '.', $name), '.'));
        if ($slug === '') $slug = $rolePart;
        $base = $slug . '@' . $rolePart . '.' . $domain;
        $email = $base;
        $n = 1;
        while (static::where('email', $email)->when($ignoreId, fn($q)=>$q->where('id','!=',$ignoreId))->exists()) {
            $n++;
            $email = $slug . $n . '@' . $rolePart . '.' . $domain;
        }
        return $email;
    }

    public static function generateStudentNumber(?string $tenantId, ?string $role = 'student', ?self $user = null): string
    {
        $tenant = $tenantId ? \App\Models\Tenant::find($tenantId) : null;
        $format = $tenant?->data['student_number_format'] ?? '{C}/{YYYY}/{ROLE}/{SEQ:4}';
        $school = static::schoolCode($tenant);
        $rolePrefix = $role === 'teacher' ? 'TCH' : 'STU';
        $year = now()->format('Y');
        $yy = now()->format('y');

        $baseSeq = static::nextStudentNumberSeq($tenantId, $role, $user);
        for ($i = 0; $i < 80; $i++) {
            $seq = $baseSeq + $i;
            $num = str_replace(
                ['{SCHOOL_CODE}', '{SCHOOL}', '{C}', '{ROLE}', '{YEAR}', '{YYYY}', '{YY}', '{SEQUENCE:5}', '{SEQUENCE:4}', '{SEQUENCE:3}', '{SEQUENCE}', '{SEQ:5}', '{SEQ:4}', '{SEQ:3}', '{SEQ}'],
                [$school, $school, $school, $rolePrefix, $year, $year, $yy, str_pad((string)$seq, 5, '0', STR_PAD_LEFT), str_pad((string)$seq, 4, '0', STR_PAD_LEFT), str_pad((string)$seq, 3, '0', STR_PAD_LEFT), (string)$seq, str_pad((string)$seq, 5, '0', STR_PAD_LEFT), str_pad((string)$seq, 4, '0', STR_PAD_LEFT), str_pad((string)$seq, 3, '0', STR_PAD_LEFT), (string)$seq],
                $format
            );
            $num = trim($num);
            if ($num === '') $num = $school.'/'.$year.'/'.$rolePrefix.'/'.str_pad((string)$seq,4,'0',STR_PAD_LEFT);
            $exists = static::where('student_number', $num)
                ->when($user?->exists, fn($q) => $q->where('id', '!=', $user->id))
                ->exists();
            if (! $exists) return $num;
        }
        // Deterministic fallback that still includes school/role/year.
        return $school.'/'.$year.'/'.$rolePrefix.'/'.strtoupper(substr((string) \Illuminate\Support\Str::uuid(), 0, 8));
    }

    protected static function schoolCode($tenant): string
    {
        if (! $tenant) return 'SCH';
        $code = $tenant->data['school_code'] ?? null;
        if ($code) return strtoupper(preg_replace('/[^A-Z0-9]/i', '', (string) $code));
        $name = (string) ($tenant->school_name ?? $tenant->data['school_name'] ?? 'SCH');
        $parts = preg_split('/\s+/', trim($name));
        $code = '';
        foreach ($parts as $part) {
            $clean = preg_replace('/[^A-Za-z0-9]/', '', $part);
            if ($clean !== '') $code .= strtoupper(substr($clean, 0, 1));
        }
        if ($code === '') $code = 'SCH';
        $code = substr($code, 0, 4);
        try {
            $data = $tenant->data ?? [];
            if (empty($data['school_code'])) {
                $data['school_code'] = $code;
                $tenant->data = $data;
                $tenant->saveQuietly();
            }
        } catch (\Throwable $e) {}
        return $code;
    }

    protected static function nextStudentNumberSeq(?string $tenantId, ?string $role, ?self $user = null): int
    {
        $query = static::query();
        if ($tenantId) $query->where('tenant_id', $tenantId);
        if ($role) $query->where('role', $role);

        if ($user && $user->exists) {
            // Registration order within category: count users registered before (or same time, lower/equal id).
            return (int) $query->where(function ($q) use ($user) {
                $q->where('created_at', '<', $user->created_at)
                    ->orWhere(function ($q2) use ($user) {
                        $q2->where('created_at', '=', $user->created_at)
                            ->where('id', '<=', $user->id);
                    });
            })->count();
        }

        return (int) $query->count() + 1;
    }

    /**
     * Relationships
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }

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
            return asset('storage/profile-pictures/'.$this->profile_picture);
        }

        return null;
    }

    /**
     * Get the profile picture path for storage
     */
    public function getProfilePicturePathAttribute()
    {
        if ($this->profile_picture) {
            return storage_path('app/public/profile-pictures/'.$this->profile_picture);
        }

        return null;
    }

    public function ensureAttendanceQrToken(): string
    {
        if (! $this->attendance_qr_token) {
            $this->attendance_qr_token = (string) \Illuminate\Support\Str::uuid();
            $this->saveQuietly();
        }
        return $this->attendance_qr_token;
    }

    public function ensureStudentNumber(): ?string
    {
        if (in_array($this->role, ['student','teacher']) && ! $this->student_number) {
            for ($i=0; $i<5; $i++) {
                $this->student_number = static::generateStudentNumber($this->tenant_id, $this->role, $this);
                try {
                    $this->saveQuietly();
                    break;
                } catch (\Throwable $e) {
                    $this->student_number = null;
                    if ($i === 4) throw $e;
                }
            }
        }
        return $this->student_number;
    }
}

