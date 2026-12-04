@extends('layouts.public')

@section('title', 'Features — '.platform_name())
@section('meta_description', 'Explore every feature in BusinessHub: sales, POS, inventory, purchasing, finance, employees, reports and more.')

@section('content')
<section class="hero py-5">
    <div class="container text-center">
        <div class="eyebrow">Features</div>
        <h1 class="mb-3">Everything you need. Nothing you don't.</h1>
        <p class="lead mx-auto">A complete toolkit for selling, stocking, accounting and growing — designed to be learned in an afternoon.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        @php
            $groups = [
                ['Sales & customers', 'bi-basket-fill', 'primary', [
                    ['Point of Sale', 'Fast keyboard-friendly POS with product search, barcode entry, discounts, tax and multiple payment methods.'],
                    ['Invoices & receipts', 'Branded invoices with your logo, tax details, footer notes and print-ready layouts.'],
                    ['Partial payments', 'Accept deposits and instalments. Every payment is recorded against the invoice automatically.'],
                    ['Sales returns', 'Return full or partial quantities with stock restoration and accurate financial history.'],
                    ['Customer profiles', 'Contact details, purchase history, credit limits, groups and outstanding balances.'],
                    ['Customer payments', 'Record payments against one or many outstanding invoices in a single action.'],
                ]],
                ['Inventory & purchasing', 'bi-boxes', 'info', [
                    ['Multi-warehouse stock', 'Track stock per location with transfers and a complete movement ledger.'],
                    ['Low-stock alerts', 'Reorder levels per product with dashboard warnings before you run out.'],
                    ['Purchases & bills', 'Record supplier bills, partial payments, due dates and purchase returns.'],
                    ['Average costing', 'Stock value and profit calculated from moving average cost, not guesswork.'],
                    ['Barcode & SKU', 'Unique SKUs and barcodes with CSV import and export for bulk updates.'],
                    ['Stock adjustments', 'Count stock, adjust discrepancies and keep an audit trail for every change.'],
                ]],
                ['Finance & accounting', 'bi-graph-up-arrow', 'success', [
                    ['Expense tracking', 'Categorised expenses with payment methods, notes and receipt-ready records.'],
                    ['Profit & loss', 'Revenue, cost of goods, expenses and net profit for any date range.'],
                    ['Cash flow', 'Daily cash in and cash out with running totals and register balances.'],
                    ['Customer dues', 'A live list of who owes what, sorted by age and value.'],
                    ['Supplier payables', 'Know exactly what you owe each supplier and when it is due.'],
                    ['Financial ledger', 'Every sale, purchase, payment and expense writes an auditable transaction.'],
                ]],
                ['Team & platform', 'bi-people-fill', 'warning', [
                    ['Role-based access', 'Owner, admin, manager, accountant, sales, inventory and employee roles with granular permissions.'],
                    ['Employee records', 'Designation, department, joining date, salary and account status in one place.'],
                    ['Reports & exports', 'Sales, purchases, inventory, profit and dues reports with one-click CSV export.'],
                    ['Activity logs', 'See who changed what and when, across the workspace.'],
                    ['Tenant isolation', 'Your workspace is logically separated and every query is scoped to your business.'],
                    ['Secure by default', 'CSRF protection, rate limiting, hashed passwords, verified webhooks and audit trails.'],
                ]],
            ];
        @endphp

        @foreach ($groups as $group)
            <div class="row g-4 align-items-start mb-5 pb-4 {{ ! $loop->last ? 'border-bottom' : '' }}">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="feature-icon icon-{{ $group[2] }} mb-0"><i class="bi {{ $group[1] }}"></i></span>
                        <div><h2 class="section-title mb-0" style="font-size:1.6rem;">{{ $group[0] }}</h2></div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        @foreach ($group[3] as [$title, $text])
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="mb-1"><i class="bi bi-check2-circle text-success me-1"></i>{{ $title }}</h6>
                                        <p class="text-muted small mb-0">{{ $text }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <div class="cta-band text-center mt-5">
            <h2 class="fw-bold mb-3 position-relative">See it for yourself</h2>
            <p class="mb-4 position-relative" style="color:rgba(255,255,255,.82);">Start a free trial and explore every feature with sample data in your own workspace.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-bold position-relative">Start free trial</a>
        </div>
    </div>
</section>
@endsection
