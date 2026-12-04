<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'name', 'type', 'value', 'max_uses', 'used_count', 'valid_from',
        'valid_until', 'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
        'max_uses' => 'integer',
        'used_count' => 'integer',
    ];

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function isValid(): bool
    {
        return $this->is_active
            && ($this->valid_from === null || $this->valid_from->isPast())
            && ($this->valid_until === null || $this->valid_until->isFuture())
            && ($this->max_uses === null || $this->used_count < $this->max_uses);
    }

    public function discountFor(float $amount): float
    {
        $discount = $this->type === 'percentage' ? $amount * ((float) $this->value / 100) : (float) $this->value;

        return round(min($discount, $amount), 2);
    }
}
