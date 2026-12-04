@extends('layouts.admin')

@section('title', 'Platform dashboard')
@section('heading', 'Platform overview')

@section('content')
<x-page-header title="Platform overview" subtitle="Tenants, revenue and support at a glance">
    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-primary"><i class="bi bi-file-earmark-bar-graph me-1"></i>Reports</a>
    <a href="{{ route('admin.tenants.index') }}" class="btn btn-primary"><i class="bi bi-buildings me-1"></i>Manage tenants</a>
</x-page-header>

@if ($pendingPayments > 0)
    <div class="alert alert-warning d-flex flex-wrap align-items-center gap-2">
        <i class="bi bi-hourglass-split"></i>
        <div>{{ $pendingPayments }} payment{{ $pendingPayments === 1 ? '' : 's' }} awaiting approval worth {{ format_money($pendingAmount) }}.</div>
        <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="btn btn-sm btn-warning ms-auto">Review payments</a>
    </div>
@endif

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Total tenants" :value="number_format($totalTenants)" icon="bi-buildings" color="primary" :meta="($tenantCounts['active'] ?? 0).' active · '.($tenantCounts['trial'] ?? 0).' trial'" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Monthly recurring revenue" :value="format_money($mrr)" icon="bi-cash-stack" color="success" :meta="$activeSubscriptions.' active subscriptions'" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Lifetime revenue" :value="format_money($paidRevenue)" icon="bi-graph-up-arrow" color="info" :meta="format_money($invoiceDue).' outstanding'" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Open tickets" :value="number_format($openTickets)" icon="bi-life-preserver" color="warning" :meta="$totalUsers.' tenant users'" /></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up me-2"></i>Tenant growth</span>
                <span class="small text-muted">Last 12 months</span>
            </div>
            <div class="card-body">
                <div class="chart-wrap" style="height:280px;"><canvas id="growthChart"></canvas></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-2"></i>Plan distribution</div>
            <div class="card-body">
                <div class="chart-wrap" style="height:180px;"><canvas id="planChart"></canvas></div>
                <div class="mt-3">
                    @foreach ($planDistribution as $plan)
                        <div class="d-flex justify-content-between small py-1">
                            <span><span class="badge badge-soft-primary me-1">{{ $plan->active_count }}</span>{{ $plan->name }}</span>
                            <span class="text-muted">{{ $plan->active_count }} active</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Newest tenants</span>
                <a href="{{ route('admin.tenants.index') }}" class="small">View all</a>
            </div>
            @if ($recentTenants->count())
                <div class="list-group list-group-flush">
                    @foreach ($recentTenants as $tenant)
                        <a href="{{ route('admin.tenants.show', $tenant) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div class="min-w-0">
                                <div class="fw-semibold small text-truncate">{{ $tenant->name }}</div>
                                <div class="text-muted" style="font-size:.74rem;">{{ $tenant->owner?->email ?? $tenant->email }}</div>
                            </div>
                            <span class="badge badge-soft-{{ $tenant->statusColor() }}">{{ $tenant->statusLabel() }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty icon="bi-buildings" title="No tenants yet" message="New registrations will appear here." />
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent payments</span>
                <a href="{{ route('admin.payments.index') }}" class="small">View all</a>
            </div>
            @if ($recentPayments->count())
                <div class="list-group list-group-flush">
                    @foreach ($recentPayments as $payment)
                        <a href="{{ route('admin.payments.show', $payment) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div class="min-w-0">
                                <div class="fw-semibold small text-truncate">{{ $payment->tenant?->name ?? 'Tenant' }}</div>
                                <div class="text-muted text-capitalize" style="font-size:.74rem;">{{ $payment->gateway }} · {{ format_date($payment->created_at) }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold small">{{ format_money($payment->amount) }}</div>
                                <span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty icon="bi-credit-card" title="No payments yet" message="Subscription payments will appear here." />
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent tickets</span>
                <a href="{{ route('admin.support.index') }}" class="small">View all</a>
            </div>
            @if ($recentTickets->count())
                <div class="list-group list-group-flush">
                    @foreach ($recentTickets as $ticket)
                        <a href="{{ route('admin.support.show', $ticket) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="min-w-0">
                                    <div class="fw-semibold small text-truncate">{{ $ticket->subject }}</div>
                                    <div class="text-muted text-truncate" style="font-size:.74rem;">{{ $ticket->tenant?->name ?? 'Platform' }} · {{ $ticket->ticket_no }}</div>
                                </div>
                                <span class="badge badge-soft-{{ $ticket->statusColor() }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty icon="bi-life-preserver" title="No tickets" message="Support requests will appear here." />
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const growth = document.getElementById('growthChart');
    if (growth && window.Chart) {
        new Chart(growth, {
            type: 'line',
            data: {
                labels: @json($growth['labels']),
                datasets: [{ label: 'New tenants', data: @json($growth['values']), borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,.12)', fill: true, tension: .35, borderWidth: 2.5, pointRadius: 0 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(148,163,184,.14)' } } }
            }
        });
    }

    const plan = document.getElementById('planChart');
    if (plan && window.Chart) {
        new Chart(plan, {
            type: 'doughnut',
            data: {
                labels: @json($planDistribution->pluck('name')),
                datasets: [{ data: @json($planDistribution->pluck('active_count')), backgroundColor: ['#94a3b8','#6366f1','#4f46e5','#0ea5e9','#10b981'], borderWidth: 0 }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } }
        });
    }
});
</script>
@endpush
