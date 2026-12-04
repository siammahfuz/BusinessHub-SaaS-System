@extends('layouts.billing')

@section('title', 'Invoices')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Invoices</h1>
        <p class="text-muted mb-0">Every invoice issued to {{ current_tenant()->name }}.</p>
    </div>
    <a href="{{ route('tenant.billing.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Billing overview</a>
</div>

<div class="card">
    @if ($invoices->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Invoice</th><th>Issued</th><th>Due</th><th>Plan</th><th class="text-end">Total</th><th>Status</th><th class="text-end"></th></tr></thead>
                <tbody>
                @foreach ($invoices as $invoice)
                    <tr>
                        <td class="fw-semibold">{{ $invoice->number }}</td>
                        <td class="small text-muted">{{ format_date($invoice->issued_at) }}</td>
                        <td class="small text-muted">{{ format_date($invoice->due_at) }}</td>
                        <td class="small">{{ $invoice->subscription?->plan?->name ?? '—' }}</td>
                        <td class="text-end fw-semibold">{{ format_money($invoice->total) }}</td>
                        <td><span class="badge badge-soft-{{ $invoice->statusColor() }}">{{ ucfirst($invoice->status) }}</span></td>
                        <td class="text-end"><a href="{{ route('tenant.billing.invoice', $invoice) }}" class="btn btn-sm btn-outline-secondary">View</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $invoices->links() }}</div>
    @else
        <x-empty icon="bi-receipt" title="No invoices yet" message="Invoices are generated when you subscribe to a paid plan.">
            <a href="{{ route('tenant.billing.plans') }}" class="btn btn-primary btn-sm">View plans</a>
        </x-empty>
    @endif
</div>
@endsection
