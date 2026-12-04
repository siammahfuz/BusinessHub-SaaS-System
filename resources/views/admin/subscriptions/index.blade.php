@extends('layouts.admin')

@section('title', 'Subscriptions')
@section('heading', 'Subscriptions')

@section('content')
<x-page-header title="Subscriptions" subtitle="Track plan assignments, renewals and lifecycle" />

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Active" :value="$summary['active']" icon="bi-check-circle" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Trialing" :value="$summary['trialing']" icon="bi-hourglass-split" color="info" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Past due" :value="$summary['past_due']" icon="bi-exclamation-circle" color="warning" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Expired" :value="$summary['expired']" icon="bi-x-circle" color="danger" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search tenant</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tenant name or email">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (['pending' => 'Pending', 'trialing' => 'Trialing', 'active' => 'Active', 'past_due' => 'Past due', 'cancelled' => 'Cancelled', 'expired' => 'Expired'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Plan</label>
                <select name="plan" class="form-select">
                    <option value="">All plans</option>
                    @foreach ($plans as $plan)
                        <option value="{{ $plan->id }}" @selected(request('plan') == $plan->id)>{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($subscriptions->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Tenant</th><th>Plan</th><th>Cycle</th><th class="text-end">Amount</th><th>Started</th><th>Ends</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($subscriptions as $subscription)
                    <tr>
                        <td>
                            @if ($subscription->tenant)
                                <a href="{{ route('admin.tenants.show', $subscription->tenant) }}" class="fw-semibold text-body text-decoration-none">{{ $subscription->tenant->name }}</a>
                                <div class="text-muted small">{{ $subscription->tenant->email }}</div>
                            @else
                                <span class="text-muted">Deleted tenant</span>
                            @endif
                        </td>
                        <td><span class="badge badge-soft-primary">{{ $subscription->plan?->name ?? '—' }}</span></td>
                        <td class="small text-capitalize">{{ $subscription->billing_cycle }}</td>
                        <td class="text-end fw-semibold">{{ format_money($subscription->amount) }}</td>
                        <td class="small text-muted">{{ format_date($subscription->starts_at) }}</td>
                        <td class="small text-muted">{{ format_date($subscription->ends_at) }}</td>
                        <td><span class="badge badge-soft-{{ $subscription->statusColor() }}">{{ ucfirst(str_replace('_', ' ', $subscription->status)) }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.subscriptions.show', $subscription) }}" class="btn btn-sm btn-outline-secondary">View</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $subscriptions->links() }}</div>
    @else
        <x-empty icon="bi-arrow-repeat" title="No subscriptions found" message="Subscriptions appear when tenants choose a plan." />
    @endif
</div>
@endsection
