@extends('layouts.tenant')

@section('title', 'Expenses')
@section('heading', 'Expenses')

@section('content')
<x-page-header title="Expenses" subtitle="Operating costs, supplier bills and overheads">
    @permission('expenses.create')
        <a href="{{ route('tenant.expenses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add expense</a>
    @endpermission
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-4"><x-stat label="Total in range" :value="format_money($total)" icon="bi-wallet2" color="primary" /></div>
    <div class="col-sm-6 col-xl-4"><x-stat label="Records" :value="$expenses->total()" icon="bi-receipt" color="info" /></div>
    <div class="col-sm-6 col-xl-4"><x-stat label="Categories" :value="$categories->count()" icon="bi-tags" color="success" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Reference or note">
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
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
            <div class="col-md-1 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($expenses->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Reference</th><th>Category</th><th>Date</th><th>Warehouse</th><th>Method</th><th class="text-end">Amount</th><th>Note</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($expenses as $expense)
                    <tr>
                        <td class="fw-semibold">{{ $expense->reference_no }}</td>
                        <td>{{ $expense->category?->name ?? 'Uncategorized' }}</td>
                        <td class="small text-muted">{{ format_date($expense->expense_date) }}</td>
                        <td class="small">{{ $expense->warehouse?->name ?? '—' }}</td>
                        <td class="small text-capitalize">{{ $expense->payment_method }}</td>
                        <td class="text-end fw-semibold">{{ format_money($expense->amount) }}</td>
                        <td class="small text-muted text-truncate" style="max-width:220px;">{{ $expense->note ?? '—' }}</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                @permission('expenses.update')
                                    <a href="{{ route('tenant.expenses.edit', $expense) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                @endpermission
                                @permission('expenses.delete')
                                    <form method="POST" action="{{ route('tenant.expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endpermission
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $expenses->links() }}</div>
    @else
        <x-empty icon="bi-wallet2" title="No expenses found" message="Track rent, salaries, utilities and other operating costs here.">
            @permission('expenses.create')
                <a href="{{ route('tenant.expenses.create') }}" class="btn btn-primary btn-sm">Add expense</a>
            @endpermission
        </x-empty>
    @endif
</div>
@endsection
