<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\WarehouseStock;
use App\Services\ReportService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(TenantManager $tenants, ReportService $reports)
    {
        $tenant = $tenants->tenant();
        $summary = $reports->summary($tenant);
        $monthly = $reports->monthlyChart($tenant);
        $topProducts = $reports->topProducts($tenant, 8);
        $lowStock = $reports->lowStock($tenant, 8);

        return view('tenant.reports.index', compact('summary', 'monthly', 'topProducts', 'lowStock'));
    }

    public function show(Request $request, string $type, TenantManager $tenants, ReportService $reports)
    {
        abort_unless(in_array($type, ['sales', 'purchases', 'profit', 'inventory', 'dues'], true), 404);

        $tenant = $tenants->tenant();
        $from = $request->filled('from') ? $request->date('from') : now()->startOfMonth();
        $to = $request->filled('to') ? $request->date('to') : now();

        $data = match ($type) {
            'sales' => [
                'rows' => Sale::with(['customer', 'warehouse'])
                    ->whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])
                    ->latest('sale_date')->paginate(25)->withQueryString(),
                'total' => (float) Sale::whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])->sum('total'),
                'paid' => (float) Sale::whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])->sum('paid'),
                'due' => (float) Sale::whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])->sum('due'),
                'count' => Sale::whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])->count(),
            ],
            'purchases' => [
                'rows' => Purchase::with(['supplier', 'warehouse'])
                    ->whereBetween('purchase_date', [$from->toDateString(), $to->toDateString()])
                    ->latest('purchase_date')->paginate(25)->withQueryString(),
                'total' => (float) Purchase::whereBetween('purchase_date', [$from->toDateString(), $to->toDateString()])->sum('total'),
                'paid' => (float) Purchase::whereBetween('purchase_date', [$from->toDateString(), $to->toDateString()])->sum('paid'),
                'due' => (float) Purchase::whereBetween('purchase_date', [$from->toDateString(), $to->toDateString()])->sum('due'),
                'count' => Purchase::whereBetween('purchase_date', [$from->toDateString(), $to->toDateString()])->count(),
            ],
            'profit' => [
                'summary' => $reports->summary($tenant),
                'monthly' => $reports->monthlyChart($tenant),
            ],
            'inventory' => [
                'rows' => WarehouseStock::with(['product', 'warehouse'])
                    ->when($request->filled('warehouse'), fn ($q) => $q->where('warehouse_id', $request->integer('warehouse')))
                    ->orderByDesc('quantity')->paginate(30)->withQueryString(),
                'units' => (float) WarehouseStock::sum('quantity'),
                'value' => (float) WarehouseStock::sum(DB::raw('quantity * avg_cost')),
            ],
            'dues' => [
                'customers' => Customer::withSum('sales as total_due', 'due')
                    ->orderByDesc('total_due')->limit(50)->get(),
                'suppliers' => Supplier::withSum('purchases as total_due', 'due')
                    ->orderByDesc('total_due')->limit(50)->get(),
            ],
        };

        return view('tenant.reports.show', compact('type', 'from', 'to', 'data'));
    }

    public function export(Request $request, string $type, TenantManager $tenants): StreamedResponse
    {
        abort_unless(in_array($type, ['sales', 'purchases', 'inventory', 'dues'], true), 404);

        $tenant = $tenants->tenant();
        $from = $request->filled('from') ? $request->date('from') : now()->startOfMonth();
        $to = $request->filled('to') ? $request->date('to') : now();

        return response()->streamDownload(function () use ($type, $from, $to) {
            $out = fopen('php://output', 'w');

            if ($type === 'sales') {
                fputcsv($out, ['Invoice', 'Date', 'Customer', 'Warehouse', 'Subtotal', 'Discount', 'Tax', 'Total', 'Paid', 'Due']);
                Sale::with(['customer', 'warehouse'])->whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])
                    ->orderBy('sale_date')->chunk(200, function ($sales) use ($out) {
                        foreach ($sales as $sale) {
                            fputcsv($out, [$sale->invoice_no, $sale->sale_date?->toDateString(), $sale->customer?->name, $sale->warehouse?->name, $sale->subtotal, $sale->discount, $sale->tax, $sale->total, $sale->paid, $sale->due]);
                        }
                    });
            } elseif ($type === 'purchases') {
                fputcsv($out, ['Reference', 'Date', 'Supplier', 'Warehouse', 'Subtotal', 'Discount', 'Tax', 'Total', 'Paid', 'Due']);
                Purchase::with(['supplier', 'warehouse'])->whereBetween('purchase_date', [$from->toDateString(), $to->toDateString()])
                    ->orderBy('purchase_date')->chunk(200, function ($purchases) use ($out) {
                        foreach ($purchases as $purchase) {
                            fputcsv($out, [$purchase->reference_no, $purchase->purchase_date?->toDateString(), $purchase->supplier?->name, $purchase->warehouse?->name, $purchase->subtotal, $purchase->discount, $purchase->tax, $purchase->total, $purchase->paid, $purchase->due]);
                        }
                    });
            } elseif ($type === 'inventory') {
                fputcsv($out, ['Product', 'SKU', 'Warehouse', 'Quantity', 'Average Cost', 'Stock Value']);
                WarehouseStock::with(['product', 'warehouse'])->chunk(200, function ($stocks) use ($out) {
                    foreach ($stocks as $stock) {
                        fputcsv($out, [$stock->product?->name, $stock->product?->sku, $stock->warehouse?->name, $stock->quantity, $stock->avg_cost, round((float) $stock->quantity * (float) $stock->avg_cost, 2)]);
                    }
                });
            } else {
                fputcsv($out, ['Type', 'Name', 'Email', 'Phone', 'Outstanding Due']);
                foreach (Customer::withSum('sales as total_due', 'due')->orderByDesc('total_due')->get() as $customer) {
                    fputcsv($out, ['Customer', $customer->name, $customer->email, $customer->phone, round((float) $customer->opening_balance + (float) $customer->total_due, 2)]);
                }
                foreach (Supplier::withSum('purchases as total_due', 'due')->orderByDesc('total_due')->get() as $supplier) {
                    fputcsv($out, ['Supplier', $supplier->name, $supplier->email, $supplier->phone, round((float) $supplier->opening_balance + (float) $supplier->total_due, 2)]);
                }
            }

            fclose($out);
        }, $type.'-report-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
