<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function summary(Tenant $tenant): array
    {
        $sales = $this->query(Sale::class, $tenant);
        $purchases = $this->query(Purchase::class, $tenant);
        $expenses = $this->query(Expense::class, $tenant);
        $products = $this->query(Product::class, $tenant);
        $customers = $this->query(Customer::class, $tenant);
        $suppliers = $this->query(Supplier::class, $tenant);
        $employees = $this->query(Employee::class, $tenant);
        $warehouses = $this->query(Warehouse::class, $tenant);

        $cogs = (float) SaleItem::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->sum(DB::raw('quantity * unit_cost'));

        $salesTotal = (float) (clone $sales)->sum('total');
        $purchaseTotal = (float) (clone $purchases)->sum('total');
        $expenseTotal = (float) (clone $expenses)->sum('amount');

        $inventoryValue = (float) DB::table('warehouse_stocks')
            ->join('products', 'products.id', '=', 'warehouse_stocks.product_id')
            ->where('warehouse_stocks.tenant_id', $tenant->id)
            ->whereNull('products.deleted_at')
            ->sum(DB::raw('warehouse_stocks.quantity * warehouse_stocks.avg_cost'));

        return [
            'today_sales' => (float) (clone $sales)->whereDate('sale_date', today())->sum('total'),
            'month_sales' => (float) (clone $sales)->whereMonth('sale_date', now()->month)->whereYear('sale_date', now()->year)->sum('total'),
            'year_sales' => (float) (clone $sales)->whereYear('sale_date', now()->year)->sum('total'),
            'total_sales' => round($salesTotal, 2),
            'total_purchases' => round($purchaseTotal, 2),
            'total_expenses' => round($expenseTotal, 2),
            'total_cogs' => round($cogs, 2),
            'gross_profit' => round($salesTotal - $cogs, 2),
            'net_profit' => round($salesTotal - $cogs - $expenseTotal, 2),
            'products' => (clone $products)->count(),
            'customers' => (clone $customers)->count(),
            'suppliers' => (clone $suppliers)->count(),
            'employees' => (clone $employees)->count(),
            'warehouses' => (clone $warehouses)->count(),
            'purchases_count' => (clone $purchases)->count(),
            'inventory_value' => round($inventoryValue, 2),
            'customer_due' => round((float) (clone $sales)->sum('due') + (float) DB::table('customers')->where('tenant_id', $tenant->id)->whereNull('deleted_at')->sum('opening_balance'), 2),
            'supplier_due' => round((float) (clone $purchases)->sum('due') + (float) DB::table('suppliers')->where('tenant_id', $tenant->id)->whereNull('deleted_at')->sum('opening_balance'), 2),
            'low_stock_count' => $this->lowStockQuery($tenant)->count(),
        ];
    }

    public function salesChart(Tenant $tenant, int $days = 14): array
    {
        $from = now()->subDays($days - 1)->startOfDay();
        $rows = Sale::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('sale_date', '>=', $from->toDateString())
            ->selectRaw('DATE(sale_date) as day, SUM(total) as total, COUNT(*) as count')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $values = [];
        $counts = [];

        for ($i = 0; $i < $days; $i++) {
            $day = $from->copy()->addDays($i);
            $labels[] = $day->format('M j');
            $values[] = round((float) ($rows[$day->toDateString()] ?? 0), 2);
            $counts[] = 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function monthlyChart(Tenant $tenant, int $months = 12): array
    {
        $from = now()->subMonths($months - 1)->startOfMonth();
        $sales = Sale::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)
            ->where('sale_date', '>=', $from->toDateString())
            ->selectRaw("DATE_FORMAT(sale_date, '%Y-%m') as ym, SUM(total) as total")
            ->groupBy('ym')->pluck('total', 'ym');
        $expenses = Expense::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)
            ->where('expense_date', '>=', $from->toDateString())
            ->selectRaw("DATE_FORMAT(expense_date, '%Y-%m') as ym, SUM(amount) as total")
            ->groupBy('ym')->pluck('total', 'ym');

        $labels = [];
        $salesValues = [];
        $expenseValues = [];

        for ($i = 0; $i < $months; $i++) {
            $month = $from->copy()->addMonths($i);
            $key = $month->format('Y-m');
            $labels[] = $month->format('M Y');
            $salesValues[] = round((float) ($sales[$key] ?? 0), 2);
            $expenseValues[] = round((float) ($expenses[$key] ?? 0), 2);
        }

        return ['labels' => $labels, 'sales' => $salesValues, 'expenses' => $expenseValues];
    }

    public function topProducts(Tenant $tenant, int $limit = 5)
    {
        return SaleItem::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->whereHas('sale', fn ($q) => $q->where('sale_date', '>=', now()->subDays(30)->toDateString()))
            ->selectRaw('product_name, SUM(quantity) as qty, SUM(total) as revenue')
            ->groupBy('product_name')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->get();
    }

    public function lowStock(Tenant $tenant, int $limit = 6)
    {
        return $this->lowStockQuery($tenant)->limit($limit)->get();
    }

    protected function lowStockQuery(Tenant $tenant)
    {
        return Product::withoutGlobalScope('tenant')
            ->where('products.tenant_id', $tenant->id)
            ->where('products.track_stock', true)
            ->whereNull('products.deleted_at')
            ->withSum('stocks as stock_total', 'quantity')
            ->whereRaw('COALESCE((SELECT SUM(warehouse_stocks.quantity) FROM warehouse_stocks WHERE warehouse_stocks.product_id = products.id), 0) <= products.stock_alert_level');
    }

    protected function query(string $model, Tenant $tenant)
    {
        return $model::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id);
    }

    public function tenantGrowth(): array
    {
        $from = now()->subMonths(11)->startOfMonth();
        $rows = Tenant::withoutGlobalScopes()
            ->where('created_at', '>=', $from)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy('ym')->pluck('total', 'ym');

        $labels = [];
        $values = [];

        for ($i = 0; $i < 12; $i++) {
            $month = $from->copy()->addMonths($i);
            $labels[] = $month->format('M Y');
            $values[] = (int) ($rows[$month->format('Y-m')] ?? 0);
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
