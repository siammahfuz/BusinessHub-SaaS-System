<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Subscription;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function create(Tenant $tenant, ?Subscription $subscription, float $subtotal, float $discount = 0, float $tax = 0): Invoice
    {
        return DB::transaction(function () use ($tenant, $subscription, $subtotal, $discount, $tax) {
            $total = max(0, round($subtotal - $discount + $tax, 2));

            return Invoice::create([
                'tenant_id' => $tenant->id,
                'subscription_id' => $subscription?->id,
                'number' => $this->nextNumber(),
                'status' => 'unpaid',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'currency' => $tenant->currency,
                'issued_at' => now(),
                'due_at' => now()->addDays(7),
            ]);
        });
    }

    public function nextNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ym').'-';
        $last = Invoice::where('number', 'like', $prefix.'%')->orderByDesc('id')->value('number');
        $sequence = $last ? ((int) substr($last, -5)) + 1 : 1;

        do {
            $number = $prefix.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
            $sequence++;
        } while (Invoice::where('number', $number)->exists());

        return $number;
    }

    public function markPaid(Invoice $invoice): void
    {
        $invoice->update(['status' => 'paid', 'paid_at' => $invoice->paid_at ?? now()]);
    }
}
