<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialTransaction extends TenantRecord
{
    protected $fillable = [
        'user_id', 'type', 'category', 'amount', 'payment_method', 'reference_type',
        'reference_id', 'description', 'transaction_date',
    ];

    protected $casts = ['amount' => 'decimal:2', 'transaction_date' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
