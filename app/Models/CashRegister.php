<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class CashRegister extends TenantRecord
{
    protected $fillable = ['name', 'opening_balance', 'current_balance', 'status'];

    protected $casts = ['opening_balance' => 'decimal:2', 'current_balance' => 'decimal:2', 'status' => 'boolean'];

    public function transactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class);
    }
}
