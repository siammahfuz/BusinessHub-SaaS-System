@extends('layouts.admin')

@section('title', $tenant->name)
@section('heading', 'Tenant details')

@section('content')
<x-page-header :title="$tenant->name" :subtitle="$tenant->email.' · '.$tenant->slug">
    <a href="{{ route('admin.tenants.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <a href="{{ route('admin.tenants.edit', $tenant) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit tenant</a>
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Total sales" :value="format_money($stats['total_sales'])" icon="bi-cash-stack" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Net profit" :value="format_money($stats['net_profit'])" icon="bi-graph-up" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Inventory value" :value="format_money($stats['inventory_value'])" icon="bi-boxes" color="info" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Customer dues" :value="format_money($stats['customer_due'])" icon="bi-person-dash" color="warning" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-bar-chart-line me-2"></i>Sales vs expenses · last 12 months</div>
            <div class="card-body"><div class="chart-wrap" style="height:280px;"><canvas id="tenantChart"></canvas></div></div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4"><x-stat label="Products" :value="$stats['products']" icon="bi-box-seam" color="primary" /></div>
            <div class="col-md-4"><x-stat label="Customers" :value="$stats['customers']" icon="bi-people" color="success" /></div>
            <div class="col-md-4"><x-stat label="Employees" :value="$stats['employees']" icon="bi-person-badge" color="info" /></div>
            <div class="col-md-4"><x-stat label="Suppliers" :value="$stats['suppliers']" icon="bi-truck" color="primary" /></div>
            <div class="col-md-4"><x-stat label="Warehouses" :value="$stats['warehouses']" icon="bi-buildings" color="success" /></div>
            <div class="col-md-4"><x-stat label="Low stock" :value="$stats['low_stock_count']" icon="bi-exclamation-triangle" color="warning" /></div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Users</span>
                <span class="badge badge-soft-primary">{{ $tenant->users->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>User</th><th>Role</th><th>Status</th><th>Joined</th></tr></thead>
                    <tbody>
                    @foreach ($tenant->users as $user)
                        <tr>
                            <td>
                                <div class="fw-semibold small">{{ $user->name }}</div>
                                <div class="text-muted small">{{ $user->email }}</div>
                            </td>
                            <td class="small">{{ $user->roles->first()?->name ?? '—' }}</td>
                            <td><span class="badge badge-soft-{{ $user->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($user->status) }}</span></td>
                            <td class="small text-muted">{{ format_date($user->created_at) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Recent invoices</span>
                        <span class="small text-muted">{{ $tenant->invoices->count() }}</span>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse ($tenant->invoices as $invoice)
                            <a href="{{ route('admin.invoices.show', $invoice) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">{{ $invoice->number }}</div>
                                    <div class="text-muted" style="font-size:.74rem;">{{ format_date($invoice->issued_at) }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="small fw-semibold">{{ format_money($invoice->total) }}</div>
                                    <span class="badge badge-soft-{{ $invoice->statusColor() }}">{{ ucfirst($invoice->status) }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="list-group-item text-muted small">No invoices yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Recent payments</span>
                        <span class="small text-muted">{{ $tenant->payments->count() }}</span>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse ($tenant->payments as $payment)
                            <a href="{{ route('admin.payments.show', $payment) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small text-capitalize">{{ $payment->gateway }}</div>
                                    <div class="text-muted" style="font-size:.74rem;">{{ format_date($payment->created_at) }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="small fw-semibold">{{ format_money($payment->amount) }}</div>
                                    <span class="badge badge-soft-{{ $payment->statusColor() }}">{{ ucfirst($payment->status) }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="list-group-item text-muted small">No payments yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Workspace</div>
            <div class="card-body">
                @foreach ([
                    ['Status', $tenant->statusLabel()],
                    ['Business type', ucfirst($tenant->business_type ?? '—')],
                    ['Country', $tenant->country ?? '—'],
                    ['Currency', $tenant->currency.' ('.$tenant->currency_symbol.')'],
                    ['Timezone', $tenant->timezone],
                    ['Created', format_date($tenant->created_at)],
                    ['Owner', $tenant->owner?->name ?? '—'],
                ] as [$label, $value])
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">{{ $label }}</span>
                        <span class="small fw-semibold text-end">{{ $value }}</span>
                    </div>
                @endforeach
                @if ($tenant->suspension_reason)
                    <div class="alert alert-danger small mt-3 mb-0">{{ $tenant->suspension_reason }}</div>
                @endif
                <form method="POST" action="{{ route('admin.tenants.workspace', $tenant) }}" class="mt-3">
                    @csrf
                    <button class="btn btn-outline-dark w-100"><i class="bi bi-box-arrow-up-right me-1"></i>Open workspace</button>
                </form>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Subscription</div>
            <div class="card-body">
                @if ($tenant->activeSubscription)
                    @php $sub = $tenant->activeSubscription; @endphp
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted small">Plan</span><span class="fw-semibold small">{{ $sub->plan?->name }}</span></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted small">Status</span><span class="badge badge-soft-{{ $sub->statusColor() }}">{{ ucfirst($sub->status) }}</span></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted small">Cycle</span><span class="small text-capitalize">{{ $sub->billing_cycle }}</span></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted small">Amount</span><span class="small">{{ format_money($sub->amount) }}</span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted small">Ends</span><span class="small">{{ format_date($sub->ends_at) }}</span></div>
                    <a href="{{ route('admin.subscriptions.show', $sub) }}" class="btn btn-outline-primary btn-sm w-100 mt-3">Manage subscription</a>
                @else
                    <p class="text-muted small mb-0">No active subscription.</p>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Change plan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.tenants.change-plan', $tenant) }}">
                    @csrf
                    <div class="mb-2">
                        <select name="plan_id" class="form-select form-select-sm" required>
                            @foreach (\App\Models\Plan::where('is_active', true)->orderBy('sort_order')->get() as $plan)
                                <option value="{{ $plan->id }}" @selected($tenant->activeSubscription?->plan_id == $plan->id)>{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <select name="billing_cycle" class="form-select form-select-sm">
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                        </select>
                    </div>
                    <button class="btn btn-primary btn-sm w-100">Apply plan</button>
                </form>
                <hr>
                <form method="POST" action="{{ route('admin.tenants.extend', $tenant) }}" class="d-flex gap-2">
                    @csrf
                    <input type="number" name="days" min="1" max="3650" value="30" class="form-control form-control-sm" required>
                    <button class="btn btn-outline-primary btn-sm text-nowrap">Extend</button>
                </form>
            </div>
        </div>

        <div class="card border-danger-subtle">
            <div class="card-header text-danger">Access control</div>
            <div class="card-body">
                @if ($tenant->isSuspended())
                    <form method="POST" action="{{ route('admin.tenants.activate', $tenant) }}">
                        @csrf
                        <button class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Reactivate workspace</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.tenants.suspend', $tenant) }}">
                        @csrf
                        <div class="mb-2">
                            <input type="text" name="reason" class="form-control form-control-sm" placeholder="Reason for suspension" required>
                        </div>
                        <button class="btn btn-outline-danger w-100" onclick="return confirm('Suspend this tenant? They will lose access immediately.');"><i class="bi bi-slash-circle me-1"></i>Suspend tenant</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('tenantChart');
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
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,.14)' } } }
            }
        });
    }
});
</script>
@endpush
