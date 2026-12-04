<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashTransaction extends TenantRecord
{
    protected $fillable = [
        'cash_register_id', 'user_id', 'type', 'amount', 'reference_type',
        'reference_id', 'description', 'transaction_date',
    ];

    protected $casts = ['amount' => 'decimal:2', 'transaction_date' => 'datetime'];

    public function register(): BelongsTo
    {
        return $this->belongsTo(CashRegister::class, 'cash_register_id');
    }
}
