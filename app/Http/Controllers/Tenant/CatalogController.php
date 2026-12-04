<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CashRegister;
use App\Models\Category;
use App\Models\CustomerGroup;
use App\Models\ExpenseCategory;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Services\ActivityLogger;
use App\Support\Tenancy\TenantManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CatalogController extends Controller
{
    public const TYPES = [
        'categories' => ['model' => Category::class, 'label' => 'Categories', 'singular' => 'Category', 'icon' => 'bi-tags'],
        'brands' => ['model' => Brand::class, 'label' => 'Brands', 'singular' => 'Brand', 'icon' => 'bi-award'],
        'units' => ['model' => Unit::class, 'label' => 'Units', 'singular' => 'Unit', 'icon' => 'bi-rulers'],
        'warehouses' => ['model' => Warehouse::class, 'label' => 'Warehouses', 'singular' => 'Warehouse', 'icon' => 'bi-building'],
        'customer-groups' => ['model' => CustomerGroup::class, 'label' => 'Customer Groups', 'singular' => 'Customer Group', 'icon' => 'bi-people'],
        'expense-categories' => ['model' => ExpenseCategory::class, 'label' => 'Expense Categories', 'singular' => 'Expense Category', 'icon' => 'bi-receipt'],
        'cash-registers' => ['model' => CashRegister::class, 'label' => 'Cash Registers', 'singular' => 'Cash Register', 'icon' => 'bi-cash-stack'],
    ];

    public function index(Request $request, string $type)
    {
        $this->authorizeType($type);
        $config = self::TYPES[$type];
        /** @var Model $model */
        $model = new $config['model'];
        $query = $model->newQuery();

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where('name', 'like', "%{$search}%");
        }

        $query = match ($type) {
            'categories' => $query->with('parent')->withCount('products'),
            'brands' => $query->withCount('products'),
            'units' => $query->withCount('products'),
            'warehouses' => $query->withCount('stocks'),
            'customer-groups' => $query->withCount('customers'),
            'expense-categories' => $query->withCount('expenses'),
            'cash-registers' => $query->withCount('transactions'),
            default => $query,
        };

        $items = $query->latest()->paginate(15)->withQueryString();

        return view('tenant.catalog.index', [
            'type' => $type,
            'config' => $config,
            'items' => $items,
        ]);
    }

    public function create(string $type)
    {
        $this->authorizeType($type);

        return view('tenant.catalog.form', [
            'type' => $type,
            'config' => self::TYPES[$type],
            'item' => null,
            'parents' => $type === 'categories' ? Category::orderBy('name')->get() : collect(),
        ]);
    }

    public function store(Request $request, string $type, ActivityLogger $logger)
    {
        $this->authorizeType($type);
        $tenant = app(TenantManager::class)->tenant();
        $model = self::TYPES[$type]['model'];
        $data = $this->validated($request, $type, $tenant->id);

        if (in_array($type, ['categories', 'brands'], true)) {
            $data['slug'] = $this->uniqueSlug($model, Str::slug($data['name']), $tenant->id);
        }

        if ($type === 'cash-registers') {
            $data['current_balance'] = $data['opening_balance'] ?? 0;
        }

        if ($type === 'warehouses' && $request->boolean('is_default')) {
            Warehouse::where('is_default', true)->update(['is_default' => false]);
        }

        $item = $model::create($data);
        $logger->log($type.'.created', self::TYPES[$type]['singular'].' created', $item);

        return redirect()->route('tenant.catalog.index', $type)->with('success', self::TYPES[$type]['singular'].' created.');
    }

    public function edit(string $type, int $id)
    {
        $this->authorizeType($type);
        $model = self::TYPES[$type]['model'];
        $item = $model::findOrFail($id);

        return view('tenant.catalog.form', [
            'type' => $type,
            'config' => self::TYPES[$type],
            'item' => $item,
            'parents' => $type === 'categories' ? Category::whereKeyNot($id)->orderBy('name')->get() : collect(),
        ]);
    }

    public function update(Request $request, string $type, int $id, ActivityLogger $logger)
    {
        $this->authorizeType($type);
        $tenant = app(TenantManager::class)->tenant();
        $model = self::TYPES[$type]['model'];
        $item = $model::findOrFail($id);
        $data = $this->validated($request, $type, $tenant->id, $id);

        if (in_array($type, ['categories', 'brands'], true)) {
            $data['slug'] = $this->uniqueSlug($model, Str::slug($data['name']), $tenant->id, $id);
        }

        if ($type === 'warehouses' && $request->boolean('is_default') && ! $item->is_default) {
            Warehouse::where('is_default', true)->update(['is_default' => false]);
        }

        $item->update($data);
        $logger->log($type.'.updated', self::TYPES[$type]['singular'].' updated', $item);

        return redirect()->route('tenant.catalog.index', $type)->with('success', self::TYPES[$type]['singular'].' updated.');
    }

    public function destroy(string $type, int $id, ActivityLogger $logger)
    {
        $this->authorizeType($type);
        $model = self::TYPES[$type]['model'];
        $item = $model::findOrFail($id);

        if ($type === 'warehouses' && $item->is_default) {
            return back()->with('error', 'The default warehouse cannot be deleted.');
        }

        $logger->log($type.'.deleted', self::TYPES[$type]['singular'].' deleted', $item);
        $item->delete();

        return back()->with('success', self::TYPES[$type]['singular'].' deleted.');
    }

    protected function authorizeType(string $type): void
    {
        abort_unless(array_key_exists($type, self::TYPES), 404);
        $user = auth()->user();

        $required = match ($type) {
            'expense-categories' => ['expenses.create', 'expenses.update', 'expenses.manage'],
            'cash-registers' => ['finance.manage'],
            'warehouses' => ['catalog.manage', 'inventory.manage'],
            default => ['catalog.manage'],
        };

        if (! $user->hasAnyPermission($required)) {
            abort(403, 'You do not have permission to manage this catalog.');
        }
    }

    protected function validated(Request $request, string $type, int $tenantId, ?int $ignoreId = null): array
    {
        return match ($type) {
            'categories' => $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('tenant_id', $tenantId)->where('id', '!=', $ignoreId ?? 0)],
                'description' => ['nullable', 'string', 'max:1000'],
            ]) + ['status' => $request->boolean('status')],
            'brands' => $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'description' => ['nullable', 'string', 'max:1000'],
            ]) + ['status' => $request->boolean('status')],
            'units' => $request->validate([
                'name' => ['required', 'string', 'max:80'],
                'short_name' => ['required', 'string', 'max:20'],
            ]) + ['status' => $request->boolean('status')],
            'warehouses' => $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'code' => ['nullable', 'string', 'max:30'],
                'phone' => ['nullable', 'string', 'max:40'],
                'address' => ['nullable', 'string', 'max:500'],
            ]) + ['is_default' => $request->boolean('is_default'), 'status' => $request->boolean('status')],
            'customer-groups' => $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            ]),
            'expense-categories' => $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'description' => ['nullable', 'string', 'max:1000'],
            ]) + ['status' => $request->boolean('status')],
            'cash-registers' => $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'opening_balance' => ['nullable', 'numeric', 'min:0'],
            ]) + ['status' => $request->boolean('status')],
            default => [],
        };
    }

    protected function uniqueSlug(string $model, string $base, int $tenantId, ?int $ignoreId = null): string
    {
        $base = $base ?: 'item';
        $slug = $base;
        $i = 2;

        while ($model::withoutGlobalScope('tenant')->where('tenant_id', $tenantId)->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
