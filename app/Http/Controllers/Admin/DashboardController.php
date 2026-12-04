<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SupportTicket;
use App\Models\Tenant;
use App\Models\User;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function index(ReportService $reports)
    {
        $tenantCounts = Tenant::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $totalTenants = (int) $tenantCounts->sum();
        $totalUsers = User::whereNotNull('tenant_id')->count();
        $activeSubscriptions = Subscription::whereIn('status', ['active', 'trialing'])->count();
        $mrr = (float) Subscription::where('status', 'active')
            ->selectRaw("SUM(CASE WHEN billing_cycle = 'yearly' THEN amount / 12 ELSE amount END) as mrr")
            ->value('mrr');
        $pendingPayments = Payment::where('status', 'pending')->count();
        $pendingAmount = (float) Payment::where('status', 'pending')->sum('amount');
        $openTickets = SupportTicket::whereIn('status', ['open', 'in_progress'])->count();
        $paidRevenue = (float) Payment::where('status', 'completed')->sum('amount');
        $invoiceDue = (float) Invoice::whereIn('status', ['unpaid', 'overdue'])->sum('total');

        $planDistribution = Plan::withCount(['subscriptions as active_count' => fn ($q) => $q->whereIn('status', ['active', 'trialing'])])
            ->orderBy('sort_order')->get();

        $recentTenants = Tenant::with(['owner', 'activeSubscription.plan'])->latest()->limit(6)->get();
        $recentPayments = Payment::with(['tenant', 'subscription.plan'])->latest()->limit(6)->get();
        $recentTickets = SupportTicket::with(['tenant', 'user'])->latest()->limit(5)->get();
        $growth = $reports->tenantGrowth();

        $trend = Tenant::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('ym')->pluck('total', 'ym');

        return view('admin.dashboard', compact(
            'tenantCounts', 'totalTenants', 'totalUsers', 'activeSubscriptions', 'mrr',
            'pendingPayments', 'pendingAmount', 'openTickets', 'paidRevenue', 'invoiceDue',
            'planDistribution', 'recentTenants', 'recentPayments', 'recentTickets', 'growth'
        ));
    }
}
