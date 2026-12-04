<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends TenantModel
{
    protected $fillable = [
        'supplier_id', 'warehouse_id', 'user_id', 'reference_no', 'purchase_date',
        'subtotal', 'discount', 'tax', 'total', 'paid', 'due', 'status', 'note',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'paid' => 'decimal:2',
        'due' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PurchasePayment::class);
    }

    public function statusColor(): string
    {
        return match (true) {
            $this->status === 'cancelled' => 'secondary',
            (float) $this->due <= 0 => 'success',
            (float) $this->paid > 0 => 'info',
            default => 'warning',
        };
    }

    public function paymentLabel(): string
    {
        return match (true) {
            $this->status === 'cancelled' => 'Cancelled',
            (float) $this->due <= 0 => 'Paid',
            (float) $this->paid > 0 => 'Partial',
            default => 'Unpaid',
        };
    }
}
