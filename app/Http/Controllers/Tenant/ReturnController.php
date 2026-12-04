<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\ReturnItem;
use App\Models\ReturnOrder;
use App\Models\Sale;
use App\Services\ActivityLogger;
use App\Services\StockService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReturnController extends Controller
{
    public function saleForm(Sale $sale)
    {
        $sale->load(['items.product', 'customer', 'warehouse']);

        $returned = $this->returnedQuantities($sale->id, 'sale');

        return view('tenant.returns.sale', compact('sale', 'returned'));
    }

    public function saleStore(Request $request, Sale $sale, StockService $stock, ActivityLogger $logger)
    {
        $have = $this->returnedQuantities($sale->id, 'sale');

        $data = $request->validate([
            'return_date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'integer'],
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
        ]);

        $tenant = app(TenantManager::class)->tenant();

        $return = DB::transaction(function () use ($sale, $data, $have, $tenant, $stock) {
            $items = [];
            $subtotal = 0.0;

            foreach ($data['items'] as $row) {
                $quantity = (float) ($row['quantity'] ?? 0);
                if ($quantity <= 0) {
                    continue;
                }

                $saleItem = $sale->items()->whereKey($row['item_id'])->firstOrFail();
                $available = (float) $saleItem->quantity - (float) ($have[$saleItem->product_id] ?? 0);

                if ($quantity > $available) {
                    throw new \RuntimeException("Only {$available} of {$saleItem->product_name} remain eligible to return.");
                }

                $total = round($quantity * (float) $saleItem->unit_price, 2);
                $subtotal += $total;

                $items[] = [
                    'tenant_id' => $tenant->id,
                    'product_id' => $saleItem->product_id,
                    'product_name' => $saleItem->product_name,
                    'quantity' => $quantity,
                    'unit_price' => $saleItem->unit_price,
                    'total' => $total,
                ];
            }

            if (empty($items)) {
                throw new \RuntimeException('Select at least one item and quantity to return.');
            }

            $return = ReturnOrder::create([
                'type' => 'sale',
                'parent_id' => $sale->id,
                'party_id' => $sale->customer_id,
                'warehouse_id' => $sale->warehouse_id,
                'user_id' => auth()->id(),
                'reference_no' => 'RET-S-'.Str::upper(Str::random(8)),
                'return_date' => $data['return_date'],
                'subtotal' => round($subtotal, 2),
                'total' => round($subtotal, 2),
                'reason' => $data['reason'] ?? null,
            ]);

            $return->items()->createMany($items);

            $warehouse = $sale->warehouse;
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                if ($product && $warehouse) {
                    $stock->increase($warehouse, $product, (float) $item['quantity'], (float) $product->purchase_price, 'sale_return', $return, 'Customer return '.$return->reference_no);
                }
            }

            return $return;
        });

        $logger->log('return.sale', "Sale return {$return->reference_no} recorded", $return);

        return redirect()->route('tenant.sales.show', $sale)->with('success', 'Return recorded and stock restored.');
    }

    public function purchaseForm(Purchase $purchase)
    {
        $purchase->load(['items.product', 'supplier', 'warehouse']);

        $returned = $this->returnedQuantities($purchase->id, 'purchase');

        return view('tenant.returns.purchase', compact('purchase', 'returned'));
    }

    public function purchaseStore(Request $request, Purchase $purchase, StockService $stock, ActivityLogger $logger)
    {
        $have = $this->returnedQuantities($purchase->id, 'purchase');

        $data = $request->validate([
            'return_date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'integer'],
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
        ]);

        $tenant = app(TenantManager::class)->tenant();

        $return = DB::transaction(function () use ($purchase, $data, $have, $tenant, $stock) {
            $items = [];
            $subtotal = 0.0;

            foreach ($data['items'] as $row) {
                $quantity = (float) ($row['quantity'] ?? 0);
                if ($quantity <= 0) {
                    continue;
                }

                $purchaseItem = $purchase->items()->whereKey($row['item_id'])->firstOrFail();
                $available = (float) $purchaseItem->quantity - (float) ($have[$purchaseItem->product_id] ?? 0);

                if ($quantity > $available) {
                    throw new \RuntimeException("Only {$available} of {$purchaseItem->product_name} remain eligible to return.");
                }

                $total = round($quantity * (float) $purchaseItem->unit_cost, 2);
                $subtotal += $total;

                $items[] = [
                    'tenant_id' => $tenant->id,
                    'product_id' => $purchaseItem->product_id,
                    'product_name' => $purchaseItem->product_name,
                    'quantity' => $quantity,
                    'unit_price' => $purchaseItem->unit_cost,
                    'total' => $total,
                ];
            }

            if (empty($items)) {
                throw new \RuntimeException('Select at least one item and quantity to return.');
            }

            $return = ReturnOrder::create([
                'type' => 'purchase',
                'parent_id' => $purchase->id,
                'party_id' => $purchase->supplier_id,
                'warehouse_id' => $purchase->warehouse_id,
                'user_id' => auth()->id(),
                'reference_no' => 'RET-P-'.Str::upper(Str::random(8)),
                'return_date' => $data['return_date'],
                'subtotal' => round($subtotal, 2),
                'total' => round($subtotal, 2),
                'reason' => $data['reason'] ?? null,
            ]);

            $return->items()->createMany($items);

            $warehouse = $purchase->warehouse;
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                if ($product && $warehouse) {
                    $stock->decrease($warehouse, $product, (float) $item['quantity'], 'purchase_return', $return, 'Purchase return '.$return->reference_no);
                }
            }

            return $return;
        });

        $logger->log('return.purchase', "Purchase return {$return->reference_no} recorded", $return);

        return redirect()->route('tenant.purchases.show', $purchase)->with('success', 'Purchase return recorded and stock adjusted.');
    }

    protected function returnedQuantities(int $parentId, string $type): array
    {
        return ReturnItem::query()
            ->whereHas('returnOrder', fn ($q) => $q->where('type', $type)->where('parent_id', $parentId))
            ->selectRaw('product_id, SUM(quantity) as returned')
            ->groupBy('product_id')
            ->pluck('returned', 'product_id')
            ->all();
    }
}
