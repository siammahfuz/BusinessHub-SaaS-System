@extends('layouts.tenant')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<x-page-header :title="'Good '.(now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening')).', '.str(auth()->user()->name)->before(' ')" :subtitle="$tenant->name.' · '.ucfirst($tenant->business_type ?? 'Business').' workspace'">
    <a href="{{ route('tenant.pos') }}" class="btn btn-primary"><i class="bi bi-lightning-charge-fill me-1"></i>Open POS</a>
    <a href="{{ route('tenant.sales.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>New sale</a>
</x-page-header>

@if ($subscription && $subscription->isTrialing() && $subscription->trial_ends_at && $subscription->trial_ends_at->diffInDays(now()) <= 5)
    <div class="alert alert-warning d-flex flex-wrap align-items-center gap-2">
        <i class="bi bi-hourglass-split"></i>
        <div>Your trial ends {{ $subscription->trial_ends_at->diffForHumans() }}. Choose a plan to keep your workspace active.</div>
        <a href="{{ route('tenant.billing.plans') }}" class="btn btn-sm btn-warning ms-auto">Choose a plan</a>
    </div>
@endif

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <x-stat label="Today's sales" :value="format_money($summary['today_sales'])" icon="bi-cash-coin" color="primary" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat label="This month" :value="format_money($summary['month_sales'])" icon="bi-graph-up-arrow" color="success" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat label="Customer due" :value="format_money($summary['customer_due'])" icon="bi-person-dash" color="warning" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat label="Inventory value" :value="format_money($summary['inventory_value'])" icon="bi-boxes" color="info" />
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-line me-2"></i>Sales trend · last 14 days</span>
                <a href="{{ route('tenant.reports.show', 'sales') }}" class="small">View report</a>
            </div>
            <div class="card-body">
                <div class="chart-wrap" style="height:270px;"><canvas id="salesTrend"></canvas></div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt-cutoff me-2"></i>Recent sales</span>
                <a href="{{ route('tenant.sales.index') }}" class="small">All sales</a>
            </div>
            @if ($recentSales->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Invoice</th><th>Customer</th><th>Date</th><th class="text-end">Total</th><th class="text-end">Due</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach ($recentSales as $sale)
                            <tr>
                                <td><a href="{{ route('tenant.sales.show', $sale) }}" class="fw-semibold">{{ $sale->invoice_no }}</a></td>
                                <td>{{ $sale->customer?->name ?? 'Walk-in customer' }}</td>
                                <td class="text-muted small">{{ format_date($sale->sale_date) }}</td>
                                <td class="text-end fw-semibold">{{ format_money($sale->total) }}</td>
                                <td class="text-end {{ (float) $sale->due > 0 ? 'text-danger' : 'text-muted' }}">{{ format_money($sale->due) }}</td>
                                <td><span class="badge badge-soft-{{ $sale->statusColor() }}">{{ $sale->paymentLabel() }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty icon="bi-receipt" title="No sales yet" message="Create your first sale to see it here.">
                    <a href="{{ route('tenant.sales.create') }}" class="btn btn-primary btn-sm">New sale</a>
                </x-empty>
            @endif
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity me-2"></i>Recent activity</span>
            </div>
            <div class="card-body">
                @forelse ($recentActivity as $log)
                    <div class="d-flex gap-3 {{ ! $loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                        <span class="stat-icon icon-primary flex-shrink-0"><i class="bi bi-clock-history"></i></span>
                        <div class="min-w-0">
                            <div class="small fw-semibold">{{ $log->description ?: $log->action }}</div>
                            <div class="text-muted" style="font-size:.76rem;">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0 small">No activity recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-credit-card me-2"></i>Subscription</div>
            <div class="card-body">
                @if ($subscription)
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-bold fs-5">{{ $subscription->plan?->name ?? 'Free' }}</div>
                            <div class="text-muted small">{{ ucfirst($subscription->billing_cycle) }} billing</div>
                        </div>
                        <span class="badge badge-soft-{{ $subscription->statusColor() }}">{{ ucfirst(str_replace('_', ' ', $subscription->status)) }}</span>
                    </div>
                    @if ($subscription->isTrialing())
                        <div class="alert alert-info py-2 small mb-3">Trial ends {{ format_date($subscription->trial_ends_at) }} ({{ $subscription->daysRemaining() }} days left).</div>
                    @elseif ($subscription->ends_at)
                        <div class="small text-muted mb-3">Renews/ends {{ format_date($subscription->ends_at) }}</div>
                    @endif
                @else
                    <p class="text-muted small">You are on the free plan.</p>
                @endif
                <a href="{{ route('tenant.billing.plans') }}" class="btn btn-outline-primary w-100 btn-sm">Manage plan</a>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-speedometer me-2"></i>Plan usage</div>
            <div class="card-body">
                @foreach (['products', 'customers', 'employees', 'warehouses'] as $metric)
                    @php $u = $usage[$metric]; @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ ucfirst($metric) }}</span>
                            <span class="text-muted">{{ $u['used'] }} / {{ $u['limit'] ?? '∞' }}</span>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar {{ $u['percent'] >= 90 ? 'bg-danger' : ($u['percent'] >= 70 ? 'bg-warning' : '') }}" style="width: {{ $u['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-trophy me-2"></i>Top products</span>
                <a href="{{ route('tenant.reports.show', 'profit') }}" class="small">Profit</a>
            </div>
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
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle me-2"></i>Low stock</span>
                <a href="{{ route('tenant.inventory.index', ['low' => 1]) }}" class="small">Manage</a>
            </div>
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
    const el = document.getElementById('salesTrend');
    if (el && window.Chart) {
        new Chart(el, {
            type: 'line',
            data: {
                labels: @json($salesChart['labels']),
                datasets: [{
                    label: 'Sales',
                    data: @json($salesChart['values']),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79,70,229,.10)',
                    fill: true, tension: .38, borderWidth: 2.5, pointRadius: 0
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,.14)' }, ticks: { callback: v => '{{ $tenant->currency_symbol }}' + v } }
                }
            }
        });
    }
});
</script>
@endpush
