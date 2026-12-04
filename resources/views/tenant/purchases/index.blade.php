@extends('layouts.tenant')

@section('title', 'Purchases')
@section('heading', 'Purchases')

@section('content')
<x-page-header title="Purchases" subtitle="Supplier orders, stock receipts and payables">
    @permission('purchases.create')
        <a href="{{ route('tenant.purchases.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New purchase</a>
    @endpermission
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Reference or supplier">
            </div>
            <div class="col-md-3">
                <label class="form-label">Supplier</label>
                <select name="supplier" class="form-select">
                    <option value="">All suppliers</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(request('supplier') == $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-md-2">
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
    @if ($purchases->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Reference</th><th>Supplier</th><th>Date</th><th>Warehouse</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Due</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($purchases as $purchase)
                    <tr>
                        <td><a href="{{ route('tenant.purchases.show', $purchase) }}" class="fw-semibold">{{ $purchase->reference_no }}</a></td>
                        <td>{{ $purchase->supplier?->name ?? '—' }}</td>
                        <td class="small text-muted">{{ format_date($purchase->purchase_date) }}</td>
                        <td class="small">{{ $purchase->warehouse?->name ?? '—' }}</td>
                        <td class="text-end fw-semibold">{{ format_money($purchase->total) }}</td>
                        <td class="text-end text-success">{{ format_money($purchase->paid) }}</td>
                        <td class="text-end {{ (float) $purchase->due > 0 ? 'text-danger' : 'text-muted' }}">{{ format_money($purchase->due) }}</td>
                        <td><span class="badge badge-soft-{{ $purchase->statusColor() }}">{{ $purchase->paymentLabel() }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tenant.purchases.show', $purchase) }}" class="btn btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                                @permission('purchases.create')
                                    <a href="{{ route('tenant.purchases.return.form', $purchase) }}" class="btn btn-outline-warning" title="Return"><i class="bi bi-arrow-return-left"></i></a>
                                @endpermission
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $purchases->links() }}</div>
    @else
        <x-empty icon="bi-bag-check" title="No purchases found" message="Record a supplier purchase to add stock and track payables.">
            @permission('purchases.create')
                <a href="{{ route('tenant.purchases.create') }}" class="btn btn-primary btn-sm">New purchase</a>
            @endpermission
        </x-empty>
    @endif
</div>
@endsection
