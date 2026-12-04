@extends('layouts.admin')

@section('title', 'Invoice '.$invoice->number)
@section('heading', 'Invoice details')

@section('content')
<x-page-header :title="'Invoice '.$invoice->number" :subtitle="($invoice->tenant?->name ?? 'Deleted tenant').' · '.format_money($invoice->total)">
    <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <div class="fw-bold fs-5">{{ platform_name() }}</div>
                        <div class="text-muted small">Subscription billing</div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold fs-5">{{ $invoice->number }}</div>
                        <span class="badge badge-soft-{{ $invoice->statusColor() }}">{{ ucfirst($invoice->status) }}</span>
                    </div>
                </div>

                <div class="row g-3 mb-4 small">
                    <div class="col-md-4"><div class="text-muted">Billed to</div><div class="fw-semibold">{{ $invoice->tenant?->name ?? '—' }}</div><div class="text-muted">{{ $invoice->tenant?->email }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Issued</div><div class="fw-semibold">{{ format_date($invoice->issued_at) }}</div><div class="text-muted">Due {{ format_date($invoice->due_at) }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Paid at</div><div class="fw-semibold">{{ format_date($invoice->paid_at) }}</div></div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Description</th><th class="text-end">Amount</th></tr></thead>
                        <tbody>
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $invoice->subscription?->plan?->name ?? 'Subscription' }} plan</div>
                                <div class="small text-muted text-capitalize">{{ $invoice->subscription?->billing_cycle ?? 'monthly' }} billing</div>
                            </td>
                            <td class="text-end">{{ format_money($invoice->subtotal) }}</td>
                        </tr>
                        @if ((float) $invoice->discount > 0)
                            <tr><td class="text-muted">Discount</td><td class="text-end text-muted">-{{ format_money($invoice->discount) }}</td></tr>
                        @endif
                        @if ((float) $invoice->tax > 0)
                            <tr><td class="text-muted">Tax</td><td class="text-end">{{ format_money($invoice->tax) }}</td></tr>
                        @endif
                        <tr class="table-light"><td class="fw-bold">Total</td><td class="text-end fw-bold">{{ format_money($invoice->total) }}</td></tr>
                        </tbody>
                    </table>
                </div>
                @if ($invoice->notes)
                    <div class="small text-muted mt-2">{{ $invoice->notes }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Tenant</div>
            <div class="card-body">
                @if ($invoice->tenant)
                    <a href="{{ route('admin.tenants.show', $invoice->tenant) }}" class="btn btn-outline-secondary w-100"><i class="bi bi-buildings me-1"></i>{{ $invoice->tenant->name }}</a>
                @else
                    <p class="text-muted small mb-0">Tenant has been deleted.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Payments</div>
            <div class="list-group list-group-flush">
                @forelse ($invoice->payments as $payment)
                    <a href="{{ route('admin.payments.show', $payment) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small text-capitalize">{{ $payment->gateway }}</div>
                                <div class="text-muted" style="font-size:.74rem;">{{ format_date($payment->created_at) }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small fw-semibold">{{ format_money($payment->amount) }}</div>
                                <span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="list-group-item text-muted small">No payments recorded.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
