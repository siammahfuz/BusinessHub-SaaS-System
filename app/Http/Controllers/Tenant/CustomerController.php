<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\SalePayment;
use App\Services\AccountingService;
use App\Services\ActivityLogger;
use App\Services\PlanLimitService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%"));
            })
            ->when($request->filled('group'), fn ($q) => $q->where('customer_group_id', $request->integer('group')))
            ->withCount('sales')
            ->withSum('sales as total_sales', 'total')
            ->withSum('sales as total_due', 'due')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $groups = CustomerGroup::orderBy('name')->get();

        return view('tenant.customers.index', compact('customers', 'groups'));
    }

    public function create()
    {
        return view('tenant.customers.form', [
            'customer' => null,
            'groups' => CustomerGroup::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, PlanLimitService $limits, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();
        $limits->ensureCanAdd($tenant, 'customers');

        $customer = Customer::create($this->validated($request, $tenant->id));
        $logger->log('customer.created', "Customer {$customer->name} created", $customer);

        return redirect()->route('tenant.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['group']);
        $sales = $customer->sales()->with('warehouse')->latest('sale_date')->paginate(10);
        $summary = [
            'total_sales' => (float) $customer->sales()->sum('total'),
            'total_paid' => (float) $customer->sales()->sum('paid'),
            'due' => $customer->dueBalance(),
            'orders' => $customer->sales()->count(),
        ];

        return view('tenant.customers.show', compact('customer', 'sales', 'summary'));
    }

    public function edit(Customer $customer)
    {
        return view('tenant.customers.form', [
            'customer' => $customer,
            'groups' => CustomerGroup::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Customer $customer, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();
        $customer->update($this->validated($request, $tenant->id, $customer->id));
        $logger->log('customer.updated', "Customer {$customer->name} updated", $customer);

        return redirect()->route('tenant.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer, ActivityLogger $logger)
    {
        if ($customer->sales()->exists()) {
            return back()->with('error', 'Customers with sales history cannot be deleted. Mark them inactive instead.');
        }

        $logger->log('customer.deleted', "Customer {$customer->name} deleted", $customer);
        $customer->delete();

        return back()->with('success', 'Customer deleted.');
    }

    public function payment(Request $request, Customer $customer, AccountingService $accounting, ActivityLogger $logger)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', 'string', 'max:30'],
            'reference' => ['nullable', 'string', 'max:80'],
        ]);

        $remaining = (float) $data['amount'];
        $applied = 0.0;

        DB::transaction(function () use ($customer, $data, &$remaining, &$applied, $accounting) {
            $sales = $customer->sales()->where('due', '>', 0)->orderBy('sale_date')->lockForUpdate()->get();

            foreach ($sales as $sale) {
                if ($remaining <= 0) {
                    break;
                }

                $amount = min($remaining, (float) $sale->due);
                $payment = SalePayment::create([
                    'sale_id' => $sale->id,
                    'user_id' => auth()->id(),
                    'amount' => $amount,
                    'method' => $data['method'],
                    'reference' => $data['reference'] ?? null,
                    'paid_at' => now(),
                ]);

                $sale->update([
                    'paid' => round((float) $sale->paid + $amount, 2),
                    'due' => round((float) $sale->due - $amount, 2),
                ]);

                $accounting->recordSalePayment($payment);
                $remaining = round($remaining - $amount, 2);
                $applied = round($applied + $amount, 2);
            }

            if ($applied <= 0) {
                throw new \RuntimeException('This customer has no outstanding balance.');
            }
        });

        $logger->log('customer.payment', "Recorded payment of {$applied} for {$customer->name}", $customer);

        return back()->with('success', 'Payment of '.format_money($applied).' recorded.');
    }

    protected function validated(Request $request, int $tenantId, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'customer_group_id' => ['nullable', 'integer', Rule::exists('customer_groups', 'id')->where('tenant_id', $tenantId)],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]) + ['status' => $request->boolean('status', true)];
    }
}
