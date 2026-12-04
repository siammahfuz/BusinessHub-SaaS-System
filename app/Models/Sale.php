<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends TenantModel
{
    protected $fillable = [
        'customer_id', 'warehouse_id', 'user_id', 'invoice_no', 'sale_date', 'subtotal',
        'discount', 'tax', 'total', 'paid', 'due', 'status', 'payment_method', 'note',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'paid' => 'decimal:2',
        'due' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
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
        return $this->hasMany(SaleItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SalePayment::class);
    }

    public function statusColor(): string
    {
        return match (true) {
            $this->status === 'cancelled' => 'secondary',
            $this->status === 'returned' => 'warning',
            (float) $this->due <= 0 && (float) $this->total > 0 => 'success',
            (float) $this->paid > 0 => 'info',
            default => 'warning',
        };
    }

    public function paymentLabel(): string
    {
        return match (true) {
            $this->status === 'cancelled' => 'Cancelled',
            $this->status === 'returned' => 'Returned',
            (float) $this->due <= 0 => 'Paid',
            (float) $this->paid > 0 => 'Partial',
            default => 'Unpaid',
        };
    }
}
