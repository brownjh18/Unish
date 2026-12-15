<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Tenant extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'data',
        'school_level',
        'school_category',
        'verification_status',
        'verified_at',
        'verified_by',
        'email_verified_at',
        'verification_code',
        'verification_code_expires_at',
        'verification_attempts',
        'payment_status',
        'paid_at',
        'logo',
        'archived_at',
        'archived_by',
    ];

    protected $casts = [
        'data' => 'array',
        'verified_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'verification_code_expires_at' => 'datetime',
        'verification_attempts' => 'integer',
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Archived (recycle-bin) schools are hidden from every normal query.
        static::addGlobalScope('not_archived', function ($query) {
            $query->whereNull('tenants.archived_at');
        });
    }

    public function scopeWithArchived($query)
    {
        return $query->withoutGlobalScope('not_archived');
    }

    public function scopeOnlyArchived($query)
    {
        return $query->withoutGlobalScope('not_archived')->whereNotNull('archived_at');
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    /**
     * IDs of schools currently sitting in the recycle bin.
     *
     * @return array<int, string>
     */
    public static function archivedIds(): array
    {
        return static::withoutGlobalScopes()
            ->whereNotNull('archived_at')
            ->pluck('id')
            ->all();
    }

    public function users()
    {
        return $this->hasMany(User::class, 'tenant_id', 'id');
    }

    public function domains()
    {
        return $this->hasMany(Domain::class, 'tenant_id', 'id');
    }

    public function domain()
    {
        return $this->hasOne(Domain::class, 'tenant_id', 'id');
    }

    public function registrationPayments()
    {
        return $this->hasMany(RegistrationPayment::class, 'tenant_id', 'id');
    }

    public function latestRegistrationPayment()
    {
        return $this->hasOne(RegistrationPayment::class, 'tenant_id', 'id')->latestOfMany();
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public static function generateSchoolCode(string $schoolName): string
    {
        $parts = preg_split('/\s+/', trim($schoolName));
        $base = '';
        foreach ($parts as $part) {
            $clean = preg_replace('/[^A-Za-z0-9]/', '', $part);
            if ($clean !== '') $base .= strtoupper(substr($clean, 0, 1));
        }
        $base = substr($base ?: 'SCH', 0, 4);
        for ($i = 0; $i < 30; $i++) {
            $candidate = $base . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $exists = static::query()->get()->contains(function ($t) use ($candidate) {
                return strtoupper((string)($t->data['school_code'] ?? '')) === $candidate;
            });
            if (! $exists) return $candidate;
        }
        return $base . strtoupper(substr(bin2hex(random_bytes(2)), 0, 3));
    }

    public function getSchoolNameAttribute()
    {
        return $this->data['school_name'] ?? 'Unnamed School';
    }

    public function getAddressAttribute()
    {
        return $this->data['address'] ?? '';
    }

    public function getPhoneAttribute()
    {
        return $this->data['phone'] ?? '';
    }

    public function getEmailAttribute()
    {
        return $this->data['email'] ?? '';
    }

    public function getWebsiteAttribute()
    {
        return $this->data['website'] ?? '';
    }

    public function getIsSuspendedAttribute()
    {
        return $this->data['suspended'] ?? false;
    }

    public function getDomainAttribute()
    {
        $domain = $this->domain()->first();

        return $domain ? $domain->domain : '';
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function isPendingVerification(): bool
    {
        return $this->verification_status === 'pending';
    }

    /**
     * Whether the school email address has been confirmed with the emailed code.
     */
    public function isEmailVerified(): bool
    {
        return $this->email_verified_at !== null;
    }

    /**
     * Generate a fresh verification code, store only its hash, and return the
     * plain code so it can be emailed to the school.
     */
    public function issueEmailVerificationCode(int $minutes = 30): string
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->forceFill([
            'verification_code' => Hash::make($code),
            'verification_code_expires_at' => now()->addMinutes($minutes),
            'verification_attempts' => 0,
        ])->save();

        return $code;
    }

    /**
     * Mark the school email as verified when the submitted code matches.
     */
    public function verifyEmailCode(?string $code): bool
    {
        if ($this->isEmailVerified()) {
            return true;
        }

        $code = trim((string) $code);

        if ($code === '' || ! $this->verification_code || ! $this->verification_code_expires_at) {
            return false;
        }

        if ($this->verification_code_expires_at->isPast()) {
            return false;
        }

        if ((int) $this->verification_attempts >= 10) {
            return false;
        }

        if (! Hash::check($code, $this->verification_code)) {
            $this->increment('verification_attempts');

            return false;
        }

        $this->forceFill([
            'email_verified_at' => now(),
            'verification_code' => null,
            'verification_code_expires_at' => null,
            'verification_attempts' => 0,
        ])->save();

        return true;
    }

    public function hasPaidRegistrationFee(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Self-service registrations must pay before the superadmin can verify them.
     * Demo plans skip payment until live billing is connected.
     */
    public function requiresPaymentBeforeVerification(): bool
    {
        if ($this->payment_status === 'demo') {
            return false;
        }

        return ($this->data['registration_source'] ?? null) === 'self_service'
            && ! $this->hasPaidRegistrationFee();
    }

    public function usesSubjects(): bool
    {
        $category = strtolower((string) $this->school_category);
        if ($category === 'international') {
            return false;
        }

        return in_array(strtolower((string) $this->school_level), ['primary', 'secondary'], true);
    }

    public function courseLabel(bool $plural = false): string
    {
        if ($this->usesSubjects()) {
            return $plural ? 'Subjects' : 'Subject';
        }

        return $plural ? 'Courses' : 'Course';
    }
}
