@extends('layouts.tenant')

@section('title', $supplier->name)
@section('heading', 'Supplier')

@section('content')
<x-page-header :title="$supplier->name" :subtitle="$supplier->company ?? 'Supplier profile'">
    <a href="{{ route('tenant.suppliers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    @permission('suppliers.update')
        <a href="{{ route('tenant.suppliers.edit', $supplier) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
    @endpermission
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Total purchases" :value="format_money($summary['total_purchases'])" icon="bi-bag-check" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Total paid" :value="format_money($summary['total_paid'])" icon="bi-check-circle" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Outstanding due" :value="format_money($summary['due'])" icon="bi-exclamation-circle" color="warning" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Orders" :value="$summary['orders']" icon="bi-receipt" color="info" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Contact details</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <x-avatar :name="$supplier->name" size="avatar-xl" />
                    <div>
                        <div class="fw-bold">{{ $supplier->name }}</div>
                        <div class="text-muted small">{{ $supplier->company ?? 'No company' }}</div>
                    </div>
                </div>
                @foreach ([['Email', $supplier->email], ['Phone', $supplier->phone], ['Company', $supplier->company], ['Address', $supplier->address], ['City', $supplier->city], ['Country', $supplier->country], ['Opening balance', format_money($supplier->opening_balance)]] as [$label, $value])
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">{{ $label }}</span>
                        <span class="small fw-semibold text-end">{{ $value ?: '—' }}</span>
                    </div>
                @endforeach
                @if ($supplier->notes)
                    <div class="mt-3 small text-muted">{{ $supplier->notes }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Purchase history</span>
                <a href="{{ route('tenant.purchases.create') }}" class="small">New purchase</a>
            </div>
            @if ($purchases->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Reference</th><th>Date</th><th>Warehouse</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Due</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach ($purchases as $purchase)
                            <tr>
                                <td><a href="{{ route('tenant.purchases.show', $purchase) }}" class="fw-semibold">{{ $purchase->reference_no }}</a></td>
                                <td class="small text-muted">{{ format_date($purchase->purchase_date) }}</td>
                                <td class="small">{{ $purchase->warehouse?->name ?? '—' }}</td>
                                <td class="text-end">{{ format_money($purchase->total) }}</td>
                                <td class="text-end text-success">{{ format_money($purchase->paid) }}</td>
                                <td class="text-end {{ (float) $purchase->due > 0 ? 'text-danger' : '' }}">{{ format_money($purchase->due) }}</td>
                                <td><span class="badge badge-soft-{{ $purchase->statusColor() }}">{{ $purchase->paymentLabel() }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-body border-top">{{ $purchases->links() }}</div>
            @else
                <x-empty icon="bi-bag" title="No purchases yet" message="Purchases from this supplier will appear here." />
            @endif
        </div>
    </div>
</div>
@endsection
