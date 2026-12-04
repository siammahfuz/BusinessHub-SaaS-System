<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $suppliers = Supplier::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%"));
            })
            ->withCount('purchases')
            ->withSum('purchases as total_purchases', 'total')
            ->withSum('purchases as total_due', 'due')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('tenant.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('tenant.suppliers.form', ['supplier' => null]);
    }

    public function store(Request $request, ActivityLogger $logger)
    {
        $supplier = Supplier::create($this->validated($request));
        $logger->log('supplier.created', "Supplier {$supplier->name} created", $supplier);

        return redirect()->route('tenant.suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        $purchases = $supplier->purchases()->latest('purchase_date')->paginate(10);
        $summary = [
            'total_purchases' => (float) $supplier->purchases()->sum('total'),
            'total_paid' => (float) $supplier->purchases()->sum('paid'),
            'due' => $supplier->dueBalance(),
            'orders' => $supplier->purchases()->count(),
        ];

        return view('tenant.suppliers.show', compact('supplier', 'purchases', 'summary'));
    }

    public function edit(Supplier $supplier)
    {
        return view('tenant.suppliers.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier, ActivityLogger $logger)
    {
        $supplier->update($this->validated($request));
        $logger->log('supplier.updated', "Supplier {$supplier->name} updated", $supplier);

        return redirect()->route('tenant.suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier, ActivityLogger $logger)
    {
        if ($supplier->purchases()->exists()) {
            return back()->with('error', 'Suppliers with purchase history cannot be deleted. Mark them inactive instead.');
        }

        $logger->log('supplier.deleted', "Supplier {$supplier->name} deleted", $supplier);
        $supplier->delete();

        return back()->with('success', 'Supplier deleted.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]) + ['status' => $request->boolean('status', true)];
    }
}
