@extends('layouts.admin')

@section('title', 'Subscription #'.$subscription->id)
@section('heading', 'Subscription details')

@section('content')
<x-page-header :title="'Subscription #'.$subscription->id" :subtitle="($subscription->tenant?->name ?? 'Deleted tenant').' · '.($subscription->plan?->name ?? 'No plan')">
    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Subscription</div>
            <div class="card-body">
                <div class="row g-3 small">
                    <div class="col-md-4"><div class="text-muted">Tenant</div><div class="fw-semibold">{{ $subscription->tenant?->name ?? '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Plan</div><div class="fw-semibold">{{ $subscription->plan?->name ?? '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Status</div><span class="badge badge-soft-{{ $subscription->statusColor() }}">{{ ucfirst(str_replace('_', ' ', $subscription->status)) }}</span></div>
                    <div class="col-md-4"><div class="text-muted">Billing cycle</div><div class="fw-semibold text-capitalize">{{ $subscription->billing_cycle }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Amount</div><div class="fw-semibold">{{ format_money($subscription->amount) }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Auto renew</div><div class="fw-semibold {{ $subscription->auto_renew ? 'text-success' : 'text-warning' }}">{{ $subscription->auto_renew ? 'On' : 'Off' }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Starts</div><div class="fw-semibold">{{ format_date($subscription->starts_at) }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Ends</div><div class="fw-semibold">{{ format_date($subscription->ends_at) }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Grace ends</div><div class="fw-semibold">{{ format_date($subscription->grace_ends_at) }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Trial ends</div><div class="fw-semibold">{{ format_date($subscription->trial_ends_at) }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Cancelled</div><div class="fw-semibold">{{ format_date($subscription->cancelled_at) }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Coupon</div><div class="fw-semibold">{{ $subscription->coupon?->code ?? '—' }}</div></div>
                </div>
                @if ($subscription->notes)
                    <div class="alert alert-light border small mt-3 mb-0">{{ $subscription->notes }}</div>
                @endif
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">Invoices</div>
                    <div class="list-group list-group-flush">
                        @forelse ($subscription->invoices as $invoice)
                            <a href="{{ route('admin.invoices.show', $invoice) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">{{ $invoice->number }}</div>
                                    <div class="text-muted" style="font-size:.74rem;">{{ format_date($invoice->issued_at) }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="small fw-semibold">{{ format_money($invoice->total) }}</div>
                                    <span class="badge badge-soft-{{ $invoice->statusColor() }}">{{ ucfirst($invoice->status) }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="list-group-item text-muted small">No invoices.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">Payments</div>
                    <div class="list-group list-group-flush">
                        @forelse ($subscription->payments as $payment)
                            <a href="{{ route('admin.payments.show', $payment) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small text-capitalize">{{ $payment->gateway }}</div>
                                    <div class="text-muted" style="font-size:.74rem;">{{ format_date($payment->created_at) }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="small fw-semibold">{{ format_money($payment->amount) }}</div>
                                    <span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="list-group-item text-muted small">No payments.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Actions</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.subscriptions.extend', $subscription) }}" class="mb-3">
                    @csrf
                    <label class="form-label">Extend subscription</label>
                    <div class="d-flex gap-2">
                        <input type="number" name="days" min="1" max="3650" value="30" class="form-control" required>
                        <button class="btn btn-primary text-nowrap">Add days</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.subscriptions.cancel', $subscription) }}" onsubmit="return confirm('Cancel auto-renewal at period end?');">
                    @csrf
                    <button class="btn btn-outline-danger w-100"><i class="bi bi-x-circle me-1"></i>Cancel renewal</button>
                </form>
            </div>
        </div>
        @if ($subscription->tenant)
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('admin.tenants.show', $subscription->tenant) }}" class="btn btn-outline-secondary w-100"><i class="bi bi-buildings me-1"></i>View tenant</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
