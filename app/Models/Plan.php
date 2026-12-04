<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'monthly_price', 'yearly_price', 'trial_days',
        'max_employees', 'max_products', 'max_customers', 'max_warehouses', 'storage_limit_mb',
        'features', 'support_level', 'is_active', 'is_popular', 'sort_order',
    ];

    protected $casts = [
        'monthly_price' => 'decimal:2',
        'yearly_price' => 'decimal:2',
        'features' => 'array',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'max_employees' => 'integer',
        'max_products' => 'integer',
        'max_customers' => 'integer',
        'max_warehouses' => 'integer',
        'storage_limit_mb' => 'integer',
        'trial_days' => 'integer',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function planFeatures(): HasMany
    {
        return $this->hasMany(PlanFeature::class);
    }

    public function priceFor(string $cycle): string
    {
        return (string) ($cycle === 'yearly' ? $this->yearly_price : $this->monthly_price);
    }

    public function featureList(): array
    {
        if (! empty($this->features)) {
            return $this->features;
        }

        return $this->planFeatures->where('is_included', true)->pluck('feature_label')->all();
    }

    public function limit(string $key): ?int
    {
        return match ($key) {
            'employees' => $this->max_employees,
            'products' => $this->max_products,
            'customers' => $this->max_customers,
            'warehouses' => $this->max_warehouses,
            'storage' => $this->storage_limit_mb,
            default => null,
        };
    }
}
