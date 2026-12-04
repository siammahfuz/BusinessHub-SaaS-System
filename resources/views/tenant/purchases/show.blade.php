@extends('layouts.tenant')

@section('title', $purchase->reference_no)
@section('heading', 'Purchase details')

@section('content')
<x-page-header :title="$purchase->reference_no" :subtitle="format_date($purchase->purchase_date).' · '.($purchase->supplier?->name ?? 'No supplier')">
    <a href="{{ route('tenant.purchases.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    @permission('purchases.create')
        @if ($purchase->status !== 'cancelled')
            <a href="{{ route('tenant.purchases.return.form', $purchase) }}" class="btn btn-outline-warning"><i class="bi bi-arrow-return-left me-1"></i>Return</a>
        @endif
    @endpermission
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Purchase total" :value="format_money($purchase->total)" icon="bi-bag-check" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Paid" :value="format_money($purchase->paid)" icon="bi-check-circle" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Balance due" :value="format_money($purchase->due)" icon="bi-exclamation-circle" color="warning" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Status" :value="$purchase->paymentLabel()" icon="bi-info-circle" color="info" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Items received</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit cost</th><th class="text-end">Discount</th><th class="text-end">Tax</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                    @foreach ($purchase->items as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->product_name }}</div>
                                <div class="text-muted small">{{ $item->product?->sku }}</div>
                            </td>
                            <td class="text-end">{{ (float) $item->quantity }}</td>
                            <td class="text-end">{{ format_money($item->unit_cost) }}</td>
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
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Subtotal</span><span>{{ format_money($purchase->subtotal) }}</span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Discount</span><span>-{{ format_money($purchase->discount) }}</span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Tax</span><span>{{ format_money($purchase->tax) }}</span></div>
                        <div class="d-flex justify-content-between py-2 border-top mt-1"><span class="fw-bold">Total</span><span class="fw-bold">{{ format_money($purchase->total) }}</span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Paid</span><span class="text-success">{{ format_money($purchase->paid) }}</span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Due</span><span class="{{ (float) $purchase->due > 0 ? 'text-danger' : '' }}">{{ format_money($purchase->due) }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Payments</div>
            @if ($purchase->payments->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Date</th><th>Method</th><th>Reference</th><th>Recorded by</th><th class="text-end">Amount</th></tr></thead>
                        <tbody>
                        @foreach ($purchase->payments as $payment)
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
                <x-empty icon="bi-credit-card" title="No payments recorded" message="Payments to this supplier will appear here." />
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Purchase information</div>
            <div class="card-body">
                @foreach ([
                    ['Supplier', $purchase->supplier?->name ?? '—'],
                    ['Warehouse', $purchase->warehouse?->name ?? '—'],
                    ['Purchase date', format_date($purchase->purchase_date)],
                    ['Recorded by', $purchase->user?->name ?? '—'],
                    ['Status', ucfirst($purchase->status)],
                ] as [$label, $value])
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">{{ $label }}</span>
                        <span class="small fw-semibold text-end">{{ $value }}</span>
                    </div>
                @endforeach
                @if ($purchase->note)
                    <div class="mt-3 small text-muted">{{ $purchase->note }}</div>
                @endif
            </div>
        </div>

        @permission('purchases.payment')
            @if ((float) $purchase->due > 0 && $purchase->status !== 'cancelled')
                <div class="card mb-3">
                    <div class="card-header">Pay supplier</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('tenant.purchases.payment', $purchase) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Amount</label>
                                <input type="number" step="0.01" min="0.01" max="{{ $purchase->due }}" name="amount" value="{{ $purchase->due }}" class="form-control" required>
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

        @permission('purchases.delete')
            @if ($purchase->status !== 'cancelled')
                <div class="card border-danger-subtle">
                    <div class="card-header text-danger">Cancel purchase</div>
                    <div class="card-body">
                        <p class="small text-muted mb-2">Cancelling reverses received stock and is blocked if payments exist.</p>
                        <form method="POST" action="{{ route('tenant.purchases.destroy', $purchase) }}" onsubmit="return confirm('Cancel this purchase and reverse stock?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger w-100">Cancel purchase</button>
                        </form>
                    </div>
                </div>
            @endif
        @endpermission
    </div>
</div>
@endsection
