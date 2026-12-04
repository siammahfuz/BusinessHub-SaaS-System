@extends('layouts.tenant')

@section('title', 'Finance')
@section('heading', 'Finance')

@section('content')
<x-page-header title="Finance" subtitle="Cash position, profit and expense breakdown for {{ format_date($from) }} – {{ format_date($to) }}">
    <a href="{{ route('tenant.finance.transactions') }}" class="btn btn-outline-primary"><i class="bi bi-list-ul me-1"></i>Transactions</a>
    <a href="{{ route('tenant.finance.profit-loss') }}" class="btn btn-primary"><i class="bi bi-graph-up me-1"></i>Profit &amp; loss</a>
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Income" :value="format_money($summary['income'])" icon="bi-arrow-down-circle" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Expenses" :value="format_money($summary['expenses'])" icon="bi-arrow-up-circle" color="danger" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Gross profit" :value="format_money($summary['gross_profit'])" icon="bi-graph-up" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Net profit" :value="format_money($summary['net_profit'])" icon="bi-cash-stack" color="info" /></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-wallet2 me-2"></i>Cash position</span>
                <span class="small text-muted">{{ format_date($from) }} – {{ format_date($to) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-success-subtle">
                            <div class="small text-success-emphasis">Cash in</div>
                            <div class="fs-4 fw-bold text-success-emphasis">{{ format_money($summary['cash_in']) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-danger-subtle">
                            <div class="small text-danger-emphasis">Cash out</div>
                            <div class="fs-4 fw-bold text-danger-emphasis">{{ format_money($summary['cash_out']) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-primary-subtle">
                            <div class="small text-primary-emphasis">Net cash</div>
                            <div class="fs-4 fw-bold text-primary-emphasis">{{ format_money($summary['net_cash']) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent transactions</span>
                <a href="{{ route('tenant.finance.transactions') }}" class="small">View all</a>
            </div>
            @if ($transactions->count())
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Date</th><th>Type</th><th>Description</th><th>By</th><th class="text-end">Amount</th></tr></thead>
                        <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td class="small text-muted">{{ format_date($transaction->transaction_date) }}</td>
                                <td><span class="badge badge-soft-{{ in_array($transaction->type, ['payment_received', 'sale', 'other_income']) ? 'success' : 'danger' }}">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</span></td>
                                <td class="small">{{ $transaction->description ?? $transaction->category ?? '—' }}</td>
                                <td class="small">{{ $transaction->user?->name ?? 'System' }}</td>
                                <td class="text-end fw-semibold">{{ format_money($transaction->amount) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty icon="bi-receipt" title="No transactions yet" message="Cash movements appear here when you record sales, purchases and expenses." />
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Expense breakdown</div>
            <div class="card-body">
                @forelse ($expenseBreakdown as $row)
                    @php $max = max(1, (float) $expenseBreakdown->max('total')); $pct = round((float) $row->total / $max * 100); @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $row->category ?: 'Uncategorized' }}</span>
                            <span class="text-muted">{{ format_money($row->total) }}</span>
                        </div>
                        <div class="progress" style="height:6px;"><div class="progress-bar bg-danger" style="width:{{ $pct }}%"></div></div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No expenses in this period.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">Cash registers</div>
            <div class="list-group list-group-flush">
                @forelse ($registers as $register)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold small">{{ $register->name }}</div>
                            <div class="text-muted" style="font-size:.74rem;">{{ $register->status ? 'Open' : 'Closed' }}</div>
                        </div>
                        <span class="fw-semibold small">{{ format_money($register->current_balance) }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-muted small">No cash registers configured.</div>
                @endforelse
            </div>
            @permission('finance.manage')
                <div class="card-body border-top">
                    <a href="{{ route('tenant.catalog.index', 'cash-registers') }}" class="btn btn-outline-primary btn-sm w-100">Manage registers</a>
                </div>
            @endpermission
        </div>
    </div>
</div>
@endsection
