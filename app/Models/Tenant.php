<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant
{
    use HasFactory;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'data',
        'school_level',
        'logo',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the data attribute.
     */
    public function getDataAttribute($value)
    {
        // If data is null or empty, try to get it from the database
        if (is_null($value) || $value === '') {
            $rawData = \DB::table('tenants')->where('id', $this->id)->value('data');
            if ($rawData && $rawData !== '') {
                $decoded = json_decode($rawData, true);
                return $decoded ?? [];
            }
            return [];
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return $decoded ?? [];
        }

        return $value ?? [];
    }

    /**
     * Set the data attribute.
     */
    public function setDataAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['data'] = json_encode($value);
        } else {
            $this->attributes['data'] = $value;
        }
    }

    /**
     * Get the domains for the tenant.
     */
    public function domains()
    {
        return $this->hasMany(Domain::class, 'tenant_id', 'id');
    }

    /**
     * Get the primary domain for the tenant.
     */
    public function domain()
    {
        return $this->hasOne(Domain::class, 'tenant_id', 'id');
    }

    /**
     * Get the school name from the data field.
     */
    public function getSchoolNameAttribute()
    {
        return $this->data['school_name'] ?? 'Unnamed School';
    }

    /**
     * Get the school address from the data field.
     */
    public function getAddressAttribute()
    {
        return $this->data['address'] ?? '';
    }

    /**
     * Get the school phone from the data field.
     */
    public function getPhoneAttribute()
    {
        return $this->data['phone'] ?? '';
    }

    /**
     * Get the school email from the data field.
     */
    public function getEmailAttribute()
    {
        return $this->data['email'] ?? '';
    }

    /**
     * Get the school website from the data field.
     */
    public function getWebsiteAttribute()
    {
        return $this->data['website'] ?? '';
    }

    /**
     * Check if the tenant is suspended.
     */
    public function getIsSuspendedAttribute()
    {
        return $this->data['suspended'] ?? false;
    }

    /**
     * Get the primary domain name for the tenant.
     */
    public function getDomainAttribute()
    {
        $domain = $this->domain()->first();
        return $domain ? $domain->domain : '';
    }
}