<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\AccountingService;
use App\Services\ActivityLogger;
use App\Services\StockService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $purchases = Purchase::query()
            ->with(['supplier', 'warehouse'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('reference_no', 'like', "%{$search}%")
                    ->orWhereHas('supplier', fn ($s) => $s->where('name', 'like', "%{$search}%")));
            })
            ->when($request->filled('supplier'), fn ($q) => $q->where('supplier_id', $request->integer('supplier')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('purchase_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('purchase_date', '<=', $request->date('to')))
            ->latest('purchase_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $suppliers = Supplier::orderBy('name')->get();

        return view('tenant.purchases.index', compact('purchases', 'suppliers'));
    }

    public function create()
    {
        return view('tenant.purchases.create', [
            'suppliers' => Supplier::where('status', true)->orderBy('name')->get(),
            'warehouses' => Warehouse::where('status', true)->orderByDesc('is_default')->get(),
            'products' => Product::where('status', true)->with('unit')->orderBy('name')->get(),
            'defaultWarehouse' => Warehouse::where('status', true)->orderByDesc('is_default')->first(),
        ]);
    }

    public function store(Request $request, StockService $stock, AccountingService $accounting, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();

        $data = $request->validate([
            'supplier_id' => ['nullable', 'integer', Rule::exists('suppliers', 'id')->where('tenant_id', $tenant->id)],
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('tenant_id', $tenant->id)],
            'purchase_date' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'paid' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.001'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $warehouse = Warehouse::findOrFail($data['warehouse_id']);

        $purchase = DB::transaction(function () use ($data, $tenant, $warehouse, $stock, $accounting) {
            $subtotal = 0.0;
            $taxTotal = 0.0;
            $rows = [];

            foreach ($data['items'] as $row) {
                $product = Product::findOrFail($row['product_id']);
                $quantity = (float) $row['quantity'];
                $unitCost = (float) $row['unit_cost'];
                $lineDiscount = min((float) ($row['discount'] ?? 0), $quantity * $unitCost);
                $lineSubtotal = round(($quantity * $unitCost) - $lineDiscount, 2);
                $taxRate = (float) $product->tax_rate;
                $taxAmount = round($lineSubtotal * $taxRate / 100, 2);

                $rows[] = [
                    'tenant_id' => $tenant->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'discount' => $lineDiscount,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $taxAmount,
                    'total' => round($lineSubtotal + $taxAmount, 2),
                ];

                $subtotal += $lineSubtotal;
                $taxTotal += $taxAmount;
            }

            $orderDiscount = min((float) ($data['discount'] ?? 0), $subtotal + $taxTotal);
            $total = round($subtotal + $taxTotal - $orderDiscount, 2);
            $paid = min((float) ($data['paid'] ?? 0), $total);

            $purchase = Purchase::create([
                'supplier_id' => $data['supplier_id'] ?? null,
                'warehouse_id' => $warehouse->id,
                'user_id' => auth()->id(),
                'reference_no' => $this->nextReferenceNumber($tenant->id),
                'purchase_date' => $data['purchase_date'],
                'subtotal' => round($subtotal, 2),
                'discount' => round($orderDiscount, 2),
                'tax' => round($taxTotal, 2),
                'total' => $total,
                'paid' => $paid,
                'due' => round($total - $paid, 2),
                'status' => 'received',
                'note' => $data['note'] ?? null,
            ]);

            $purchase->items()->createMany($rows);

            foreach ($purchase->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $stock->increase($warehouse, $product, (float) $item->quantity, (float) $item->unit_cost, 'purchase', $purchase, 'Purchase '.$purchase->reference_no);
                    $product->update(['purchase_price' => $item->unit_cost]);
                }
            }

            if ($paid > 0) {
                $payment = PurchasePayment::create([
                    'purchase_id' => $purchase->id,
                    'user_id' => auth()->id(),
                    'amount' => $paid,
                    'method' => 'cash',
                    'paid_at' => now(),
                ]);
                $accounting->recordPurchasePayment($payment);
            }

            $accounting->recordPurchase($purchase->fresh());

            return $purchase;
        });

        $logger->log('purchase.created', "Purchase {$purchase->reference_no} created", $purchase);

        return redirect()->route('tenant.purchases.show', $purchase)->with('success', 'Purchase recorded successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'warehouse', 'items.product', 'payments.user', 'user']);

        return view('tenant.purchases.show', compact('purchase'));
    }

    public function payment(Request $request, Purchase $purchase, AccountingService $accounting, ActivityLogger $logger)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:'.max(0.01, (float) $purchase->due)],
            'method' => ['required', 'string', 'max:30'],
            'reference' => ['nullable', 'string', 'max:80'],
        ]);

        DB::transaction(function () use ($purchase, $data, $accounting) {
            $payment = PurchasePayment::create([
                'purchase_id' => $purchase->id,
                'user_id' => auth()->id(),
                'amount' => $data['amount'],
                'method' => $data['method'],
                'reference' => $data['reference'] ?? null,
                'paid_at' => now(),
            ]);

            $purchase->update([
                'paid' => round((float) $purchase->paid + (float) $data['amount'], 2),
                'due' => round((float) $purchase->due - (float) $data['amount'], 2),
            ]);

            $accounting->recordPurchasePayment($payment);
        });

        $logger->log('purchase.payment', "Payment recorded for purchase {$purchase->reference_no}", $purchase);

        return back()->with('success', 'Payment recorded successfully.');
    }

    public function destroy(Purchase $purchase, StockService $stock, ActivityLogger $logger)
    {
        if ($purchase->payments()->exists()) {
            return back()->with('error', 'This purchase has recorded payments and cannot be deleted.');
        }

        DB::transaction(function () use ($purchase, $stock) {
            $purchase->load('items');
            $warehouse = $purchase->warehouse;

            foreach ($purchase->items as $item) {
                $product = $item->product;
                if ($product && $warehouse) {
                    try {
                        $stock->decrease($warehouse, $product, (float) $item->quantity, 'purchase_cancel', $purchase, 'Purchase cancelled '.$purchase->reference_no);
                    } catch (\RuntimeException $e) {
                        throw new \RuntimeException("Cannot reverse purchase: {$product->name} has already been sold.");
                    }
                }
            }

            $purchase->update(['status' => 'cancelled']);
            $purchase->delete();
        });

        $logger->log('purchase.deleted', "Purchase {$purchase->reference_no} cancelled", $purchase);

        return redirect()->route('tenant.purchases.index')->with('success', 'Purchase cancelled and stock reversed.');
    }

    protected function nextReferenceNumber(int $tenantId): string
    {
        $start = now()->format('Ymd');
        $sequence = Purchase::withoutGlobalScope('tenant')->where('tenant_id', $tenantId)->whereDate('created_at', today())->count() + 1;

        do {
            $number = 'PUR-'.$start.'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (Purchase::withoutGlobalScope('tenant')->where('tenant_id', $tenantId)->where('reference_no', $number)->exists());

        return $number;
    }
}
