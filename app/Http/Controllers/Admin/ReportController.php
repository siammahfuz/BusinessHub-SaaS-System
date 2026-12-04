<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reports)
    {
        $from = $request->filled('from') ? $request->date('from')->startOfDay() : now()->subMonths(11)->startOfMonth();
        $to = $request->filled('to') ? $request->date('to')->endOfDay() : now()->endOfDay();

        $revenueByMonth = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') as ym, SUM(amount) as total")
            ->groupBy('ym')->pluck('total', 'ym');

        $signupsByMonth = Tenant::withoutGlobalScopes()
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy('ym')->pluck('total', 'ym');

        $months = [];
        $revenue = [];
        $signups = [];
        $cursor = $from->copy()->startOfMonth();

        while ($cursor->lte($to)) {
            $key = $cursor->format('Y-m');
            $months[] = $cursor->format('M Y');
            $revenue[] = round((float) ($revenueByMonth[$key] ?? 0), 2);
            $signups[] = (int) ($signupsByMonth[$key] ?? 0);
            $cursor->addMonth();
        }

        $planBreakdown = Plan::withCount(['subscriptions as active_count' => fn ($q) => $q->whereIn('status', ['active', 'trialing'])])
            ->withSum(['subscriptions as mrr' => fn ($q) => $q->where('status', 'active')], 'amount')
            ->orderBy('sort_order')->get();

        $summary = [
            'tenants' => Tenant::count(),
            'active_tenants' => Tenant::whereIn('status', ['active', 'trial'])->count(),
            'suspended_tenants' => Tenant::where('status', 'suspended')->count(),
            'users' => User::whereNotNull('tenant_id')->count(),
            'active_subscriptions' => Subscription::whereIn('status', ['active', 'trialing'])->count(),
            'revenue' => (float) Payment::where('status', 'completed')->whereBetween('paid_at', [$from, $to])->sum('amount'),
            'lifetime_revenue' => (float) Payment::where('status', 'completed')->sum('amount'),
            'outstanding' => (float) Invoice::whereIn('status', ['unpaid', 'overdue'])->sum('total'),
            'churn' => Subscription::whereIn('status', ['cancelled', 'expired'])->count(),
        ];

        $topTenants = Tenant::withSum('payments as revenue', 'amount')
            ->withCount('users')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact(
            'months', 'revenue', 'signups', 'planBreakdown', 'summary', 'topTenants', 'from', 'to'
        ));
    }
}
