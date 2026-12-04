@extends('layouts.public')

@section('title', 'Solutions — '.platform_name())
@section('meta_description', 'BusinessHub for retail, wholesale, distribution, service businesses and multi-location teams.')

@section('content')
<section class="hero py-5">
    <div class="container text-center">
        <div class="eyebrow">Solutions</div>
        <h1 class="mb-3">Built for the way your business works</h1>
        <p class="lead mx-auto">One platform, configured for your industry and team size. No consultants required.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="row g-4">
            @foreach ([
                ['Retail & shops', 'bi-shop', 'A fast POS, barcode support, customer dues and daily cash reconciliation for single or multi-outlet retail.', ['POS and receipt printing', 'Barcode and SKU search', 'Low-stock alerts', 'Daily cash registers']],
                ['Wholesale & distribution', 'bi-truck', 'Bulk pricing, supplier payables, warehouse transfers and delivery-era credit control in one workspace.', ['Multi-warehouse stock', 'Supplier bills and returns', 'Customer credit limits', 'Purchase and sales reports']],
                ['Service businesses', 'bi-briefcase', 'Quote work, record expenses, manage staff access and understand profitability without complex project software.', ['Customer profiles', 'Expense tracking', 'Team roles and permissions', 'Profit and loss reporting']],
                ['Multi-location teams', 'bi-buildings', 'Give each location its own warehouse while head office keeps a consolidated view of stock, sales and cash.', ['Warehouse transfers', 'Location-level stock', 'Consolidated reports', 'Role-based access']],
            ] as [$title, $icon, $text, $points])
                <div class="col-md-6">
                    <div class="card h-100 feature-card">
                        <div class="card-body p-4">
                            <span class="feature-icon icon-primary"><i class="bi {{ $icon }}"></i></span>
                            <h4>{{ $title }}</h4>
                            <p class="text-muted">{{ $text }}</p>
                            <ul class="pricing-features mb-0">
                                @foreach ($points as $point)
                                    <li><i class="bi bi-check-circle-fill"></i> {{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-4 mt-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Migrating from spreadsheets?</h2>
                <p class="text-muted">Import your product catalogue from CSV, create your opening stock and start selling the same day. Your data stays yours — export anything, any time.</p>
                <ul class="pricing-features">
                    <li><i class="bi bi-check-circle-fill"></i> CSV product import and export</li>
                    <li><i class="bi bi-check-circle-fill"></i> Opening balances for customers and suppliers</li>
                    <li><i class="bi bi-check-circle-fill"></i> Guided onboarding wizard</li>
                    <li><i class="bi bi-check-circle-fill"></i> Human support when you need it</li>
                </ul>
                <a href="{{ route('register') }}" class="btn btn-primary">Start your migration</a>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="text-muted small text-uppercase mb-3">What teams tell us</h6>
                        @foreach ([['We replaced three spreadsheets with one workspace.', 'Retail owner'], ['Month-end closing went from a week to an afternoon.', 'Accountant'], ['My team learned it before lunch.', 'Operations manager']] as [$quote, $who])
                            <div class="d-flex gap-3 mb-3">
                                <i class="bi bi-chat-quote text-primary fs-4"></i>
                                <div><div class="fw-semibold">“{{ $quote }}”</div><div class="text-muted small">{{ $who }}</div></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
