@extends('layouts.tenant')

@section('title', 'Reports')
@section('heading', 'Reports')

@section('content')
<x-page-header title="Reports" subtitle="Understand sales, profit, stock and outstanding balances">
    <a href="{{ route('tenant.reports.show', 'sales') }}" class="btn btn-primary"><i class="bi bi-file-earmark-bar-graph me-1"></i>Sales report</a>
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Total sales" :value="format_money($summary['total_sales'])" icon="bi-cash-stack" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Gross profit" :value="format_money($summary['gross_profit'])" icon="bi-graph-up" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Expenses" :value="format_money($summary['total_expenses'])" icon="bi-wallet2" color="warning" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Net profit" :value="format_money($summary['net_profit'])" icon="bi-bank" color="info" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-bar-chart-line me-2"></i>Sales vs expenses · last 12 months</div>
            <div class="card-body">
                <div class="chart-wrap" style="height:280px;"><canvas id="reportChart"></canvas></div>
            </div>
        </div>

        <div class="row g-3">
            @foreach ([
                ['sales', 'Sales', 'bi-receipt', 'Revenue, payments and dues by invoice'],
                ['purchases', 'Purchases', 'bi-bag-check', 'Supplier spend and payables'],
                ['profit', 'Profit & loss', 'bi-graph-up-arrow', 'Income, COGS and expenses'],
                ['inventory', 'Inventory', 'bi-boxes', 'Stock levels and valuation'],
                ['dues', 'Dues', 'bi-person-dash', 'Outstanding customer and supplier balances'],
            ] as [$key, $label, $icon, $description])
                <div class="col-md-6">
                    <a href="{{ route('tenant.reports.show', $key) }}" class="card h-100 text-decoration-none text-body">
                        <div class="card-body d-flex gap-3">
                            <span class="stat-icon icon-primary"><i class="bi {{ $icon }}"></i></span>
                            <div>
                                <div class="fw-semibold">{{ $label }}</div>
                                <div class="text-muted small">{{ $description }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Top products · last 30 days</div>
            <div class="card-body">
                @forelse ($topProducts as $product)
                    <div class="d-flex justify-content-between align-items-center {{ ! $loop->last ? 'mb-2 pb-2 border-bottom' : '' }}">
                        <div class="min-w-0">
                            <div class="small fw-semibold text-truncate">{{ $product->product_name }}</div>
                            <div class="text-muted" style="font-size:.74rem;">{{ (float) $product->qty }} sold</div>
                        </div>
                        <span class="small fw-semibold">{{ format_money($product->revenue) }}</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No product sales yet.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">Low stock alerts</div>
            <div class="card-body">
                @forelse ($lowStock as $product)
                    <div class="d-flex justify-content-between align-items-center {{ ! $loop->last ? 'mb-2 pb-2 border-bottom' : '' }}">
                        <div class="min-w-0">
                            <div class="small fw-semibold text-truncate">{{ $product->name }}</div>
                            <div class="text-muted" style="font-size:.74rem;">{{ $product->sku }}</div>
                        </div>
                        <span class="badge badge-soft-danger">{{ (float) $product->stock_total }} left</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">All stock levels look healthy.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('reportChart');
    if (el && window.Chart) {
        new Chart(el, {
            type: 'bar',
            data: {
                labels: @json($monthly['labels']),
                datasets: [
                    { label: 'Sales', data: @json($monthly['sales']), backgroundColor: 'rgba(79,70,229,.7)', borderRadius: 6 },
                    { label: 'Expenses', data: @json($monthly['expenses']), backgroundColor: 'rgba(244,63,94,.6)', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,.14)' }, ticks: { callback: v => '{{ current_tenant()->currency_symbol }}' + v } }
                }
            }
        });
    }
});
</script>
@endpush
