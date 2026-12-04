@extends('layouts.public')

@section('title', 'Pricing — '.platform_name())
@section('meta_description', 'Simple, transparent pricing. Start free and upgrade as your business grows.')

@section('content')
<div x-data="{ yearly: false }">
<section class="hero py-5">
    <div class="container text-center">
        <div class="eyebrow">Pricing</div>
        <h1 class="mb-3">Simple pricing that scales with you</h1>
        <p class="lead mx-auto">Every paid plan starts with a free trial. No hidden fees, no setup charges, cancel anytime.</p>
        <div class="d-inline-flex align-items-center gap-2 mt-2 p-1 rounded-pill" style="background:var(--bh-card-bg);border:1px solid var(--bh-border);">
            <button class="btn btn-sm rounded-pill" :class="!yearly ? 'btn-primary' : 'btn-link text-decoration-none text-muted'" @click="yearly = false">Monthly</button>
            <button class="btn btn-sm rounded-pill" :class="yearly ? 'btn-primary' : 'btn-link text-decoration-none text-muted'" @click="yearly = true">Yearly <span class="badge badge-soft-success ms-1">2 months free</span></button>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="row g-4">
            @foreach ($plans as $plan)
                <div class="col-md-6 col-xl">
                    <div class="card pricing-card {{ $plan->is_popular ? 'popular' : '' }}">
                        @if ($plan->is_popular)<span class="popular-badge">Most popular</span>@endif
                        <div class="card-body p-4 d-flex flex-column">
                            <h5>{{ $plan->name }}</h5>
                            <p class="text-muted small flex-grow-0">{{ $plan->description }}</p>
                            <div class="d-flex align-items-end gap-1 my-2">
                                <span class="price-amount" x-text="yearly ? '${{ number_format($plan->yearly_price, 0) }}' : '${{ number_format($plan->monthly_price, 0) }}'">${{ number_format($plan->monthly_price, 0) }}</span>
                                <span class="price-period mb-2" x-text="yearly ? '/year' : '/month'">/month</span>
                            </div>
                            @if ($plan->trial_days > 0)
                                <div class="small text-success fw-semibold mb-2"><i class="bi bi-gift me-1"></i>{{ $plan->trial_days }}-day free trial</div>
                            @endif
                            <a href="{{ route('register', ['plan' => $plan->id]) }}" class="btn {{ $plan->is_popular ? 'btn-primary' : 'btn-outline-primary' }} w-100 mb-3">Start with {{ $plan->name }}</a>
                            <ul class="pricing-features">
                                <li><i class="bi bi-people"></i> {{ plan_limit_label($plan->max_employees) }} employee{{ $plan->max_employees === 1 ? '' : 's' }}</li>
                                <li><i class="bi bi-box-seam"></i> {{ plan_limit_label($plan->max_products) }} products</li>
                                <li><i class="bi bi-person-heart"></i> {{ plan_limit_label($plan->max_customers) }} customers</li>
                                <li><i class="bi bi-building"></i> {{ plan_limit_label($plan->max_warehouses) }} warehouse{{ $plan->max_warehouses === 1 ? '' : 's' }}</li>
                                <li><i class="bi bi-hdd"></i> {{ plan_limit_label($plan->storage_limit_mb) }} MB storage</li>
                                @foreach ($plan->featureList() as $feature)
                                    <li><i class="bi bi-check-circle-fill"></i> {{ $feature }}</li>
                                @endforeach
                            </ul>
                            <div class="mt-auto small text-muted"><i class="bi bi-headset me-1"></i>{{ ucfirst($plan->support_level) }} support</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card mt-5">
            <div class="card-header"><i class="bi bi-table me-2"></i>Compare plans</div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Feature</th>@foreach ($plans as $plan)<th class="text-center">{{ $plan->name }}</th>@endforeach</tr></thead>
                    <tbody>
                        <tr><td>Monthly price</td>@foreach ($plans as $plan)<td class="text-center">${{ number_format($plan->monthly_price, 0) }}</td>@endforeach</tr>
                        <tr><td>Yearly price</td>@foreach ($plans as $plan)<td class="text-center">${{ number_format($plan->yearly_price, 0) }}</td>@endforeach</tr>
                        <tr><td>Employees</td>@foreach ($plans as $plan)<td class="text-center">{{ plan_limit_label($plan->max_employees) }}</td>@endforeach</tr>
                        <tr><td>Products</td>@foreach ($plans as $plan)<td class="text-center">{{ plan_limit_label($plan->max_products) }}</td>@endforeach</tr>
                        <tr><td>Customers</td>@foreach ($plans as $plan)<td class="text-center">{{ plan_limit_label($plan->max_customers) }}</td>@endforeach</tr>
                        <tr><td>Warehouses</td>@foreach ($plans as $plan)<td class="text-center">{{ plan_limit_label($plan->max_warehouses) }}</td>@endforeach</tr>
                        <tr><td>Storage</td>@foreach ($plans as $plan)<td class="text-center">{{ plan_limit_label($plan->storage_limit_mb) }} MB</td>@endforeach</tr>
                        <tr><td>Trial</td>@foreach ($plans as $plan)<td class="text-center">{{ $plan->trial_days }} days</td>@endforeach</tr>
                        <tr><td>Support</td>@foreach ($plans as $plan)<td class="text-center">{{ ucfirst($plan->support_level) }}</td>@endforeach</tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-5 mt-4">
            <div class="col-lg-5">
                <h2 class="section-title">Pricing questions</h2>
                <p class="text-muted">Can't find your answer? <a href="{{ route('contact') }}">Contact our team</a> and we'll help you choose.</p>
            </div>
            <div class="col-lg-7">
                <div class="accordion" id="pricingFaq">
                    @foreach ($faqs as $i => $faq)
                        <div class="accordion-item border-0 mb-2" style="background:var(--bh-card-bg);border-radius:12px;">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }} bg-transparent shadow-none fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#pfaq{{ $i }}">{{ $faq->question }}</button>
                            </h2>
                            <div id="pfaq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#pricingFaq">
                                <div class="accordion-body text-muted pt-0">{{ $faq->answer }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
</div>
@endsection
