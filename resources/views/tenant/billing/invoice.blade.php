@extends('layouts.billing')

@section('title', $invoice->number)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Invoice {{ $invoice->number }}</h1>
        <p class="text-muted mb-0">Issued {{ format_date($invoice->issued_at) }}</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="{{ route('tenant.billing.invoices') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Invoices</a>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="fw-bold fs-5">{{ platform_name() }}</div>
                <div class="text-muted small">Subscription billing</div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="fw-semibold">Billed to</div>
                <div class="small">{{ $tenant->name }}</div>
                <div class="small text-muted">{{ $tenant->email }}</div>
                @if ($tenant->address)<div class="small text-muted">{{ $tenant->address }}</div>@endif
            </div>
        </div>

        <div class="row g-3 mb-4 small">
            <div class="col-md-3"><div class="text-muted">Invoice number</div><div class="fw-semibold">{{ $invoice->number }}</div></div>
            <div class="col-md-3"><div class="text-muted">Issued</div><div class="fw-semibold">{{ format_date($invoice->issued_at) }}</div></div>
            <div class="col-md-3"><div class="text-muted">Due</div><div class="fw-semibold">{{ format_date($invoice->due_at) }}</div></div>
            <div class="col-md-3"><div class="text-muted">Status</div><span class="badge badge-soft-{{ $invoice->statusColor() }}">{{ ucfirst($invoice->status) }}</span></div>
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
            <div class="small text-muted mt-3">{{ $invoice->notes }}</div>
        @endif

        <div class="mt-4">
            <div class="fw-semibold mb-2">Payments</div>
            @if ($invoice->payments->count())
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Date</th><th>Gateway</th><th>Reference</th><th>Status</th><th class="text-end">Amount</th></tr></thead>
                        <tbody>
                        @foreach ($invoice->payments as $payment)
                            <tr>
                                <td class="small">{{ format_date($payment->paid_at ?? $payment->created_at) }}</td>
                                <td class="small text-capitalize">{{ $payment->gateway }}</td>
                                <td class="small text-muted">{{ $payment->transaction_id ?? $payment->gateway_reference }}</td>
                                <td><span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span></td>
                                <td class="text-end">{{ format_money($payment->amount) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted small mb-0">No payments recorded for this invoice yet.</p>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
@media print {
    .topbar, .btn { display: none !important; }
    .card { border: 0 !important; box-shadow: none !important; }
}
</style>
@endpush
@endsection
