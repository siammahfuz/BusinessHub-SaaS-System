@extends('layouts.tenant')

@section('title', 'Sales')
@section('heading', 'Sales')

@section('content')
<x-page-header title="Sales" :subtitle="'Invoices, payments and customer dues'">
    @permission('sales.create')
        <a href="{{ route('tenant.pos') }}" class="btn btn-outline-primary"><i class="bi bi-basket me-1"></i>POS</a>
        <a href="{{ route('tenant.sales.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New sale</a>
    @endpermission
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6"><x-stat label="Sales in range" :value="format_money($totals['total'])" icon="bi-cash-stack" color="primary" /></div>
    <div class="col-sm-6"><x-stat label="Outstanding due" :value="format_money($totals['due'])" icon="bi-exclamation-circle" color="warning" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Invoice or customer">
            </div>
            <div class="col-md-3">
                <label class="form-label">Customer</label>
                <select name="customer" class="form-select">
                    <option value="">All customers</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(request('customer') == $customer->id)>{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    @foreach (['paid' => 'Paid', 'partial' => 'Partial', 'unpaid' => 'Unpaid'] as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-md-1">
                <label class="form-label">To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($sales->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Invoice</th><th>Customer</th><th>Date</th><th>Warehouse</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Due</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($sales as $sale)
                    <tr>
                        <td><a href="{{ route('tenant.sales.show', $sale) }}" class="fw-semibold">{{ $sale->invoice_no }}</a></td>
                        <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                        <td class="small text-muted">{{ format_date($sale->sale_date) }}</td>
                        <td class="small">{{ $sale->warehouse?->name ?? '—' }}</td>
                        <td class="text-end fw-semibold">{{ format_money($sale->total) }}</td>
                        <td class="text-end text-success">{{ format_money($sale->paid) }}</td>
                        <td class="text-end {{ (float) $sale->due > 0 ? 'text-danger' : 'text-muted' }}">{{ format_money($sale->due) }}</td>
                        <td><span class="badge badge-soft-{{ $sale->statusColor() }}">{{ $sale->paymentLabel() }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tenant.sales.show', $sale) }}" class="btn btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('tenant.sales.invoice', $sale) }}" class="btn btn-outline-primary" title="Invoice" target="_blank"><i class="bi bi-printer"></i></a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $sales->links() }}</div>
    @else
        <x-empty icon="bi-receipt" title="No sales found" message="Record a sale or adjust your filters to see results.">
            @permission('sales.create')
                <a href="{{ route('tenant.sales.create') }}" class="btn btn-primary btn-sm">New sale</a>
            @endpermission
        </x-empty>
    @endif
</div>
@endsection
