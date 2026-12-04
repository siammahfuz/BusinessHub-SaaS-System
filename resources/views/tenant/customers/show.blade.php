@extends('layouts.tenant')

@section('title', $customer->name)
@section('heading', 'Customer')

@section('content')
<x-page-header :title="$customer->name" :subtitle="$customer->company ?? 'Customer profile'">
    <a href="{{ route('tenant.customers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    @permission('customers.update')
        <a href="{{ route('tenant.customers.edit', $customer) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
    @endpermission
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Total sales" :value="format_money($summary['total_sales'])" icon="bi-cash-stack" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Total paid" :value="format_money($summary['total_paid'])" icon="bi-check-circle" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Outstanding due" :value="format_money($summary['due'])" icon="bi-exclamation-circle" color="warning" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Orders" :value="$summary['orders']" icon="bi-receipt" color="info" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Contact details</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <x-avatar :name="$customer->name" size="avatar-xl" />
                    <div>
                        <div class="fw-bold">{{ $customer->name }}</div>
                        <div class="text-muted small">{{ $customer->group?->name ?? 'No group' }}</div>
                    </div>
                </div>
                @foreach ([['Email', $customer->email], ['Phone', $customer->phone], ['Company', $customer->company], ['Address', $customer->address], ['City', $customer->city], ['Country', $customer->country], ['Credit limit', $customer->credit_limit !== null ? format_money($customer->credit_limit) : null]] as [$label, $value])
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">{{ $label }}</span>
                        <span class="small fw-semibold text-end">{{ $value ?: '—' }}</span>
                    </div>
                @endforeach
                @if ($customer->notes)
                    <div class="mt-3 small text-muted">{{ $customer->notes }}</div>
                @endif
            </div>
        </div>

        @permission('sales.payment')
            @if ($summary['due'] > 0)
                <div class="card">
                    <div class="card-header">Record payment</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('tenant.customers.payment', $customer) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Amount</label>
                                <input type="number" step="0.01" min="0.01" max="{{ $summary['due'] }}" name="amount" value="{{ $summary['due'] }}" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Method</label>
                                <select name="method" class="form-select">
                                    @foreach (['cash', 'card', 'bank', 'mobile'] as $method)
                                        <option value="{{ $method }}">{{ ucfirst($method) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reference</label>
                                <input type="text" name="reference" class="form-control">
                            </div>
                            <button class="btn btn-primary w-100">Record payment</button>
                        </form>
                    </div>
                </div>
            @endif
        @endpermission
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Sales history</span>
                <a href="{{ route('tenant.sales.create', ['customer' => $customer->id]) }}" class="small">New sale</a>
            </div>
            @if ($sales->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Invoice</th><th>Date</th><th>Warehouse</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Due</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td><a href="{{ route('tenant.sales.show', $sale) }}" class="fw-semibold">{{ $sale->invoice_no }}</a></td>
                                <td class="small text-muted">{{ format_date($sale->sale_date) }}</td>
                                <td class="small">{{ $sale->warehouse?->name ?? '—' }}</td>
                                <td class="text-end">{{ format_money($sale->total) }}</td>
                                <td class="text-end text-success">{{ format_money($sale->paid) }}</td>
                                <td class="text-end {{ (float) $sale->due > 0 ? 'text-danger' : '' }}">{{ format_money($sale->due) }}</td>
                                <td><span class="badge badge-soft-{{ $sale->statusColor() }}">{{ $sale->paymentLabel() }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-body border-top">{{ $sales->links() }}</div>
            @else
                <x-empty icon="bi-receipt" title="No sales yet" message="Sales made to this customer will appear here." />
            @endif
        </div>
    </div>
</div>
@endsection
