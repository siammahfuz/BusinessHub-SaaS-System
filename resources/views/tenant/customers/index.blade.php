@extends('layouts.tenant')

@section('title', 'Customers')
@section('heading', 'Customers')

@section('content')
<x-page-header title="Customers" :subtitle="'Manage customer records and balances · '.$customers->total().' customers'">
    @permission('customers.create')
        <a href="{{ route('tenant.customers.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Add customer</a>
    @endpermission
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, email, phone or company">
            </div>
            <div class="col-md-4">
                <label class="form-label">Customer group</label>
                <select name="group" class="form-select">
                    <option value="">All groups</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" @selected(request('group') == $group->id)>{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('tenant.customers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($customers->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Customer</th><th>Contact</th><th>Group</th><th class="text-center">Orders</th><th class="text-end">Total sales</th><th class="text-end">Due</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($customers as $customer)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <x-avatar :name="$customer->name" />
                                <div>
                                    <a href="{{ route('tenant.customers.show', $customer) }}" class="fw-semibold text-body d-block">{{ $customer->name }}</a>
                                    <span class="text-muted small">{{ $customer->company ?? '—' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <div>{{ $customer->email ?? '—' }}</div>
                            <div class="text-muted">{{ $customer->phone ?? '—' }}</div>
                        </td>
                        <td class="small">{{ $customer->group?->name ?? '—' }}</td>
                        <td class="text-center">{{ $customer->sales_count }}</td>
                        <td class="text-end">{{ format_money($customer->total_sales) }}</td>
                        <td class="text-end fw-semibold {{ (float) ($customer->total_due ?? 0) > 0 ? 'text-danger' : '' }}">{{ format_money($customer->total_due) }}</td>
                        <td><span class="badge badge-soft-{{ $customer->status ? 'success' : 'secondary' }}">{{ $customer->status ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tenant.customers.show', $customer) }}" class="btn btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                                @permission('customers.update')
                                    <a href="{{ route('tenant.customers.edit', $customer) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                @endpermission
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $customers->links() }}</div>
    @else
        <x-empty icon="bi-people" title="No customers yet" message="Add customers to track sales, dues and purchase history.">
            @permission('customers.create')
                <a href="{{ route('tenant.customers.create') }}" class="btn btn-primary btn-sm">Add your first customer</a>
            @endpermission
        </x-empty>
    @endif
</div>
@endsection
