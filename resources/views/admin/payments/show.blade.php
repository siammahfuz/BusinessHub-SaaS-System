@extends('layouts.admin')

@section('title', 'Payment #'.$payment->id)
@section('heading', 'Payment details')

@section('content')
<x-page-header :title="'Payment #'.$payment->id" :subtitle="($payment->tenant?->name ?? 'Deleted tenant').' · '.format_money($payment->amount)">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Payment information</span>
                <span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 small">
                    <div class="col-md-4"><div class="text-muted">Tenant</div><div class="fw-semibold">{{ $payment->tenant?->name ?? '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Gateway</div><div class="fw-semibold text-capitalize">{{ $payment->gateway }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Amount</div><div class="fw-semibold">{{ format_money($payment->amount) }} {{ $payment->currency }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Gateway reference</div><div class="fw-semibold text-break">{{ $payment->gateway_reference ?? '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Transaction ID</div><div class="fw-semibold text-break">{{ $payment->transaction_id ?? '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Paid at</div><div class="fw-semibold">{{ format_date($payment->paid_at) }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Plan</div><div class="fw-semibold">{{ $payment->subscription?->plan?->name ?? '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted">Invoice</div><div class="fw-semibold">
                        @if ($payment->invoice)<a href="{{ route('admin.invoices.show', $payment->invoice) }}">{{ $payment->invoice->number }}</a>@else—@endif
                    </div></div>
                    <div class="col-md-4"><div class="text-muted">Approved by</div><div class="fw-semibold">{{ $payment->approver?->name ?? '—' }}</div></div>
                </div>
                @if ($payment->failure_reason)
                    <div class="alert alert-danger small mt-3 mb-0"><i class="bi bi-exclamation-triangle me-1"></i>{{ $payment->failure_reason }}</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Gateway payload</div>
            <div class="card-body">
                @if (! empty($payment->payload))
                    <pre class="small bg-body-tertiary p-3 rounded mb-0" style="max-height:320px;overflow:auto;">{{ json_encode($payment->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                @else
                    <p class="text-muted small mb-0">No gateway payload recorded.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Actions</div>
            <div class="card-body">
                @if ($payment->status === 'pending')
                    <div class="alert alert-warning small">
                        Only approve after confirming the funds were received in the platform account.
                    </div>
                    <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" class="mb-3" onsubmit="return confirm('Approve this payment and activate the subscription?');">
                        @csrf
                        <button class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Approve payment</button>
                    </form>
                    <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                        @csrf
                        <div class="mb-2">
                            <input type="text" name="reason" class="form-control form-control-sm" placeholder="Reason for rejection" required>
                        </div>
                        <button class="btn btn-outline-danger w-100"><i class="bi bi-x-circle me-1"></i>Reject payment</button>
                    </form>
                @elseif ($payment->status === 'completed')
                    <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" onsubmit="return confirm('Mark this payment as refunded? Process the actual refund in your gateway dashboard.');">
                        @csrf
                        <button class="btn btn-outline-warning w-100"><i class="bi bi-arrow-counterclockwise me-1"></i>Mark as refunded</button>
                    </form>
                @else
                    <p class="text-muted small mb-0">No actions available for a {{ $payment->status }} payment.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Timeline</div>
            <div class="card-body small">
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Created</span><span>{{ format_date($payment->created_at) }}</span></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Updated</span><span>{{ format_date($payment->updated_at) }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
