@extends('layouts.billing')

@section('title', 'Billing')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Billing &amp; subscription</h1>
        <p class="text-muted mb-0">Manage your plan, review invoices and track payments.</p>
    </div>
    <a href="{{ route('tenant.billing.plans') }}" class="btn btn-primary"><i class="bi bi-arrow-up-circle me-1"></i>Change plan</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Current plan</span>
                @if ($subscription)
                    <span class="badge badge-soft-{{ $subscription->statusColor() }}">{{ ucfirst($subscription->status) }}</span>
                @endif
            </div>
            <div class="card-body">
                @if ($subscription && $plan)
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="h4 fw-bold mb-0">{{ $plan->name }}</span>
                                @if ($plan->is_popular)
                                    <span class="badge badge-soft-primary">Popular</span>
                                @endif
                            </div>
                            <div class="text-muted small mb-3">{{ $plan->description }}</div>
                            <div class="d-flex flex-wrap gap-4 small">
                                <div>
                                    <div class="text-muted">Billing cycle</div>
                                    <div class="fw-semibold text-capitalize">{{ $subscription->billing_cycle }}</div>
                                </div>
                                <div>
                                    <div class="text-muted">Amount</div>
                                    <div class="fw-semibold">{{ format_money($subscription->amount) }}</div>
                                </div>
                                <div>
                                    <div class="text-muted">{{ $subscription->isTrialing() ? 'Trial ends' : 'Renews' }}</div>
                                    <div class="fw-semibold">{{ format_date($subscription->isTrialing() ? $subscription->trial_ends_at : $subscription->ends_at) }}</div>
                                </div>
                                <div>
                                    <div class="text-muted">Auto-renew</div>
                                    <div class="fw-semibold {{ $subscription->auto_renew ? 'text-success' : 'text-warning' }}">{{ $subscription->auto_renew ? 'On' : 'Off' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="display-6 fw-bold">{{ format_money($plan->priceFor($subscription->billing_cycle)) }}</div>
                            <div class="text-muted small">per {{ $subscription->billing_cycle === 'yearly' ? 'year' : 'month' }}</div>
                        </div>
                    </div>

                    @if ($subscription->isTrialing() && $subscription->daysRemaining() !== null)
                        <div class="alert alert-info mt-3 mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-hourglass-split"></i>
                            <div>Trial ends {{ $subscription->trial_ends_at->diffForHumans() }} ({{ $subscription->daysRemaining() }} days remaining).</div>
                        </div>
                    @endif

                    <hr class="my-4">
                    <div class="d-flex flex-wrap gap-2">
                        @if ($subscription->auto_renew)
                            <form method="POST" action="{{ route('tenant.billing.cancel') }}" onsubmit="return confirm('Cancel auto-renewal? You keep access until the end of the period.');">
                                @csrf
                                <button class="btn btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Cancel renewal</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('tenant.billing.resume') }}">
                                @csrf
                                <button class="btn btn-outline-success"><i class="bi bi-arrow-clockwise me-1"></i>Resume renewal</button>
                            </form>
                        @endif
                        <a href="{{ route('tenant.billing.invoices') }}" class="btn btn-outline-secondary"><i class="bi bi-receipt me-1"></i>Invoices</a>
                    </div>
                @else
                    <x-empty icon="bi-credit-card" title="No active subscription" message="Choose a plan to unlock more products, employees and features.">
                        <a href="{{ route('tenant.billing.plans') }}" class="btn btn-primary btn-sm">Choose a plan</a>
                    </x-empty>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">Plan usage</div>
            <div class="card-body">
                @foreach (['products' => 'Products', 'customers' => 'Customers', 'employees' => 'Employees', 'warehouses' => 'Warehouses', 'storage' => 'Storage (MB)'] as $key => $label)
                    @php $u = $usage[$key]; @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $label }}</span>
                            <span class="text-muted">{{ $u['used'] }} / {{ $u['limit'] ?? '∞' }}</span>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar {{ $u['percent'] >= 90 ? 'bg-danger' : ($u['percent'] >= 70 ? 'bg-warning' : '') }}" style="width: {{ $u['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
                <a href="{{ route('tenant.billing.plans') }}" class="btn btn-outline-primary btn-sm w-100 mt-2">Upgrade for more</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent invoices</span>
                <a href="{{ route('tenant.billing.invoices') }}" class="small">View all</a>
            </div>
            @if ($invoices->count())
                <div class="list-group list-group-flush">
                    @foreach ($invoices as $invoice)
                        <a href="{{ route('tenant.billing.invoice', $invoice) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small">{{ $invoice->number }}</div>
                                <div class="text-muted" style="font-size:.74rem;">{{ format_date($invoice->issued_at) }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold small">{{ format_money($invoice->total) }}</div>
                                <span class="badge badge-soft-{{ $invoice->statusColor() }}">{{ ucfirst($invoice->status) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty icon="bi-receipt" title="No invoices yet" message="Invoices appear after your first paid subscription." />
            @endif
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent payments</span>
                <a href="{{ route('tenant.billing.payments') }}" class="small">View all</a>
            </div>
            @if ($payments->count())
                <div class="list-group list-group-flush">
                    @foreach ($payments as $payment)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small text-capitalize">{{ $payment->gateway }}</div>
                                <div class="text-muted" style="font-size:.74rem;">{{ format_date($payment->created_at) }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold small">{{ format_money($payment->amount) }}</div>
                                <span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty icon="bi-credit-card" title="No payments yet" message="Your payment history will appear here." />
            @endif
        </div>
    </div>
</div>

@if ($methods->isNotEmpty())
    <div class="card mt-3">
        <div class="card-header">Available payment methods</div>
        <div class="card-body d-flex flex-wrap gap-2">
            @foreach ($methods as $method)
                <span class="badge badge-soft-secondary text-capitalize"><i class="bi bi-credit-card me-1"></i>{{ $method['label'] }}</span>
            @endforeach
            <span class="text-muted small ms-auto">Payments are verified by the gateway before your plan activates.</span>
        </div>
    </div>
@endif
@endsection
