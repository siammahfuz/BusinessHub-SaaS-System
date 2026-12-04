@extends('layouts.billing')

@section('title', 'Checkout')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Complete your payment</h1>
        <p class="text-muted mb-0">Payment reference {{ $payment->gateway_reference }}</p>
    </div>
    <a href="{{ route('tenant.billing.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Billing overview</a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header">Order summary</div>
            <div class="card-body">
                @php $subscription = $payment->subscription; @endphp
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-bold">{{ $subscription?->plan?->name ?? 'Subscription' }}</div>
                        <div class="text-muted small text-capitalize">{{ $subscription?->billing_cycle ?? 'monthly' }} billing</div>
                    </div>
                    <div class="h4 fw-bold mb-0">{{ format_money($payment->amount) }}</div>
                </div>
                @if ($payment->invoice)
                    <div class="d-flex justify-content-between small text-muted border-top pt-3">
                        <span>Invoice</span>
                        <span>{{ $payment->invoice->number }}</span>
                    </div>
                    @if ((float) $payment->invoice->discount > 0)
                        <div class="d-flex justify-content-between small text-muted mt-1">
                            <span>Discount applied</span>
                            <span>-{{ format_money($payment->invoice->discount) }}</span>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Payment method</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="stat-icon icon-primary"><i class="bi bi-credit-card-2-front"></i></span>
                    <div>
                        <div class="fw-semibold">{{ $gateway->label() }}</div>
                        <div class="text-muted small">
                            @if ($gateway->key() === 'manual')
                                Bank transfer or manual payment — verified and approved by our billing team.
                            @else
                                You will be redirected to the secure {{ $gateway->label() }} checkout.
                            @endif
                        </div>
                    </div>
                </div>

                @if ($gateway->key() === 'manual')
                    <div class="alert alert-warning small">
                        <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Manual payment instructions</div>
                        <p class="mb-1">Transfer the exact amount and include reference <strong>{{ $payment->gateway_reference }}</strong> in your payment description.</p>
                        <p class="mb-0">Your subscription activates once a platform administrator verifies the transfer. You can track the status on the payments page.</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('tenant.billing.payment.start', $payment) }}">
                    @csrf
                    <button class="btn btn-primary btn-lg w-100">
                        @if ($gateway->key() === 'manual')
                            <i class="bi bi-send-check me-1"></i>Submit payment for approval
                        @else
                            <i class="bi bi-box-arrow-up-right me-1"></i>Pay {{ format_money($payment->amount) }} with {{ $gateway->label() }}
                        @endif
                    </button>
                </form>
                <a href="{{ route('tenant.billing.plans') }}" class="btn btn-link w-100 mt-2 text-decoration-none">Choose a different plan</a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">What happens next</div>
            <div class="card-body small text-muted">
                <ol class="ps-3 mb-0">
                    <li class="mb-2">Your payment is verified securely by {{ $gateway->label() }}.</li>
                    <li class="mb-2">Once confirmed, your new plan activates immediately.</li>
                    <li class="mb-2">You receive an invoice and a confirmation on this page.</li>
                    <li>If verification fails, no charge is applied and your current plan stays active.</li>
                </ol>
            </div>
            <div class="card-body border-top d-flex justify-content-between small">
                <span class="text-muted">Payment status</span>
                <span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
