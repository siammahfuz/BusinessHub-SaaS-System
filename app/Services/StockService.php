<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function increase(Warehouse $warehouse, Product $product, float $quantity, float $unitCost = 0, string $type = 'in', ?Model $reference = null, ?string $note = null): WarehouseStock
    {
        return DB::transaction(function () use ($warehouse, $product, $quantity, $unitCost, $type, $reference, $note) {
            $stock = WarehouseStock::withoutGlobalScope('tenant')
                ->where('tenant_id', $product->tenant_id)
                ->where('warehouse_id', $warehouse->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                $stock = new WarehouseStock([
                    'tenant_id' => $product->tenant_id,
                    'warehouse_id' => $warehouse->id,
                    'product_id' => $product->id,
                    'quantity' => 0,
                    'avg_cost' => $unitCost,
                ]);
            }

            $oldQty = (float) $stock->quantity;
            $oldCost = (float) $stock->avg_cost;
            $newQty = $oldQty + $quantity;
            $newCost = $quantity > 0 && $newQty > 0
                ? (($oldQty * $oldCost) + ($quantity * $unitCost)) / $newQty
                : $oldCost;

            $stock->quantity = $newQty;
            $stock->avg_cost = round($newCost, 4);
            $stock->save();

            $this->movement($warehouse, $product, $type, $quantity, $unitCost, $reference, $note);

            return $stock;
        });
    }

    public function decrease(Warehouse $warehouse, Product $product, float $quantity, string $type = 'out', ?Model $reference = null, ?string $note = null): WarehouseStock
    {
        return DB::transaction(function () use ($warehouse, $product, $quantity, $type, $reference, $note) {
            $stock = WarehouseStock::withoutGlobalScope('tenant')
                ->where('tenant_id', $product->tenant_id)
                ->where('warehouse_id', $warehouse->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if (! $stock || (float) $stock->quantity < $quantity) {
                throw new \RuntimeException("Insufficient stock for {$product->name} in {$warehouse->name}.");
            }

            $stock->decrement('quantity', $quantity);
            $this->movement($warehouse, $product, $type, $quantity, (float) $stock->avg_cost, $reference, $note);

            return $stock->fresh();
        });
    }

    public function adjustTo(Warehouse $warehouse, Product $product, float $targetQuantity, ?string $note = null): void
    {
        $current = $product->stockIn($warehouse->id);
        $difference = $targetQuantity - $current;

        if ($difference > 0) {
            $this->increase($warehouse, $product, $difference, (float) ($product->purchase_price), 'adjustment', null, $note ?? 'Stock adjustment');
        } elseif ($difference < 0) {
            $this->decrease($warehouse, $product, abs($difference), 'adjustment', null, $note ?? 'Stock adjustment');
        }
    }

    public function transfer(Warehouse $from, Warehouse $to, Product $product, float $quantity, ?string $note = null): void
    {
        DB::transaction(function () use ($from, $to, $product, $quantity, $note) {
            $this->decrease($from, $product, $quantity, 'transfer_out', $to, $note ?? "Transfer to {$to->name}");
            $this->increase($to, $product, $quantity, (float) $product->purchase_price, 'transfer_in', $from, $note ?? "Transfer from {$from->name}");
        });
    }

    protected function movement(Warehouse $warehouse, Product $product, string $type, float $quantity, float $unitCost, ?Model $reference, ?string $note): void
    {
        StockMovement::create([
            'tenant_id' => $product->tenant_id,
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => $type,
            'quantity' => $quantity,
            'unit_cost' => $unitCost,
            'reference_type' => $reference ? $reference::class : null,
            'reference_id' => $reference?->getKey(),
            'note' => $note,
            'occurred_at' => now(),
        ]);
    }
}
