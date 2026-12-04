<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Warehouse;
use App\Services\AccountingService;
use App\Services\ActivityLogger;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::query()
            ->with(['category', 'warehouse'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('reference_no', 'like', "%{$search}%")
                    ->orWhere('note', 'like', "%{$search}%"));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('expense_category_id', $request->integer('category')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('expense_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('expense_date', '<=', $request->date('to')))
            ->latest('expense_date')
            ->paginate(15)
            ->withQueryString();

        $categories = ExpenseCategory::orderBy('name')->get();
        $total = (float) Expense::when($request->filled('from'), fn ($q) => $q->whereDate('expense_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('expense_date', '<=', $request->date('to')))
            ->sum('amount');

        return view('tenant.expenses.index', compact('expenses', 'categories', 'total'));
    }

    public function create()
    {
        return view('tenant.expenses.form', [
            'expense' => null,
            'categories' => ExpenseCategory::orderBy('name')->get(),
            'warehouses' => Warehouse::where('status', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, AccountingService $accounting, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();
        $data = $this->validated($request, $tenant->id);
        $data['reference_no'] = 'EXP-'.now()->format('Ymd').'-'.Str::upper(Str::random(4));
        $data['user_id'] = auth()->id();

        $expense = Expense::create($data);
        $accounting->recordExpense($expense);

        $logger->log('expense.created', "Expense {$expense->reference_no} recorded", $expense);

        return redirect()->route('tenant.expenses.index')->with('success', 'Expense recorded successfully.');
    }

    public function edit(Expense $expense)
    {
        return view('tenant.expenses.form', [
            'expense' => $expense,
            'categories' => ExpenseCategory::orderBy('name')->get(),
            'warehouses' => Warehouse::where('status', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Expense $expense, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();
        $expense->update($this->validated($request, $tenant->id));
        $logger->log('expense.updated', "Expense {$expense->reference_no} updated", $expense);

        return redirect()->route('tenant.expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense, ActivityLogger $logger)
    {
        $logger->log('expense.deleted', "Expense {$expense->reference_no} deleted", $expense);
        $expense->delete();

        return back()->with('success', 'Expense deleted.');
    }

    protected function validated(Request $request, int $tenantId): array
    {
        return $request->validate([
            'expense_category_id' => ['nullable', 'integer', Rule::exists('expense_categories', 'id')->where('tenant_id', $tenantId)],
            'warehouse_id' => ['nullable', 'integer', Rule::exists('warehouses', 'id')->where('tenant_id', $tenantId)],
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
