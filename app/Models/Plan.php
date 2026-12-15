<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'key',
        'name',
        'price',
        'currency',
        'period',
        'tagline',
        'features',
        'popular',
        'active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array',
        'popular' => 'boolean',
        'active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Active plans ordered for display, keyed by their stable key.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function registrationPlans(): array
    {
        $plans = static::query()
            ->where('active', true)
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get();

        if ($plans->isEmpty()) {
            // Fall back to config so registration keeps working before seeding.
            return (array) config('registration.plans', []);
        }

        return $plans->mapWithKeys(function (Plan $plan) {
            $plan->ensureCurrency();

            return [$plan->key => [
                'name' => $plan->name,
                'price' => (float) $plan->price,
                'period' => $plan->period,
                'tagline' => $plan->tagline,
                'features' => array_values((array) $plan->features),
                'popular' => (bool) $plan->popular,
            ]];
        })->all();
    }

    /**
     * Whether the plan charges money.
     */
    public function isPaid(): bool
    {
        return (float) $this->price > 0;
    }

    public function ensureCurrency(): void
    {
        if (! $this->currency) {
            $this->currency = strtoupper((string) config('registration.currency', 'UGX'));
        }
    }

    public function priceLabel(): string
    {
        $this->ensureCurrency();

        if (! $this->isPaid()) {
            return 'Free';
        }

        return $this->currency.' '.number_format((float) $this->price, 0);
    }
}
