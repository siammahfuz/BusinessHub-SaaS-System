<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Services\ActivityLogger;
use App\Services\StockService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $stocks = WarehouseStock::query()
            ->with(['product', 'warehouse'])
            ->when($request->filled('warehouse'), fn ($q) => $q->where('warehouse_id', $request->integer('warehouse')))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->whereHas('product', fn ($p) => $p->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%"));
            })
            ->when($request->boolean('low'), fn ($q) => $q->whereHas('product', function ($p) {
                $p->where('track_stock', true)
                    ->whereRaw('COALESCE((SELECT SUM(ws.quantity) FROM warehouse_stocks ws WHERE ws.product_id = products.id), 0) <= products.stock_alert_level');
            }))
            ->orderByDesc('quantity')
            ->paginate(20)
            ->withQueryString();

        $warehouses = Warehouse::orderByDesc('is_default')->orderBy('name')->get();

        $summary = [
            'units' => (float) WarehouseStock::sum('quantity'),
            'value' => (float) WarehouseStock::sum(DB::raw('quantity * avg_cost')),
            'products' => Product::where('track_stock', true)->count(),
            'low' => Product::where('track_stock', true)
                ->whereRaw('COALESCE((SELECT SUM(ws.quantity) FROM warehouse_stocks ws WHERE ws.product_id = products.id), 0) <= products.stock_alert_level')
                ->count(),
        ];

        return view('tenant.inventory.index', compact('stocks', 'warehouses', 'summary'));
    }

    public function movements(Request $request)
    {
        $movements = StockMovement::query()
            ->with(['product', 'warehouse', 'user'])
            ->when($request->filled('warehouse'), fn ($q) => $q->where('warehouse_id', $request->integer('warehouse')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('occurred_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('occurred_at', '<=', $request->date('to')))
            ->latest('occurred_at')
            ->paginate(25)
            ->withQueryString();

        return view('tenant.inventory.movements', [
            'movements' => $movements,
            'warehouses' => Warehouse::orderBy('name')->get(),
            'types' => StockMovement::query()->distinct()->pluck('type'),
        ]);
    }

    public function adjustForm()
    {
        return view('tenant.inventory.adjust', [
            'products' => Product::where('track_stock', true)->orderBy('name')->get(),
            'warehouses' => Warehouse::where('status', true)->orderByDesc('is_default')->get(),
        ]);
    }

    public function adjust(Request $request, StockService $stock, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();

        $data = $request->validate([
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('tenant_id', $tenant->id)],
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('tenant_id', $tenant->id)],
            'quantity' => ['required', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $warehouse = Warehouse::findOrFail($data['warehouse_id']);
        $product = Product::findOrFail($data['product_id']);

        $stock->adjustTo($warehouse, $product, (float) $data['quantity'], $data['note'] ?? 'Manual stock adjustment');
        $logger->log('inventory.adjusted', "Stock for {$product->name} adjusted to {$data['quantity']}", $product);

        return redirect()->route('tenant.inventory.index')->with('success', 'Stock adjusted successfully.');
    }

    public function transferForm()
    {
        return view('tenant.inventory.transfer', [
            'products' => Product::where('track_stock', true)->orderBy('name')->get(),
            'warehouses' => Warehouse::where('status', true)->orderByDesc('is_default')->get(),
        ]);
    }

    public function transfer(Request $request, StockService $stock, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();

        $data = $request->validate([
            'from_warehouse_id' => ['required', 'integer', 'different:to_warehouse_id', Rule::exists('warehouses', 'id')->where('tenant_id', $tenant->id)],
            'to_warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('tenant_id', $tenant->id)],
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('tenant_id', $tenant->id)],
            'quantity' => ['required', 'numeric', 'min:0.001'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $from = Warehouse::findOrFail($data['from_warehouse_id']);
        $to = Warehouse::findOrFail($data['to_warehouse_id']);
        $product = Product::findOrFail($data['product_id']);

        $stock->transfer($from, $to, $product, (float) $data['quantity'], $data['note'] ?? null);
        $logger->log('inventory.transferred', "Transferred {$data['quantity']} of {$product->name} to {$to->name}", $product);

        return redirect()->route('tenant.inventory.index')->with('success', 'Stock transferred successfully.');
    }
}
