<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Services\AccountingService;
use App\Services\ActivityLogger;
use App\Services\StockService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::query()
            ->with(['customer', 'warehouse'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('invoice_no', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%")));
            })
            ->when($request->filled('customer'), fn ($q) => $q->where('customer_id', $request->integer('customer')))
            ->when($request->filled('status'), function ($query) use ($request) {
                match ($request->string('status')->toString()) {
                    'paid' => $query->where('due', '<=', 0),
                    'partial' => $query->where('paid', '>', 0)->where('due', '>', 0),
                    'unpaid' => $query->where('paid', '<=', 0)->where('due', '>', 0),
                    default => $query,
                };
            })
            ->when($request->filled('from'), fn ($q) => $q->whereDate('sale_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('sale_date', '<=', $request->date('to')))
            ->latest('sale_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $customers = Customer::orderBy('name')->get();
        $totals = [
            'total' => (float) Sale::when($request->filled('from'), fn ($q) => $q->whereDate('sale_date', '>=', $request->date('from')))
                ->when($request->filled('to'), fn ($q) => $q->whereDate('sale_date', '<=', $request->date('to')))
                ->sum('total'),
            'due' => (float) Sale::when($request->filled('from'), fn ($q) => $q->whereDate('sale_date', '>=', $request->date('from')))
                ->when($request->filled('to'), fn ($q) => $q->whereDate('sale_date', '<=', $request->date('to')))
                ->sum('due'),
        ];

        return view('tenant.sales.index', compact('sales', 'customers', 'totals'));
    }

    public function create()
    {
        return view('tenant.sales.create', $this->formData());
    }

    public function pos()
    {
        return view('tenant.sales.pos', $this->formData());
    }

    public function store(Request $request, StockService $stock, AccountingService $accounting, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();

        $data = $request->validate([
            'customer_id' => ['nullable', 'integer', Rule::exists('customers', 'id')->where('tenant_id', $tenant->id)],
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('tenant_id', $tenant->id)],
            'sale_date' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'paid' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.001'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $warehouse = Warehouse::findOrFail($data['warehouse_id']);

        $sale = DB::transaction(function () use ($data, $tenant, $warehouse, $stock, $accounting) {
            $subtotal = 0.0;
            $taxTotal = 0.0;
            $rows = [];

            foreach ($data['items'] as $row) {
                $product = Product::findOrFail($row['product_id']);
                $quantity = (float) $row['quantity'];
                $unitPrice = (float) $row['unit_price'];
                $lineDiscount = min((float) ($row['discount'] ?? 0), $quantity * $unitPrice);
                $lineSubtotal = round(($quantity * $unitPrice) - $lineDiscount, 2);
                $taxRate = (float) $product->tax_rate;
                $taxAmount = round($lineSubtotal * $taxRate / 100, 2);
                $unitCost = (float) ($product->stocks()->where('warehouse_id', $warehouse->id)->value('avg_cost') ?: $product->purchase_price);

                $rows[] = [
                    'tenant_id' => $tenant->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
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

            $sale = Sale::create([
                'customer_id' => $data['customer_id'] ?? null,
                'warehouse_id' => $warehouse->id,
                'user_id' => auth()->id(),
                'invoice_no' => $this->nextInvoiceNumber($tenant->id),
                'sale_date' => $data['sale_date'],
                'subtotal' => round($subtotal, 2),
                'discount' => round($orderDiscount, 2),
                'tax' => round($taxTotal, 2),
                'total' => $total,
                'paid' => $paid,
                'due' => round($total - $paid, 2),
                'status' => 'completed',
                'payment_method' => $paid > 0 ? ($data['payment_method'] ?? 'cash') : null,
                'note' => $data['note'] ?? null,
            ]);

            $sale->items()->createMany($rows);

            foreach ($sale->items as $item) {
                $product = Product::find($item->product_id);
                if ($product?->track_stock) {
                    try {
                        $stock->decrease($warehouse, $product, (float) $item->quantity, 'sale', $sale, 'Sale '.$sale->invoice_no);
                    } catch (\RuntimeException $e) {
                        throw new \RuntimeException("Insufficient stock for {$product->name}. Adjust the quantity and try again.");
                    }
                }
            }

            if ($paid > 0) {
                $payment = SalePayment::create([
                    'sale_id' => $sale->id,
                    'user_id' => auth()->id(),
                    'amount' => $paid,
                    'method' => $data['payment_method'] ?? 'cash',
                    'paid_at' => now(),
                ]);
                $accounting->recordSalePayment($payment);
            }

            $accounting->recordSale($sale->fresh());

            return $sale;
        });

        $logger->log('sale.created', "Sale {$sale->invoice_no} created", $sale);

        if ($request->boolean('print')) {
            return redirect()->route('tenant.sales.invoice', $sale)->with('success', 'Sale recorded.');
        }

        return redirect()->route('tenant.sales.show', $sale)->with('success', 'Sale recorded successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'warehouse', 'items.product', 'payments.user', 'user']);

        return view('tenant.sales.show', compact('sale'));
    }

    public function invoice(Sale $sale)
    {
        $sale->load(['customer', 'warehouse', 'items.product', 'user']);
        $tenant = app(TenantManager::class)->tenant();

        return view('tenant.sales.invoice', compact('sale', 'tenant'));
    }

    public function payment(Request $request, Sale $sale, AccountingService $accounting, ActivityLogger $logger)
    {
        if ($sale->status === 'cancelled') {
            return back()->with('error', 'Cancelled sales cannot receive payments.');
        }

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:'.max(0.01, (float) $sale->due)],
            'method' => ['required', 'string', 'max:30'],
            'reference' => ['nullable', 'string', 'max:80'],
        ]);

        DB::transaction(function () use ($sale, $data, $accounting) {
            $payment = SalePayment::create([
                'sale_id' => $sale->id,
                'user_id' => auth()->id(),
                'amount' => $data['amount'],
                'method' => $data['method'],
                'reference' => $data['reference'] ?? null,
                'paid_at' => now(),
            ]);

            $sale->update([
                'paid' => round((float) $sale->paid + (float) $data['amount'], 2),
                'due' => round((float) $sale->due - (float) $data['amount'], 2),
            ]);

            $accounting->recordSalePayment($payment);
        });

        $logger->log('sale.payment', "Payment recorded for sale {$sale->invoice_no}", $sale);

        return back()->with('success', 'Payment recorded successfully.');
    }

    public function destroy(Sale $sale, StockService $stock, ActivityLogger $logger)
    {
        if ($sale->payments()->exists()) {
            return back()->with('error', 'This sale has recorded payments. Reverse the payment before deleting the sale.');
        }

        DB::transaction(function () use ($sale, $stock) {
            $sale->load('items');
            $warehouse = $sale->warehouse;

            foreach ($sale->items as $item) {
                $product = $item->product;
                if ($product?->track_stock && $warehouse) {
                    $stock->increase($warehouse, $product, (float) $item->quantity, (float) $item->unit_cost, 'sale_cancel', $sale, 'Sale cancelled '.$sale->invoice_no);
                }
            }

            $sale->update(['status' => 'cancelled']);
            $sale->delete();
        });

        $logger->log('sale.deleted', "Sale {$sale->invoice_no} cancelled", $sale);

        return redirect()->route('tenant.sales.index')->with('success', 'Sale cancelled and stock restored.');
    }

    protected function formData(): array
    {
        $tenant = app(TenantManager::class)->tenant();
        $warehouses = Warehouse::where('status', true)->orderByDesc('is_default')->get();
        $customers = Customer::where('status', true)->orderBy('name')->get();
        $products = Product::where('status', true)
            ->with('unit')
            ->withSum('stocks as total_stock', 'quantity')
            ->orderBy('name')
            ->get();

        $stocks = WarehouseStock::whereIn('product_id', $products->pluck('id'))
            ->get()
            ->groupBy('product_id')
            ->map(fn ($rows) => $rows->mapWithKeys(fn ($row) => [$row->warehouse_id => (float) $row->quantity]));

        return [
            'warehouses' => $warehouses,
            'customers' => $customers,
            'products' => $products,
            'productStocks' => $stocks,
            'defaultWarehouse' => $warehouses->firstWhere('is_default', true) ?? $warehouses->first(),
            'currencySymbol' => $tenant->currency_symbol,
        ];
    }

    protected function nextInvoiceNumber(int $tenantId): string
    {
        $prefix = app(TenantManager::class)->tenant()?->setting('invoice_prefix', 'INV') ?: 'INV';
        $start = now()->format('Ymd');
        $sequence = Sale::withoutGlobalScope('tenant')->where('tenant_id', $tenantId)->whereDate('created_at', today())->count() + 1;

        do {
            $number = $prefix.'-'.$start.'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (Sale::withoutGlobalScope('tenant')->where('tenant_id', $tenantId)->where('invoice_no', $number)->exists());

        return $number;
    }
}
