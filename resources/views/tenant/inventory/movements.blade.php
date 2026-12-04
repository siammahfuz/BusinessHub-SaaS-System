@extends('layouts.tenant')

@section('title', 'Stock movements')
@section('heading', 'Stock movements')

@section('content')
<x-page-header title="Stock movements" subtitle="Every stock increase, decrease, transfer and adjustment">
    <a href="{{ route('tenant.inventory.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Inventory</a>
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Warehouse</label>
                <select name="warehouse" class="form-select">
                    <option value="">All warehouses</option>
                    @foreach ($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" @selected(request('warehouse') == $warehouse->id)>{{ $warehouse->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">All types</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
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
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('tenant.inventory.movements') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($movements->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Date</th><th>Product</th><th>Warehouse</th><th>Type</th><th class="text-end">Change</th><th class="text-end">Unit cost</th><th>Note</th><th>By</th></tr></thead>
                <tbody>
                @foreach ($movements as $movement)
                    <tr>
                        <td class="small text-muted">{{ $movement->occurred_at?->format('d M Y H:i') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $movement->product?->name ?? '—' }}</div>
                            <div class="text-muted small">{{ $movement->product?->sku }}</div>
                        </td>
                        <td class="small">{{ $movement->warehouse?->name ?? '—' }}</td>
                        <td><span class="badge badge-soft-primary">{{ ucfirst(str_replace('_', ' ', $movement->type)) }}</span></td>
                        <td class="text-end fw-semibold {{ (float) $movement->quantity >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ (float) $movement->quantity > 0 ? '+' : '' }}{{ number_format((float) $movement->quantity, 2) }}
                        </td>
                        <td class="text-end">{{ format_money($movement->unit_cost) }}</td>
                        <td class="small text-muted">{{ $movement->note ?? '—' }}</td>
                        <td class="small">{{ $movement->user?->name ?? 'System' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $movements->links() }}</div>
    @else
        <x-empty icon="bi-clock-history" title="No stock movements" message="Movements are recorded automatically as you sell, purchase and adjust stock." />
    @endif
</div>
@endsection
