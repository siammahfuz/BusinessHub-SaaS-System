<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::query()
            ->with(['tenant', 'subscription.plan'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('number', 'like', "%{$search}%")
                    ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%")));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('issued_at')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'paid' => (float) Invoice::where('status', 'paid')->sum('total'),
            'unpaid' => (float) Invoice::whereIn('status', ['unpaid', 'overdue'])->sum('total'),
            'count' => Invoice::count(),
        ];

        return view('admin.invoices.index', compact('invoices', 'summary'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['tenant', 'subscription.plan', 'payments']);

        return view('admin.invoices.show', compact('invoice'));
    }
}
