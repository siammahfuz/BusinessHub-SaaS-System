@extends('layouts.tenant')

@section('title', 'Adjust stock')
@section('heading', 'Adjust stock')

@section('content')
<x-page-header title="Adjust stock" subtitle="Set the exact quantity on hand for a product in a warehouse">
    <a href="{{ route('tenant.inventory.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Inventory</a>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Adjustment</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tenant.inventory.adjust.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Warehouse <span class="text-danger">*</span></label>
                        <select name="warehouse_id" class="form-select" required>
                            <option value="">Select warehouse</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" @selected(old('warehouse_id') == $warehouse->id)>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product <span class="text-danger">*</span></label>
                        <select name="product_id" class="form-select" required>
                            <option value="">Select product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} · {{ $product->sku }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New quantity on hand <span class="text-danger">*</span></label>
                        <input type="number" step="0.001" min="0" name="quantity" value="{{ old('quantity', 0) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <input type="text" name="note" value="{{ old('note') }}" class="form-control" placeholder="Stock count, damage, shrinkage…">
                    </div>
                    <button class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Save adjustment</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">How adjustments work</div>
            <div class="card-body small text-muted">
                <p>Adjustments set the stock level to the exact number you enter, rather than adding or removing a quantity.</p>
                <p class="mb-0">The change is recorded as an auditable stock movement with the reason you provide, so your inventory history stays accurate.</p>
            </div>
        </div>
    </div>
</div>
@endsection
