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
        'max_years',
        'year_prices',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array',
        'popular' => 'boolean',
        'active' => 'boolean',
        'sort_order' => 'integer',
        'max_years' => 'integer',
        'year_prices' => 'array',
    ];

    public const PERIOD_MONTHLY = 'monthly';
    public const PERIOD_ANNUALLY = 'annually';
    public const PERIOD_MULTI_YEAR = 'multi_year';

    public static function periodOptions(): array
    {
        return [
            self::PERIOD_MONTHLY => 'Monthly',
            self::PERIOD_ANNUALLY => 'Annually',
            self::PERIOD_MULTI_YEAR => 'More than a year',
        ];
    }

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
                'currency' => $plan->currency,
                'period' => $plan->period,
                'max_years' => $plan->max_years,
                'year_prices' => is_array($plan->year_prices) ? $plan->year_prices : [],
                'tagline' => $plan->tagline,
                'features' => array_values((array) $plan->features),
                'popular' => (bool) $plan->popular,
            ]];
        })->all();
    }

    public function isMultiYear(): bool
    {
        return $this->period === self::PERIOD_MULTI_YEAR;
    }

    public function periodLabel(): string
    {
        return match ($this->period) {
            self::PERIOD_MONTHLY => 'month',
            self::PERIOD_ANNUALLY => 'year',
            self::PERIOD_MULTI_YEAR => 'year',
            default => $this->period ?: 'term',
        };
    }

    public function yearOptions(): array
    {
        $max = max(2, (int) ($this->max_years ?: 5));
        $manual = is_array($this->year_prices) ? $this->year_prices : [];
        $options = [];
        for ($years = 2; $years <= $max; $years++) {
            if (isset($manual[$years]) && $manual[$years] !== '' && $manual[$years] !== null) {
                $options[$years] = round((float) $manual[$years], 2);
            } elseif (isset($manual[(string) $years]) && $manual[(string) $years] !== '' && $manual[(string) $years] !== null) {
                $options[$years] = round((float) $manual[(string) $years], 2);
            } else {
                $options[$years] = round((float) $this->price * $years, 2);
            }
        }
        return $options;
    }

    public function priceForYears(int $years): float
    {
        return (float) ($this->yearOptions()[$years] ?? round((float) $this->price * $years, 2));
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
