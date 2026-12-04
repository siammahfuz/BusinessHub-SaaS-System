@extends('layouts.tenant')

@section('title', $sale->invoice_no)
@section('heading', 'Sale details')

@section('content')
<x-page-header :title="$sale->invoice_no" :subtitle="format_date($sale->sale_date).' · '.($sale->customer?->name ?? 'Walk-in customer')">
    <a href="{{ route('tenant.sales.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <a href="{{ route('tenant.sales.invoice', $sale) }}" class="btn btn-outline-primary" target="_blank"><i class="bi bi-printer me-1"></i>Invoice</a>
    @permission('sales.create')
        @if ($sale->status !== 'cancelled')
            <a href="{{ route('tenant.sales.return.form', $sale) }}" class="btn btn-outline-warning"><i class="bi bi-arrow-return-left me-1"></i>Return</a>
        @endif
    @endpermission
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Invoice total" :value="format_money($sale->total)" icon="bi-receipt" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Paid" :value="format_money($sale->paid)" icon="bi-check-circle" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Balance due" :value="format_money($sale->due)" icon="bi-exclamation-circle" color="warning" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Status" :value="$sale->paymentLabel()" icon="bi-info-circle" color="info" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Items</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Price</th><th class="text-end">Discount</th><th class="text-end">Tax</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                    @foreach ($sale->items as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->product_name }}</div>
                                <div class="text-muted small">{{ $item->product?->sku }}</div>
                            </td>
                            <td class="text-end">{{ (float) $item->quantity }}</td>
                            <td class="text-end">{{ format_money($item->unit_price) }}</td>
                            <td class="text-end">{{ format_money($item->discount) }}</td>
                            <td class="text-end">{{ format_money($item->tax_amount) }}</td>
                            <td class="text-end fw-semibold">{{ format_money($item->total) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top">
                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Subtotal</span><span>{{ format_money($sale->subtotal) }}</span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Discount</span><span>-{{ format_money($sale->discount) }}</span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Tax</span><span>{{ format_money($sale->tax) }}</span></div>
                        <div class="d-flex justify-content-between py-2 border-top mt-1"><span class="fw-bold">Total</span><span class="fw-bold">{{ format_money($sale->total) }}</span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Paid</span><span class="text-success">{{ format_money($sale->paid) }}</span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Due</span><span class="{{ (float) $sale->due > 0 ? 'text-danger' : '' }}">{{ format_money($sale->due) }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Payments</div>
            @if ($sale->payments->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Date</th><th>Method</th><th>Reference</th><th>Recorded by</th><th class="text-end">Amount</th></tr></thead>
                        <tbody>
                        @foreach ($sale->payments as $payment)
                            <tr>
                                <td class="small">{{ format_date($payment->paid_at) }}</td>
                                <td class="text-capitalize small">{{ $payment->method }}</td>
                                <td class="small text-muted">{{ $payment->reference ?? '—' }}</td>
                                <td class="small">{{ $payment->user?->name ?? '—' }}</td>
                                <td class="text-end fw-semibold">{{ format_money($payment->amount) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty icon="bi-credit-card" title="No payments recorded" message="Payments against this invoice will appear here." />
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Sale information</div>
            <div class="card-body">
                @foreach ([
                    ['Customer', $sale->customer?->name ?? 'Walk-in customer'],
                    ['Warehouse', $sale->warehouse?->name ?? '—'],
                    ['Sale date', format_date($sale->sale_date)],
                    ['Recorded by', $sale->user?->name ?? '—'],
                    ['Payment method', $sale->payment_method ? ucfirst($sale->payment_method) : '—'],
                ] as [$label, $value])
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">{{ $label }}</span>
                        <span class="small fw-semibold text-end">{{ $value }}</span>
                    </div>
                @endforeach
                @if ($sale->note)
                    <div class="mt-3 small text-muted">{{ $sale->note }}</div>
                @endif
            </div>
        </div>

        @permission('sales.payment')
            @if ((float) $sale->due > 0 && $sale->status !== 'cancelled')
                <div class="card mb-3">
                    <div class="card-header">Record payment</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('tenant.sales.payment', $sale) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Amount</label>
                                <input type="number" step="0.01" min="0.01" max="{{ $sale->due }}" name="amount" value="{{ $sale->due }}" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Method</label>
                                <select name="method" class="form-select">
                                    @foreach (['cash', 'card', 'bank', 'mobile', 'other'] as $method)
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

        @permission('sales.delete')
            @if ($sale->status !== 'cancelled')
                <div class="card border-danger-subtle">
                    <div class="card-header text-danger">Cancel sale</div>
                    <div class="card-body">
                        <p class="small text-muted mb-2">Cancelling restores stock but is blocked if payments have been recorded.</p>
                        <form method="POST" action="{{ route('tenant.sales.destroy', $sale) }}" onsubmit="return confirm('Cancel this sale and restore stock?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger w-100">Cancel sale</button>
                        </form>
                    </div>
                </div>
            @endif
        @endpermission
    </div>
</div>
@endsection
