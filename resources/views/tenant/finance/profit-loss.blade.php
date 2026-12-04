@extends('layouts.tenant')

@section('title', 'Profit & loss')
@section('heading', 'Profit & loss')

@section('content')
<x-page-header title="Profit & loss" subtitle="Income, cost of goods sold and operating expenses">
    <a href="{{ route('tenant.finance.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Finance</a>
</x-page-header>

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

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Statement · {{ format_date($from) }} – {{ format_date($to) }}</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <tbody>
                    <tr><td>Revenue (sales)</td><td class="text-end fw-semibold">{{ format_money($summary['income']) }}</td></tr>
                    <tr><td class="text-muted">Cost of goods sold</td><td class="text-end text-muted">-{{ format_money($summary['cogs']) }}</td></tr>
                    <tr class="table-light"><td class="fw-bold">Gross profit</td><td class="text-end fw-bold">{{ format_money($summary['gross_profit']) }}</td></tr>
                    <tr><td class="pt-3">Operating expenses</td><td class="text-end pt-3">-{{ format_money($summary['expenses']) }}</td></tr>
                    @foreach ($expensesByCategory as $row)
                        <tr>
                            <td class="text-muted small ps-4">{{ $row->category ?: 'Uncategorized' }}</td>
                            <td class="text-end small text-muted">{{ format_money($row->total) }}</td>
                        </tr>
                    @endforeach
                    <tr class="table-light"><td class="fw-bold">Net profit</td><td class="text-end fw-bold {{ (float) $summary['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">{{ format_money($summary['net_profit']) }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="row g-3">
            <div class="col-12"><x-stat label="Gross margin" :value="((float) $summary['income'] > 0 ? round((float) $summary['gross_profit'] / (float) $summary['income'] * 100, 1) : 0).'%'" icon="bi-percent" color="primary" /></div>
            <div class="col-12"><x-stat label="Net margin" :value="((float) $summary['income'] > 0 ? round((float) $summary['net_profit'] / (float) $summary['income'] * 100, 1) : 0).'%'" icon="bi-graph-up" color="success" /></div>
            <div class="col-12"><x-stat label="Purchases" :value="format_money($summary['purchases'])" icon="bi-bag-check" color="info" /></div>
        </div>
    </div>
</div>
@endsection
