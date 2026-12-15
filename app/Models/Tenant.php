<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'payment_status',
        'paid_at',
        'logo',
    ];

    protected $casts = [
        'data' => 'array',
        'verified_at' => 'datetime',
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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
