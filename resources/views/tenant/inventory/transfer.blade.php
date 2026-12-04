@extends('layouts.tenant')

@section('title', 'Transfer stock')
@section('heading', 'Transfer stock')

@section('content')
<x-page-header title="Transfer stock" subtitle="Move inventory between warehouses">
    <a href="{{ route('tenant.inventory.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Inventory</a>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Transfer</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tenant.inventory.transfer.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">From warehouse <span class="text-danger">*</span></label>
                            <select name="from_warehouse_id" class="form-select" required>
                                <option value="">Select warehouse</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" @selected(old('from_warehouse_id') == $warehouse->id)>{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">To warehouse <span class="text-danger">*</span></label>
                            <select name="to_warehouse_id" class="form-select" required>
                                <option value="">Select warehouse</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" @selected(old('to_warehouse_id') == $warehouse->id)>{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Product <span class="text-danger">*</span></label>
                            <select name="product_id" class="form-select" required>
                                <option value="">Select product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} · {{ $product->sku }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" step="0.001" min="0.001" name="quantity" value="{{ old('quantity') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Note</label>
                            <input type="text" name="note" value="{{ old('note') }}" class="form-control" placeholder="Optional">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3"><i class="bi bi-arrow-left-right me-1"></i>Transfer stock</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Transfer rules</div>
            <div class="card-body small text-muted">
                <p>The source warehouse must hold enough stock to cover the transfer quantity.</p>
                <p class="mb-0">Both warehouses must be active and belong to your workspace. Every transfer creates paired movement records for a complete audit trail.</p>
            </div>
        </div>
    </div>
</div>
@endsection
