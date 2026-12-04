@extends('layouts.admin')

@section('title', 'Payments')
@section('heading', 'Payments')

@section('content')
<x-page-header title="Payments" subtitle="All subscription payments across the platform" />

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Completed revenue" :value="format_money($summary['completed'])" icon="bi-check-circle" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Pending approval" :value="format_money($summary['pending'])" icon="bi-hourglass-split" color="warning" :meta="$summary['pending_count'].' payment(s)'" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Failed / rejected" :value="number_format($summary['failed'])" icon="bi-x-circle" color="danger" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Gateways" :value="count($gateways)" icon="bi-credit-card-2-front" color="info" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Reference, transaction or tenant">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (['pending' => 'Pending', 'completed' => 'Completed', 'failed' => 'Failed', 'rejected' => 'Rejected', 'refunded' => 'Refunded'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Gateway</label>
                <select name="gateway" class="form-select">
                    <option value="">All gateways</option>
                    @foreach ($gateways as $gateway)
                        <option value="{{ $gateway }}" @selected(request('gateway') === $gateway)>{{ ucfirst($gateway) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($payments->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Tenant</th><th>Gateway</th><th>Reference</th><th>Plan</th><th class="text-end">Amount</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($payments as $payment)
                    <tr>
                        <td>
                            @if ($payment->tenant)
                                <a href="{{ route('admin.tenants.show', $payment->tenant) }}" class="fw-semibold text-body text-decoration-none">{{ $payment->tenant->name }}</a>
                            @else
                                <span class="text-muted">Deleted tenant</span>
                            @endif
                        </td>
                        <td class="small text-capitalize">{{ $payment->gateway }}</td>
                        <td class="small text-muted">{{ $payment->transaction_id ?? $payment->gateway_reference }}</td>
                        <td class="small">{{ $payment->subscription?->plan?->name ?? '—' }}</td>
                        <td class="text-end fw-semibold">{{ format_money($payment->amount) }}</td>
                        <td><span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span></td>
                        <td class="small text-muted">{{ format_date($payment->created_at) }}</td>
                        <td class="text-end"><a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-secondary">View</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $payments->links() }}</div>
    @else
        <x-empty icon="bi-credit-card" title="No payments found" message="Try adjusting the filters." />
    @endif
</div>
@endsection
