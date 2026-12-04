@extends('layouts.admin')

@section('title', 'Invoices')
@section('heading', 'Invoices')

@section('content')
<x-page-header title="Invoices" subtitle="Subscription invoices issued across the platform" />

<div class="row g-3 mb-3">
    <div class="col-sm-4"><x-stat label="Paid" :value="format_money($summary['paid'])" icon="bi-check-circle" color="success" /></div>
    <div class="col-sm-4"><x-stat label="Outstanding" :value="format_money($summary['unpaid'])" icon="bi-exclamation-circle" color="warning" /></div>
    <div class="col-sm-4"><x-stat label="Total invoices" :value="number_format($summary['count'])" icon="bi-receipt" color="primary" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Invoice number or tenant">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (['unpaid' => 'Unpaid', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($invoices->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Invoice</th><th>Tenant</th><th>Plan</th><th>Issued</th><th>Due</th><th class="text-end">Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($invoices as $invoice)
                    <tr>
                        <td class="fw-semibold">{{ $invoice->number }}</td>
                        <td>
                            @if ($invoice->tenant)
                                <a href="{{ route('admin.tenants.show', $invoice->tenant) }}" class="text-body text-decoration-none">{{ $invoice->tenant->name }}</a>
                            @else
                                <span class="text-muted">Deleted</span>
                            @endif
                        </td>
                        <td class="small">{{ $invoice->subscription?->plan?->name ?? '—' }}</td>
                        <td class="small text-muted">{{ format_date($invoice->issued_at) }}</td>
                        <td class="small text-muted">{{ format_date($invoice->due_at) }}</td>
                        <td class="text-end fw-semibold">{{ format_money($invoice->total) }}</td>
                        <td><span class="badge badge-soft-{{ $invoice->statusColor() }}">{{ ucfirst($invoice->status) }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.invoices.show', $invoice) }}" class="btn btn-sm btn-outline-secondary">View</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $invoices->links() }}</div>
    @else
        <x-empty icon="bi-receipt" title="No invoices found" message="Invoices are generated when tenants subscribe." />
    @endif
</div>
@endsection
