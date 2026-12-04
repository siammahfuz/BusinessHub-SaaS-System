@extends('layouts.admin')

@section('title', 'Platform reports')
@section('heading', 'Platform reports')

@section('content')
<x-page-header title="Platform reports" subtitle="Revenue, growth and plan performance">
    <button type="button" class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">From</label>
                <input type="date" name="from" value="{{ $from?->toDateString() }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">To</label>
                <input type="date" name="to" value="{{ $to?->toDateString() }}" class="form-control">
            </div>
            <div class="col-md-4 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Apply range</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Revenue in range" :value="format_money($summary['revenue'])" icon="bi-cash-stack" color="success" :meta="'Lifetime ' . format_money($summary['lifetime_revenue'])" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Total tenants" :value="number_format($summary['tenants'])" icon="bi-buildings" color="primary" :meta="$summary['active_tenants'].' active · ' . $summary['suspended_tenants'] . ' suspended'" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Tenant users" :value="number_format($summary['users'])" icon="bi-people" color="info" :meta="$summary['active_subscriptions'].' active subscriptions'" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Outstanding invoices" :value="format_money($summary['outstanding'])" icon="bi-receipt-cutoff" color="warning" :meta="$summary['churn'].' cancelled or expired'" /></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up me-2"></i>Revenue</span>
                <span class="small text-muted">{{ $from?->format('M j, Y') }} – {{ $to?->format('M j, Y') }}</span>
            </div>
            <div class="card-body"><div class="chart-wrap" style="height:300px;"><canvas id="revenueChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-person-plus me-2"></i>New tenants</div>
            <div class="card-body"><div class="chart-wrap" style="height:300px;"><canvas id="signupChart"></canvas></div></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-layers me-2"></i>Plan performance</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Plan</th><th class="text-end">Active</th><th class="text-end">Monthly value</th><th class="text-end">Monthly</th></tr></thead>
                        <tbody>
                        @forelse ($planBreakdown as $plan)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $plan->name }}</div>
                                    <div class="text-muted small">{{ $plan->is_active ? 'Active' : 'Inactive' }}</div>
                                </td>
                                <td class="text-end">{{ $plan->active_count }}</td>
                                <td class="text-end fw-semibold">{{ format_money($plan->mrr ?? 0) }}</td>
                                <td class="text-end small text-muted">{{ format_money($plan->monthly_price) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted small">No plans configured.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-trophy me-2"></i>Top tenants by revenue</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Tenant</th><th class="text-end">Users</th><th class="text-end">Revenue</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse ($topTenants as $tenant)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.tenants.show', $tenant) }}" class="fw-semibold text-body text-decoration-none">{{ $tenant->name }}</a>
                                    <div class="text-muted small">{{ $tenant->email }}</div>
                                </td>
                                <td class="text-end">{{ $tenant->users_count }}</td>
                                <td class="text-end fw-semibold">{{ format_money($tenant->revenue ?? 0) }}</td>
                                <td><span class="badge badge-soft-{{ $tenant->statusColor() }}">{{ $tenant->statusLabel() }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted small">No tenant revenue yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;

    const revenue = document.getElementById('revenueChart');
    if (revenue) {
        new Chart(revenue, {
            type: 'line',
            data: {
                labels: @json($months),
                datasets: [{ label: 'Revenue', data: @json($revenue), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,.12)', fill: true, tension: .35, borderWidth: 2.5, pointRadius: 0 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,.14)' } } }
            }
        });
    }

    const signups = document.getElementById('signupChart');
    if (signups) {
        new Chart(signups, {
            type: 'bar',
            data: {
                labels: @json($months),
                datasets: [{ label: 'New tenants', data: @json($signups), backgroundColor: 'rgba(79,70,229,.7)', borderRadius: 6 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(148,163,184,.14)' } } }
            }
        });
    }
});
</script>
@endpush
