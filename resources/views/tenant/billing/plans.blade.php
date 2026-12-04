@extends('layouts.billing')

@section('title', 'Plans')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Choose a plan</h1>
        <p class="text-muted mb-0">Pick the plan that fits your business. Upgrade or downgrade at any time.</p>
    </div>
    <a href="{{ route('tenant.billing.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Billing overview</a>
</div>

<div class="row g-3">
    @foreach ($plans as $plan)
        @php
            $isCurrent = $current && (int) $current->plan_id === (int) $plan->id;
            $features = $plan->featureList();
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="pricing-card h-100 {{ $plan->is_popular ? 'pricing-card-featured' : '' }}">
                @if ($plan->is_popular)
                    <span class="pricing-badge">Most popular</span>
                @endif
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h2 class="h5 fw-bold mb-1">{{ $plan->name }}</h2>
                            <p class="text-muted small mb-0">{{ $plan->description }}</p>
                        </div>
                        @if ($isCurrent)
                            <span class="badge badge-soft-success">Current</span>
                        @endif
                    </div>
                    <div class="my-3">
                        <span class="display-6 fw-bold">{{ format_money($plan->monthly_price) }}</span>
                        <span class="text-muted">/ month</span>
                        @if ((float) $plan->yearly_price > 0)
                            <div class="small text-muted">or {{ format_money($plan->yearly_price) }} / year</div>
                        @endif
                    </div>
                    <ul class="list-unstyled small mb-3">
                        <li class="d-flex gap-2 mb-2"><i class="bi bi-people text-primary"></i><span>{{ $plan->max_employees ? $plan->max_employees.' employees' : 'Unlimited employees' }}</span></li>
                        <li class="d-flex gap-2 mb-2"><i class="bi bi-box-seam text-primary"></i><span>{{ $plan->max_products ? number_format($plan->max_products).' products' : 'Unlimited products' }}</span></li>
                        <li class="d-flex gap-2 mb-2"><i class="bi bi-person-lines-fill text-primary"></i><span>{{ $plan->max_customers ? number_format($plan->max_customers).' customers' : 'Unlimited customers' }}</span></li>
                        <li class="d-flex gap-2 mb-2"><i class="bi bi-buildings text-primary"></i><span>{{ $plan->max_warehouses ? $plan->max_warehouses.' warehouses' : 'Unlimited warehouses' }}</span></li>
                        <li class="d-flex gap-2 mb-3"><i class="bi bi-hdd text-primary"></i><span>{{ $plan->storage_limit_mb ? $plan->storage_limit_mb.' MB storage' : 'Unlimited storage' }}</span></li>
                        @foreach ($features as $feature)
                            <li class="d-flex gap-2 mb-2"><i class="bi bi-check-circle-fill text-success"></i><span>{{ $feature }}</span></li>
                        @endforeach
                    </ul>

                    @if ($isCurrent)
                        <button class="btn btn-outline-secondary w-100" disabled>Current plan</button>
                    @elseif ((float) $plan->monthly_price <= 0)
                        <form method="POST" action="{{ route('tenant.billing.subscribe') }}">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <input type="hidden" name="billing_cycle" value="monthly">
                            <input type="hidden" name="gateway" value="manual">
                            <button class="btn btn-outline-primary w-100">Switch to {{ $plan->name }}</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('tenant.billing.subscribe') }}">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <div class="mb-2">
                                <select name="billing_cycle" class="form-select form-select-sm">
                                    <option value="monthly">{{ format_money($plan->monthly_price) }} / month</option>
                                    @if ((float) $plan->yearly_price > 0)
                                        <option value="yearly">{{ format_money($plan->yearly_price) }} / year — save {{ round((1 - ((float) $plan->yearly_price / max(1, (float) $plan->monthly_price * 12))) * 100) }}%</option>
                                    @endif
                                </select>
                            </div>
                            <div class="mb-2">
                                <select name="gateway" class="form-select form-select-sm" required>
                                    @foreach ($methods as $method)
                                        <option value="{{ $method['key'] }}">{{ $method['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="coupon" class="form-control form-control-sm" placeholder="Coupon code (optional)">
                            </div>
                            <button class="btn btn-primary w-100">Continue to payment</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="alert alert-info mt-4 small">
    <i class="bi bi-shield-check me-1"></i>
    Paid plans activate only after the payment gateway confirms your transaction. Manual/bank transfers require platform approval.
</div>
@endsection
