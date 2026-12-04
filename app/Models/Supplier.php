<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends TenantModel
{
    protected $fillable = [
        'name', 'company', 'email', 'phone', 'address', 'city', 'country',
        'opening_balance', 'status', 'notes',
    ];

    protected $casts = ['opening_balance' => 'decimal:2', 'status' => 'boolean'];

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function dueBalance(): float
    {
        return (float) $this->opening_balance + (float) $this->purchases()->sum('due');
    }
}
