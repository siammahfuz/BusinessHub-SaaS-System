<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class ReturnOrder extends TenantRecord
{
    protected $table = 'returns';

    protected $fillable = [
        'type', 'parent_id', 'party_id', 'warehouse_id', 'user_id', 'reference_no',
        'return_date', 'subtotal', 'tax', 'total', 'reason',
    ];

    protected $casts = [
        'return_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ReturnItem::class, 'return_id');
    }
}
