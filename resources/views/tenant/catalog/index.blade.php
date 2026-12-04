@extends('layouts.tenant')

@section('title', $config['label'])
@section('heading', $config['label'])

@section('content')
<x-page-header :title="$config['label']" :subtitle="'Manage your '.strtolower($config['label'])">
    <a href="{{ route('tenant.catalog.create', $type) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add {{ strtolower($config['singular']) }}</a>
</x-page-header>

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name">
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Search</button></div>
            @if (request('search'))
                <div class="col-md-2"><a href="{{ route('tenant.catalog.index', $type) }}" class="btn btn-outline-secondary w-100">Clear</a></div>
            @endif
        </form>
    </div>

    @if ($items->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                <tr>
                    <th>Name</th>
                    @switch($type)
                        @case('categories')<th>Parent</th><th class="text-center">Products</th>@break
                        @case('brands')<th class="text-center">Products</th>@break
                        @case('units')<th>Short name</th><th class="text-center">Products</th>@break
                        @case('warehouses')<th>Code</th><th>Phone</th><th class="text-center">Stock lines</th>@break
                        @case('customer-groups')<th class="text-end">Discount</th><th class="text-center">Customers</th>@break
                        @case('expense-categories')<th class="text-center">Expenses</th>@break
                        @case('cash-registers')<th class="text-end">Opening</th><th class="text-end">Current balance</th><th class="text-center">Transactions</th>@break
                    @endswitch
                    @if (! in_array($type, ['customer-groups'], true))<th>Status</th>@endif
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $item->name }}</div>
                            @if ($type === 'categories' && $item->description)<div class="text-muted small">{{ Str::limit($item->description, 60) }}</div>@endif
                            @if ($type === 'warehouses' && $item->is_default)<span class="badge badge-soft-primary">Default</span>@endif
                        </td>
                        @switch($type)
                            @case('categories')
                                <td class="small">{{ $item->parent?->name ?? '—' }}</td>
                                <td class="text-center">{{ $item->products_count }}</td>
                            @break
                            @case('brands')
                                <td class="text-center">{{ $item->products_count }}</td>
                            @break
                            @case('units')
                                <td class="small">{{ $item->short_name }}</td>
                                <td class="text-center">{{ $item->products_count }}</td>
                            @break
                            @case('warehouses')
                                <td class="small">{{ $item->code ?? '—' }}</td>
                                <td class="small">{{ $item->phone ?? '—' }}</td>
                                <td class="text-center">{{ $item->stocks_count }}</td>
                            @break
                            @case('customer-groups')
                                <td class="text-end">{{ number_format((float) $item->discount_percent, 2) }}%</td>
                                <td class="text-center">{{ $item->customers_count }}</td>
                            @break
                            @case('expense-categories')
                                <td class="text-center">{{ $item->expenses_count }}</td>
                            @break
                            @case('cash-registers')
                                <td class="text-end">{{ format_money($item->opening_balance) }}</td>
                                <td class="text-end fw-semibold">{{ format_money($item->current_balance) }}</td>
                                <td class="text-center">{{ $item->transactions_count }}</td>
                            @break
                        @endswitch
                        @if (! in_array($type, ['customer-groups'], true))
                            <td><span class="badge badge-soft-{{ $item->status ? 'success' : 'secondary' }}">{{ $item->status ? 'Active' : 'Inactive' }}</span></td>
                        @endif
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tenant.catalog.edit', [$type, $item->id]) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('tenant.catalog.destroy', [$type, $item->id]) }}" onsubmit="return confirm('Delete this {{ strtolower($config['singular']) }}?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $items->links() }}</div>
    @else
        <x-empty :icon="$config['icon']" :title="'No '.strtolower($config['label']).' yet'" message="Create your first entry to get started.">
            <a href="{{ route('tenant.catalog.create', $type) }}" class="btn btn-primary btn-sm">Add {{ strtolower($config['singular']) }}</a>
        </x-empty>
    @endif
</div>
@endsection
