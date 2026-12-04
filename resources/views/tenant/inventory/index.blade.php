@extends('layouts.tenant')

@section('title', 'Inventory')
@section('heading', 'Inventory')

@section('content')
<x-page-header title="Inventory" subtitle="Stock on hand across all warehouses">
    @permission('inventory.manage')
        <a href="{{ route('tenant.inventory.adjust') }}" class="btn btn-outline-primary"><i class="bi bi-sliders me-1"></i>Adjust stock</a>
        <a href="{{ route('tenant.inventory.transfer') }}" class="btn btn-primary"><i class="bi bi-arrow-left-right me-1"></i>Transfer</a>
    @endpermission
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Units on hand" :value="number_format($summary['units'], 2)" icon="bi-boxes" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Stock value" :value="format_money($summary['value'])" icon="bi-cash-stack" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Tracked products" :value="$summary['products']" icon="bi-box-seam" color="info" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Low stock" :value="$summary['low']" icon="bi-exclamation-triangle" color="warning" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Product name or SKU">
            </div>
            <div class="col-md-3">
                <label class="form-label">Warehouse</label>
                <select name="warehouse" class="form-select">
                    <option value="">All warehouses</option>
                    @foreach ($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" @selected(request('warehouse') == $warehouse->id)>{{ $warehouse->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="low" value="1" id="low" @checked(request()->boolean('low'))>
                    <label class="form-check-label" for="low">Low stock only</label>
                </div>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('tenant.inventory.movements') }}" class="btn btn-outline-secondary" title="Movements"><i class="bi bi-clock-history"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($stocks->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Product</th><th>Warehouse</th><th class="text-end">On hand</th><th class="text-end">Avg cost</th><th class="text-end">Value</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($stocks as $stock)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $stock->product?->name ?? '—' }}</div>
                            <div class="text-muted small">{{ $stock->product?->sku }}</div>
                        </td>
                        <td class="small">{{ $stock->warehouse?->name ?? '—' }}</td>
                        <td class="text-end fw-semibold">{{ number_format((float) $stock->quantity, 2) }}</td>
                        <td class="text-end">{{ format_money($stock->avg_cost) }}</td>
                        <td class="text-end">{{ format_money((float) $stock->quantity * (float) $stock->avg_cost) }}</td>
                        <td>
                            @if ($stock->product && (float) $stock->quantity <= (float) $stock->product->stock_alert_level)
                                <span class="badge badge-soft-warning">Low</span>
                            @else
                                <span class="badge badge-soft-success">In stock</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $stocks->links() }}</div>
    @else
        <x-empty icon="bi-boxes" title="No stock records" message="Stock appears here after you receive purchases or add opening balances." />
    @endif
</div>
@endsection
