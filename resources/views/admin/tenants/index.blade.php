@extends('layouts.admin')

@section('title', 'Tenants')
@section('heading', 'Tenants')

@section('content')
<x-page-header title="Tenants" subtitle="Every business workspace on the platform" />

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, email or slug">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (['trial' => 'Trial', 'active' => 'Active', 'suspended' => 'Suspended', 'expired' => 'Expired', 'cancelled' => 'Cancelled'] as $value => $label)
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
                <a href="{{ route('admin.tenants.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($tenants->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Tenant</th><th>Owner</th><th>Plan</th><th class="text-end">Users</th><th class="text-end">Sales</th><th>Created</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($tenants as $tenant)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <x-avatar :name="$tenant->name" :image="$tenant->logo" />
                                <div class="min-w-0">
                                    <a href="{{ route('admin.tenants.show', $tenant) }}" class="fw-semibold text-body text-decoration-none">{{ $tenant->name }}</a>
                                    <div class="text-muted small">{{ $tenant->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <div>{{ $tenant->owner?->name ?? '—' }}</div>
                            <div class="text-muted">{{ $tenant->owner?->email }}</div>
                        </td>
                        <td>
                            @if ($tenant->activeSubscription?->plan)
                                <span class="badge badge-soft-primary">{{ $tenant->activeSubscription->plan->name }}</span>
                            @else
                                <span class="text-muted small">No plan</span>
                            @endif
                        </td>
                        <td class="text-end">{{ $tenant->users_count }}</td>
                        <td class="text-end">{{ $tenant->sales_count }}</td>
                        <td class="small text-muted">{{ format_date($tenant->created_at) }}</td>
                        <td><span class="badge badge-soft-{{ $tenant->statusColor() }}">{{ $tenant->statusLabel() }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.tenants.show', $tenant) }}" class="btn btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.tenants.edit', $tenant) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.tenants.workspace', $tenant) }}">
                                    @csrf
                                    <button class="btn btn-outline-dark" title="Open workspace" type="submit"><i class="bi bi-box-arrow-up-right"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $tenants->links() }}</div>
    @else
        <x-empty icon="bi-buildings" title="No tenants found" message="Try adjusting the filters or wait for new registrations." />
    @endif
</div>
@endsection
