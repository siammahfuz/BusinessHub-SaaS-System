<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseStock extends TenantRecord
{
    protected $fillable = ['warehouse_id', 'product_id', 'quantity', 'avg_cost'];

    protected $casts = ['quantity' => 'decimal:3', 'avg_cost' => 'decimal:4'];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
