<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\PlanLimitService;
use App\Services\ReportService;
use App\Support\Tenancy\TenantManager;

class DashboardController extends Controller
{
    public function index(TenantManager $tenants, ReportService $reports, PlanLimitService $limits)
    {
        $tenant = $tenants->tenant();
        $summary = $reports->summary($tenant);
        $salesChart = $reports->salesChart($tenant, 14);
        $monthly = $reports->monthlyChart($tenant);
        $topProducts = $reports->topProducts($tenant);
        $lowStock = $reports->lowStock($tenant);

        $recentSales = $tenant->sales()->with('customer')->latest()->limit(6)->get();
        $recentPurchases = $tenant->purchases()->with('supplier')->latest()->limit(5)->get();
        $recentActivity = AuditLog::where('tenant_id', $tenant->id)->with('user')->latest()->limit(8)->get();

        $subscription = $tenant->activeSubscription ?? $tenant->currentSubscription;
        $usage = $limits->usage($tenant);

        return view('tenant.dashboard', compact(
            'tenant', 'summary', 'salesChart', 'monthly', 'topProducts', 'lowStock',
            'recentSales', 'recentPurchases', 'recentActivity', 'subscription', 'usage'
        ));
    }
}
