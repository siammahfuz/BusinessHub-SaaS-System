<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Services\ActivityLogger;
use App\Services\PlanLimitService;
use App\Services\StockService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $tenant = app(TenantManager::class)->tenant();

        $products = Product::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%"));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->boolean('status')))
            ->when($request->boolean('low'), fn ($q) => $q->whereColumn('stock_alert_level', '>=', \DB::raw('(SELECT COALESCE(SUM(quantity),0) FROM warehouse_stocks WHERE warehouse_stocks.product_id = products.id)')))
            ->with(['category', 'brand', 'unit'])
            ->withSum('stocks as total_stock', 'quantity')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('tenant.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('tenant.products.form', $this->formData());
    }

    public function store(Request $request, PlanLimitService $limits, StockService $stock, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();
        $limits->ensureCanAdd($tenant, 'products');

        $data = $this->validated($request, $tenant->id);
        $data['slug'] = $this->uniqueSlug($data['name'], $tenant->id);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('tenants/'.$tenant->id.'/products', 'public');
        }

        $product = Product::create($data);

        if ($request->filled('opening_stock') && $request->boolean('track_stock', true)) {
            $warehouse = Warehouse::find($request->integer('warehouse_id')) ?? Warehouse::where('is_default', true)->first();
            if ($warehouse) {
                $stock->increase($warehouse, $product, (float) $request->input('opening_stock'), (float) $product->purchase_price, 'opening', null, 'Opening stock');
            }
        }

        $logger->log('product.created', "Product {$product->name} created", $product);

        return redirect()->route('tenant.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('tenant.products.form', $this->formData($product));
    }

    public function update(Request $request, Product $product, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();
        $data = $this->validated($request, $tenant->id, $product->id);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('tenants/'.$tenant->id.'/products', 'public');
        }

        $product->update($data);
        $logger->log('product.updated', "Product {$product->name} updated", $product);

        return redirect()->route('tenant.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product, ActivityLogger $logger)
    {
        $logger->log('product.deleted', "Product {$product->name} deleted", $product);
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    public function export(): StreamedResponse
    {
        $tenant = app(TenantManager::class)->tenant();
        $products = Product::with(['category', 'brand', 'unit'])->withSum('stocks as total_stock', 'quantity')->orderBy('name')->get();

        return response()->streamDownload(function () use ($products) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['SKU', 'Barcode', 'Name', 'Category', 'Brand', 'Unit', 'Purchase Price', 'Selling Price', 'Tax Rate', 'Stock', 'Stock Alert', 'Status']);
            foreach ($products as $product) {
                fputcsv($out, [
                    $product->sku, $product->barcode, $product->name, $product->category?->name, $product->brand?->name,
                    $product->unit?->short_name, $product->purchase_price, $product->selling_price, $product->tax_rate,
                    (float) ($product->total_stock ?? 0), $product->stock_alert_level, $product->status ? 'Active' : 'Inactive',
                ]);
            }
            fclose($out);
        }, 'products-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function import(Request $request, PlanLimitService $limits, ActivityLogger $logger)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:4096']]);
        $tenant = app(TenantManager::class)->tenant();

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $headers = array_map(fn ($h) => Str::lower(trim($h)), fgetcsv($handle) ?: []);
        $created = 0;
        $updated = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($v) => $v !== null && $v !== '')) === 0) {
                continue;
            }
            $row = array_combine(array_slice($headers, 0, count($row)), $row);
            $name = trim((string) ($row['name'] ?? ''));
            $sku = trim((string) ($row['sku'] ?? ''));

            if ($name === '' || $sku === '') {
                $skipped++;

                continue;
            }

            $existing = Product::where('sku', $sku)->first();

            if (! $existing && ! $limits->canAdd($tenant, 'products')) {
                $skipped++;

                continue;
            }

            Product::updateOrCreate(
                ['tenant_id' => $tenant->id, 'sku' => $sku],
                [
                    'name' => $name,
                    'barcode' => $row['barcode'] ?? null,
                    'purchase_price' => (float) ($row['purchase_price'] ?? 0),
                    'selling_price' => (float) ($row['selling_price'] ?? 0),
                    'stock_alert_level' => (float) ($row['stock_alert_level'] ?? 0),
                    'status' => true,
                    'slug' => $existing?->slug ?? $this->uniqueSlug($name, $tenant->id),
                ]
            );

            $existing ? $updated++ : $created++;
        }

        fclose($handle);
        $logger->log('product.imported', "Imported {$created} products, updated {$updated}", null, compact('created', 'updated', 'skipped'));

        return redirect()->route('tenant.products.index')->with('success', "Import complete: {$created} created, {$updated} updated, {$skipped} skipped.");
    }

    protected function formData(?Product $product = null): array
    {
        return [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
            'warehouses' => Warehouse::where('status', true)->get(),
        ];
    }

    protected function validated(Request $request, int $tenantId, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->where('tenant_id', $tenantId)->ignore($ignoreId)],
            'barcode' => ['nullable', 'string', 'max:80'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('tenant_id', $tenantId)],
            'brand_id' => ['nullable', 'integer', Rule::exists('brands', 'id')->where('tenant_id', $tenantId)],
            'unit_id' => ['nullable', 'integer', Rule::exists('units', 'id')->where('tenant_id', $tenantId)],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'wholesale_price' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'stock_alert_level' => ['nullable', 'numeric', 'min:0'],
            'track_stock' => ['nullable', 'boolean'],
            'expiry_date' => ['nullable', 'date'],
            'status' => ['nullable', 'boolean'],
        ]) + [
            'track_stock' => $request->boolean('track_stock'),
            'status' => $request->boolean('status', true),
        ];
    }

    protected function uniqueSlug(string $name, int $tenantId): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $i = 2;

        while (Product::withoutGlobalScope('tenant')->where('tenant_id', $tenantId)->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
