@extends('layouts.tenant')

@section('title', 'Transactions')
@section('heading', 'Financial transactions')

@section('content')
<x-page-header title="Transactions" subtitle="Money in and money out across your business">
    <a href="{{ route('tenant.finance.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Finance</a>
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6"><x-stat label="Money in" :value="format_money($totals['in'])" icon="bi-arrow-down-circle" color="success" /></div>
    <div class="col-sm-6"><x-stat label="Money out" :value="format_money($totals['out'])" icon="bi-arrow-up-circle" color="danger" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">All types</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('tenant.finance.transactions') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($transactions->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Date</th><th>Type</th><th>Category</th><th>Description</th><th>Method</th><th>By</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
                @foreach ($transactions as $transaction)
                    @php $isIn = in_array($transaction->type, ['payment_received', 'sale', 'other_income']); @endphp
                    <tr>
                        <td class="small text-muted">{{ format_date($transaction->transaction_date) }}</td>
                        <td><span class="badge badge-soft-{{ $isIn ? 'success' : 'danger' }}">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</span></td>
                        <td class="small">{{ $transaction->category ?? '—' }}</td>
                        <td class="small">{{ $transaction->description ?? '—' }}</td>
                        <td class="small text-capitalize">{{ $transaction->payment_method ?? '—' }}</td>
                        <td class="small">{{ $transaction->user?->name ?? 'System' }}</td>
                        <td class="text-end fw-semibold {{ $isIn ? 'text-success' : 'text-danger' }}">{{ $isIn ? '+' : '-' }}{{ format_money($transaction->amount) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $transactions->links() }}</div>
    @else
        <x-empty icon="bi-list-ul" title="No transactions found" message="Adjust the filters or start recording sales and expenses." />
    @endif
</div>
@endsection
