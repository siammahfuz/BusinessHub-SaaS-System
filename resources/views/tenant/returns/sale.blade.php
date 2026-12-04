@extends('layouts.tenant')

@section('title', 'Return against '.$sale->invoice_no)
@section('heading', 'Sale return')

@section('content')
<x-page-header :title="'Return against '.$sale->invoice_no" :subtitle="($sale->customer?->name ?? 'Walk-in customer').' · '.format_date($sale->sale_date)">
    <a href="{{ route('tenant.sales.show', $sale) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to sale</a>
</x-page-header>

<form method="POST" action="{{ route('tenant.sales.return.store', $sale) }}">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Items to return</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Product</th><th class="text-end">Sold</th><th class="text-end">Already returned</th><th class="text-end">Unit price</th><th style="width:140px;">Return qty</th></tr></thead>
                        <tbody>
                        @foreach ($sale->items as $index => $item)
                            @php $already = (float) ($returned[$item->product_id] ?? 0); $available = (float) $item->quantity - $already; @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->product_name }}</div>
                                    <div class="text-muted small">{{ $item->product?->sku }}</div>
                                    <input type="hidden" name="items[{{ $index }}][item_id]" value="{{ $item->id }}">
                                </td>
                                <td class="text-end">{{ (float) $item->quantity }}</td>
                                <td class="text-end">{{ $already }}</td>
                                <td class="text-end">{{ format_money($item->unit_price) }}</td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control" min="0" max="{{ $available }}" step="0.001" value="{{ old('items.'.$index.'.quantity', 0) }}" @disabled($available <= 0)>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Return details</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Return date <span class="text-danger">*</span></label>
                        <input type="date" name="return_date" value="{{ old('return_date', now()->toDateString()) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea name="reason" rows="3" class="form-control" placeholder="Damaged, wrong item, customer request…">{{ old('reason') }}</textarea>
                    </div>
                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>Returned items are added back to {{ $sale->warehouse?->name ?? 'your warehouse' }} stock.
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary">Record return</button>
                        <a href="{{ route('tenant.sales.show', $sale) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
