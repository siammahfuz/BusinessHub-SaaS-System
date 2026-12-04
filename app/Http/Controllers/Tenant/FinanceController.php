<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\CashRegister;
use App\Models\FinancialTransaction;
use App\Services\AccountingService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(TenantManager $tenants, AccountingService $accounting)
    {
        $tenant = $tenants->tenant();
        $from = now()->startOfMonth()->toDateString();
        $to = now()->toDateString();
        $summary = $accounting->summary($tenant, $from, $to);

        $registers = CashRegister::orderByDesc('status')->orderBy('name')->get();
        $transactions = FinancialTransaction::with('user')->latest('transaction_date')->latest('id')->limit(10)->get();
        $expenseBreakdown = FinancialTransaction::where('type', 'expense')
            ->whereBetween('transaction_date', [$from, $to])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        return view('tenant.finance.index', compact('tenant', 'summary', 'registers', 'transactions', 'expenseBreakdown', 'from', 'to'));
    }

    public function transactions(Request $request)
    {
        $transactions = FinancialTransaction::query()
            ->with('user')
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('transaction_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('transaction_date', '<=', $request->date('to')))
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $totals = [
            'in' => (float) FinancialTransaction::whereIn('type', ['payment_received', 'sale', 'other_income'])
                ->when($request->filled('from'), fn ($q) => $q->whereDate('transaction_date', '>=', $request->date('from')))
                ->when($request->filled('to'), fn ($q) => $q->whereDate('transaction_date', '<=', $request->date('to')))->sum('amount'),
            'out' => (float) FinancialTransaction::whereIn('type', ['payment_made', 'expense', 'purchase', 'other_expense'])
                ->when($request->filled('from'), fn ($q) => $q->whereDate('transaction_date', '>=', $request->date('from')))
                ->when($request->filled('to'), fn ($q) => $q->whereDate('transaction_date', '<=', $request->date('to')))->sum('amount'),
        ];

        $types = FinancialTransaction::query()->distinct()->pluck('type');

        return view('tenant.finance.transactions', compact('transactions', 'totals', 'types'));
    }

    public function profitLoss(Request $request, TenantManager $tenants, AccountingService $accounting)
    {
        $tenant = $tenants->tenant();
        $from = $request->filled('from') ? $request->date('from')->toDateString() : now()->startOfMonth()->toDateString();
        $to = $request->filled('to') ? $request->date('to')->toDateString() : now()->toDateString();
        $summary = $accounting->summary($tenant, $from, $to);

        $expensesByCategory = FinancialTransaction::where('type', 'expense')
            ->whereBetween('transaction_date', [$from, $to])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return view('tenant.finance.profit-loss', compact('summary', 'from', 'to', 'expensesByCategory'));
    }

    public function cashFlow(Request $request)
    {
        $from = $request->filled('from') ? $request->date('from')->toDateString() : now()->startOfMonth()->toDateString();
        $to = $request->filled('to') ? $request->date('to')->toDateString() : now()->toDateString();

        $rows = FinancialTransaction::whereBetween('transaction_date', [$from, $to])
            ->selectRaw("transaction_date, SUM(CASE WHEN type IN ('payment_received','sale','other_income') THEN amount ELSE 0 END) as cash_in, SUM(CASE WHEN type IN ('payment_made','expense','purchase','other_expense') THEN amount ELSE 0 END) as cash_out")
            ->groupBy('transaction_date')
            ->orderBy('transaction_date')
            ->get();

        $totalIn = (float) $rows->sum('cash_in');
        $totalOut = (float) $rows->sum('cash_out');

        return view('tenant.finance.cash-flow', compact('rows', 'from', 'to', 'totalIn', 'totalOut'));
    }
}
