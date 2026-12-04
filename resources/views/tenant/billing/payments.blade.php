@extends('layouts.billing')

@section('title', 'Payments')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Payment history</h1>
        <p class="text-muted mb-0">All subscription payments for {{ current_tenant()->name }}.</p>
    </div>
    <a href="{{ route('tenant.billing.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Billing overview</a>
</div>

<div class="card">
    @if ($payments->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Date</th><th>Gateway</th><th>Reference</th><th>Invoice</th><th>Plan</th><th class="text-end">Amount</th><th>Status</th><th class="text-end"></th></tr></thead>
                <tbody>
                @foreach ($payments as $payment)
                    <tr>
                        <td class="small text-muted">{{ format_date($payment->paid_at ?? $payment->created_at) }}</td>
                        <td class="small text-capitalize">{{ $payment->gateway }}</td>
                        <td class="small text-muted">{{ $payment->transaction_id ?? $payment->gateway_reference }}</td>
                        <td class="small">
                            @if ($payment->invoice)
                                <a href="{{ route('tenant.billing.invoice', $payment->invoice) }}">{{ $payment->invoice->number }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td class="small">{{ $payment->subscription?->plan?->name ?? '—' }}</td>
                        <td class="text-end fw-semibold">{{ format_money($payment->amount) }}</td>
                        <td><span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span></td>
                        <td class="text-end">
                            @if ($payment->status === 'pending' && $payment->gateway === 'manual')
                                <span class="text-muted small">Awaiting approval</span>
                            @elseif ($payment->status === 'pending')
                                <a href="{{ route('tenant.billing.checkout', $payment) }}" class="btn btn-sm btn-outline-primary">Complete</a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $payments->links() }}</div>
    @else
        <x-empty icon="bi-credit-card" title="No payments yet" message="Your subscription payment history will appear here.">
            <a href="{{ route('tenant.billing.plans') }}" class="btn btn-primary btn-sm">View plans</a>
        </x-empty>
    @endif
</div>
@endsection
