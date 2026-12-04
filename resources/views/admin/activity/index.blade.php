@extends('layouts.admin')

@section('title', 'Activity logs')
@section('heading', 'Activity logs')

@section('content')
<x-page-header title="Activity logs" subtitle="Audit trail of platform and tenant actions">
    <span class="badge badge-soft-primary align-self-center">{{ number_format($logs->total()) }} entries</span>
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Action or description">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tenant</label>
                <select name="tenant" class="form-select">
                    <option value="">All tenants</option>
                    @foreach ($tenants as $tenant)
                        <option value="{{ $tenant->id }}" @selected(request('tenant') == $tenant->id)>{{ $tenant->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.activity.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($logs->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Action</th><th>Description</th><th>User</th><th>Tenant</th><th>IP</th><th>When</th></tr></thead>
                <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td><code class="small">{{ $log->action }}</code></td>
                        <td class="small">{{ $log->description }}</td>
                        <td class="small">
                            <div>{{ $log->user?->name ?? 'System' }}</div>
                            <div class="text-muted">{{ $log->user?->email }}</div>
                        </td>
                        <td class="small">{{ $log->tenant?->name ?? '—' }}</td>
                        <td class="small text-muted">{{ $log->ip_address ?? '—' }}</td>
                        <td class="small text-muted" title="{{ $log->created_at }}">{{ $log->created_at?->diffForHumans() }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $logs->links() }}</div>
    @else
        <x-empty icon="bi-clock-history" title="No activity found" message="Actions on the platform will be recorded here." />
    @endif
</div>
@endsection
