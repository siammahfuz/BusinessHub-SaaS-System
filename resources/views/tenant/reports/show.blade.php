@extends('layouts.tenant')

@section('title', ucfirst($type).' report')
@section('heading', 'Reports')

@section('content')
@php
    $titles = [
        'sales' => ['Sales report', 'Revenue and dues for the selected period', 'bi-receipt'],
        'purchases' => ['Purchases report', 'Supplier spend and payables', 'bi-bag-check'],
        'profit' => ['Profit & loss', 'Income, cost of goods sold and expenses', 'bi-graph-up-arrow'],
        'inventory' => ['Inventory report', 'Current stock on hand and valuation', 'bi-boxes'],
        'dues' => ['Dues report', 'Outstanding customer and supplier balances', 'bi-person-dash'],
    ];
    [$title, $subtitle, $icon] = $titles[$type];
@endphp

<x-page-header :title="$title" :subtitle="$subtitle">
    <a href="{{ route('tenant.reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Reports</a>
    @unless ($type === 'profit')
        <a href="{{ route('tenant.reports.export', ['type' => $type, 'from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="btn btn-outline-primary"><i class="bi bi-download me-1"></i>Export CSV</a>
    @endunless
</x-page-header>

@unless ($type === 'dues')
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">From</label>
                    <input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">To</label>
                    <input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control">
                </div>
                @if ($type === 'inventory')
                    <div class="col-md-2">
                        <label class="form-label">Warehouse</label>
                        <select name="warehouse" class="form-select">
                            <option value="">All</option>
                            @foreach (\App\Models\Warehouse::orderBy('name')->get() as $warehouse)
                                <option value="{{ $warehouse->id }}" @selected(request('warehouse') == $warehouse->id)>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-2">
                    <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Apply</button>
                </div>
            </form>
        </div>
    </div>
@endunless

@if ($type === 'sales')
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3"><x-stat label="Invoices" :value="$data['count']" icon="bi-receipt" color="primary" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Total sales" :value="format_money($data['total'])" icon="bi-cash-stack" color="success" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Paid" :value="format_money($data['paid'])" icon="bi-check-circle" color="info" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Outstanding" :value="format_money($data['due'])" icon="bi-exclamation-circle" color="warning" /></div>
    </div>
    <div class="card">
        @if ($data['rows']->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Invoice</th><th>Date</th><th>Customer</th><th>Warehouse</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Due</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach ($data['rows'] as $sale)
                        <tr>
                            <td><a href="{{ route('tenant.sales.show', $sale) }}" class="fw-semibold">{{ $sale->invoice_no }}</a></td>
                            <td class="small text-muted">{{ format_date($sale->sale_date) }}</td>
                            <td class="small">{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                            <td class="small">{{ $sale->warehouse?->name ?? '—' }}</td>
                            <td class="text-end">{{ format_money($sale->total) }}</td>
                            <td class="text-end text-success">{{ format_money($sale->paid) }}</td>
                            <td class="text-end {{ (float) $sale->due > 0 ? 'text-danger' : '' }}">{{ format_money($sale->due) }}</td>
                            <td><span class="badge badge-soft-{{ $sale->statusColor() }}">{{ $sale->paymentLabel() }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top">{{ $data['rows']->links() }}</div>
        @else
            <x-empty icon="bi-receipt" title="No sales in this period" message="Try a different date range." />
        @endif
    </div>
@elseif ($type === 'purchases')
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3"><x-stat label="Purchases" :value="$data['count']" icon="bi-bag-check" color="primary" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Total spend" :value="format_money($data['total'])" icon="bi-cash-stack" color="danger" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Paid" :value="format_money($data['paid'])" icon="bi-check-circle" color="success" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Payable" :value="format_money($data['due'])" icon="bi-exclamation-circle" color="warning" /></div>
    </div>
    <div class="card">
        @if ($data['rows']->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Reference</th><th>Date</th><th>Supplier</th><th>Warehouse</th><th class="text-end">Total</th><th class="text-end">Paid</th><th class="text-end">Due</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach ($data['rows'] as $purchase)
                        <tr>
                            <td><a href="{{ route('tenant.purchases.show', $purchase) }}" class="fw-semibold">{{ $purchase->reference_no }}</a></td>
                            <td class="small text-muted">{{ format_date($purchase->purchase_date) }}</td>
                            <td class="small">{{ $purchase->supplier?->name ?? '—' }}</td>
                            <td class="small">{{ $purchase->warehouse?->name ?? '—' }}</td>
                            <td class="text-end">{{ format_money($purchase->total) }}</td>
                            <td class="text-end text-success">{{ format_money($purchase->paid) }}</td>
                            <td class="text-end {{ (float) $purchase->due > 0 ? 'text-danger' : '' }}">{{ format_money($purchase->due) }}</td>
                            <td><span class="badge badge-soft-{{ $purchase->statusColor() }}">{{ $purchase->paymentLabel() }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top">{{ $data['rows']->links() }}</div>
        @else
            <x-empty icon="bi-bag-check" title="No purchases in this period" message="Try a different date range." />
        @endif
    </div>
@elseif ($type === 'profit')
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3"><x-stat label="All-time sales" :value="format_money($data['summary']['total_sales'])" icon="bi-cash-stack" color="primary" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Gross profit" :value="format_money($data['summary']['gross_profit'])" icon="bi-graph-up" color="success" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Expenses" :value="format_money($data['summary']['total_expenses'])" icon="bi-wallet2" color="warning" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat label="Net profit" :value="format_money($data['summary']['net_profit'])" icon="bi-bank" color="info" /></div>
    </div>
    <div class="card">
        <div class="card-header">Monthly sales vs expenses</div>
        <div class="card-body"><div class="chart-wrap" style="height:320px;"><canvas id="profitChart"></canvas></div></div>
    </div>
    <div class="card mt-3">
        <div class="card-header">Summary</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <tbody>
                <tr><td>Revenue</td><td class="text-end fw-semibold">{{ format_money($data['summary']['total_sales']) }}</td></tr>
                <tr><td>Cost of goods sold</td><td class="text-end">-{{ format_money($data['summary']['total_cogs']) }}</td></tr>
                <tr class="table-light"><td class="fw-bold">Gross profit</td><td class="text-end fw-bold">{{ format_money($data['summary']['gross_profit']) }}</td></tr>
                <tr><td>Operating expenses</td><td class="text-end">-{{ format_money($data['summary']['total_expenses']) }}</td></tr>
                <tr class="table-light"><td class="fw-bold">Net profit</td><td class="text-end fw-bold {{ (float) $data['summary']['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">{{ format_money($data['summary']['net_profit']) }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@elseif ($type === 'inventory')
    <div class="row g-3 mb-3">
        <div class="col-sm-6"><x-stat label="Units on hand" :value="number_format($data['units'], 2)" icon="bi-boxes" color="primary" /></div>
        <div class="col-sm-6"><x-stat label="Inventory value" :value="format_money($data['value'])" icon="bi-cash-stack" color="success" /></div>
    </div>
    <div class="card">
        @if ($data['rows']->count())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Product</th><th>SKU</th><th>Warehouse</th><th class="text-end">Quantity</th><th class="text-end">Avg cost</th><th class="text-end">Value</th></tr></thead>
                    <tbody>
                    @foreach ($data['rows'] as $stock)
                        <tr>
                            <td class="fw-semibold">{{ $stock->product?->name ?? '—' }}</td>
                            <td class="small text-muted">{{ $stock->product?->sku }}</td>
                            <td class="small">{{ $stock->warehouse?->name ?? '—' }}</td>
                            <td class="text-end">{{ number_format((float) $stock->quantity, 2) }}</td>
                            <td class="text-end">{{ format_money($stock->avg_cost) }}</td>
                            <td class="text-end fw-semibold">{{ format_money((float) $stock->quantity * (float) $stock->avg_cost) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top">{{ $data['rows']->links() }}</div>
        @else
            <x-empty icon="bi-boxes" title="No stock records" message="Receive purchases or adjust stock to populate inventory." />
        @endif
    </div>
@else
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Customer dues</div>
                @if ($data['customers']->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Customer</th><th>Phone</th><th class="text-end">Due</th></tr></thead>
                            <tbody>
                            @foreach ($data['customers'] as $customer)
                                <tr>
                                    <td><a href="{{ route('tenant.customers.show', $customer) }}" class="fw-semibold">{{ $customer->name }}</a></td>
                                    <td class="small text-muted">{{ $customer->phone ?? '—' }}</td>
                                    <td class="text-end fw-semibold {{ (float) $customer->total_due > 0 ? 'text-danger' : '' }}">{{ format_money($customer->total_due) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty icon="bi-people" title="No customers" message="Customer dues will appear here." />
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Supplier payables</div>
                @if ($data['suppliers']->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Supplier</th><th>Phone</th><th class="text-end">Due</th></tr></thead>
                            <tbody>
                            @foreach ($data['suppliers'] as $supplier)
                                <tr>
                                    <td><a href="{{ route('tenant.suppliers.show', $supplier) }}" class="fw-semibold">{{ $supplier->name }}</a></td>
                                    <td class="small text-muted">{{ $supplier->phone ?? '—' }}</td>
                                    <td class="text-end fw-semibold {{ (float) $supplier->total_due > 0 ? 'text-danger' : '' }}">{{ format_money($supplier->total_due) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty icon="bi-truck" title="No suppliers" message="Supplier payables will appear here." />
                @endif
            </div>
        </div>
    </div>
@endif
@endsection

@if ($type === 'profit')
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const el = document.getElementById('profitChart');
        if (el && window.Chart) {
            new Chart(el, {
                type: 'line',
                data: {
                    labels: @json($data['monthly']['labels']),
                    datasets: [
                        { label: 'Sales', data: @json($data['monthly']['sales']), borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,.10)', fill: true, tension: .35, borderWidth: 2.5, pointRadius: 0 },
                        { label: 'Expenses', data: @json($data['monthly']['expenses']), borderColor: '#f43f5e', backgroundColor: 'rgba(244,63,94,.08)', fill: true, tension: .35, borderWidth: 2.5, pointRadius: 0 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,.14)' }, ticks: { callback: v => '{{ current_tenant()->currency_symbol }}' + v } } }
                }
            });
        }
    });
    </script>
    @endpush
@endif
