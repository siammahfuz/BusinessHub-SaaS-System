@extends('layouts.tenant')

@section('title', 'Suppliers')
@section('heading', 'Suppliers')

@section('content')
<x-page-header title="Suppliers" :subtitle="'Manage vendors and purchase balances · '.$suppliers->total().' suppliers'">
    @permission('suppliers.create')
        <a href="{{ route('tenant.suppliers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add supplier</a>
    @endpermission
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, email, phone or company">
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search me-1"></i>Search</button>
                <a href="{{ route('tenant.suppliers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($suppliers->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                <tr>
                    <th>Supplier</th><th>Contact</th><th class="text-center">Orders</th>
                    <th class="text-end">Purchases</th><th class="text-end">Due</th><th>Status</th><th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($suppliers as $supplier)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <x-avatar :name="$supplier->name" />
                                <div>
                                    <a href="{{ route('tenant.suppliers.show', $supplier) }}" class="fw-semibold text-body d-block">{{ $supplier->name }}</a>
                                    <span class="text-muted small">{{ $supplier->company ?? '—' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <div>{{ $supplier->email ?? '—' }}</div>
                            <div class="text-muted">{{ $supplier->phone ?? '—' }}</div>
                        </td>
                        <td class="text-center">{{ $supplier->purchases_count }}</td>
                        <td class="text-end">{{ format_money($supplier->total_purchases) }}</td>
                        <td class="text-end fw-semibold {{ (float) ($supplier->total_due ?? 0) > 0 ? 'text-danger' : '' }}">{{ format_money($supplier->total_due) }}</td>
                        <td><span class="badge badge-soft-{{ $supplier->status ? 'success' : 'secondary' }}">{{ $supplier->status ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tenant.suppliers.show', $supplier) }}" class="btn btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                                @permission('suppliers.update')
                                    <a href="{{ route('tenant.suppliers.edit', $supplier) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                @endpermission
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $suppliers->links() }}</div>
    @else
        <x-empty icon="bi-truck" title="No suppliers yet" message="Add suppliers to track purchases, payments and balances.">
            @permission('suppliers.create')
                <a href="{{ route('tenant.suppliers.create') }}" class="btn btn-primary btn-sm">Add your first supplier</a>
            @endpermission
        </x-empty>
    @endif
</div>
@endsection
