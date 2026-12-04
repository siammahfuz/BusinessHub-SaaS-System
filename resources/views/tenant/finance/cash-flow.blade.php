@extends('layouts.tenant')

@section('title', 'Cash flow')
@section('heading', 'Cash flow')

@section('content')
<x-page-header title="Cash flow" subtitle="Daily money in and money out">
    <a href="{{ route('tenant.finance.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Finance</a>
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-4"><x-stat label="Total in" :value="format_money($totalIn)" icon="bi-arrow-down-circle" color="success" /></div>
    <div class="col-sm-4"><x-stat label="Total out" :value="format_money($totalOut)" icon="bi-arrow-up-circle" color="danger" /></div>
    <div class="col-sm-4"><x-stat label="Net cash flow" :value="format_money($totalIn - $totalOut)" icon="bi-cash-stack" color="primary" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">From</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">To</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary"><i class="bi bi-search me-1"></i>Apply range</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($rows->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Date</th><th class="text-end">Cash in</th><th class="text-end">Cash out</th><th class="text-end">Net</th></tr></thead>
                <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td>{{ format_date($row->transaction_date) }}</td>
                        <td class="text-end text-success">{{ format_money($row->cash_in) }}</td>
                        <td class="text-end text-danger">{{ format_money($row->cash_out) }}</td>
                        <td class="text-end fw-semibold {{ ((float) $row->cash_in - (float) $row->cash_out) >= 0 ? 'text-success' : 'text-danger' }}">{{ format_money((float) $row->cash_in - (float) $row->cash_out) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr><th>Total</th><th class="text-end">{{ format_money($totalIn) }}</th><th class="text-end">{{ format_money($totalOut) }}</th><th class="text-end">{{ format_money($totalIn - $totalOut) }}</th></tr>
                </tfoot>
            </table>
        </div>
    @else
        <x-empty icon="bi-cash-stack" title="No cash flow in this period" message="Record sales, purchase payments and expenses to see daily cash movement." />
    @endif
</div>
@endsection
