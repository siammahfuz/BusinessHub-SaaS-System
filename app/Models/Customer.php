<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends TenantModel
{
    protected $fillable = [
        'customer_group_id', 'name', 'email', 'phone', 'company', 'address', 'city',
        'country', 'opening_balance', 'credit_limit', 'status', 'notes',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(CustomerGroup::class, 'customer_group_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function dueBalance(): float
    {
        return (float) $this->opening_balance + (float) $this->sales()->sum('due');
    }

    public function totalSales(): float
    {
        return (float) $this->sales()->sum('total');
    }
}
