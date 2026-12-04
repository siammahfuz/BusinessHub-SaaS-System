@extends('layouts.tenant')

@section('title', $product ? 'Edit product' : 'New product')
@section('heading', $product ? 'Edit product' : 'New product')

@section('content')
<x-page-header :title="$product ? 'Edit product' : 'New product'" :subtitle="$product ? $product->name : 'Add a product or service to your catalogue'">
    <a href="{{ route('tenant.products.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $product ? route('tenant.products.update', $product) : route('tenant.products.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($product) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Product details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Product name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $product?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">SKU <span class="text-danger">*</span></label>
                            <input type="text" name="sku" value="{{ old('sku', $product?->sku) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Barcode</label>
                            <input type="text" name="barcode" value="{{ old('barcode', $product?->barcode) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Uncategorised</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Brand</label>
                            <select name="brand_id" class="form-select">
                                <option value="">No brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}" @selected(old('brand_id', $product?->brand_id) == $brand->id)>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Unit</label>
                            <select name="unit_id" class="form-select">
                                <option value="">Default</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}" @selected(old('unit_id', $product?->unit_id) == $unit->id)>{{ $unit->name }} ({{ $unit->short_name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Expiry date</label>
                            <input type="date" name="expiry_date" value="{{ old('expiry_date', $product?->expiry_date?->toDateString()) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" accept="image/*" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $product?->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Pricing &amp; tax</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Purchase price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', $product?->purchase_price ?? 0) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Selling price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="selling_price" value="{{ old('selling_price', $product?->selling_price ?? 0) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Wholesale price</label>
                            <input type="number" step="0.01" min="0" name="wholesale_price" value="{{ old('wholesale_price', $product?->wholesale_price) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tax rate (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="tax_rate" value="{{ old('tax_rate', $product?->tax_rate ?? 0) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Inventory</div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="track_stock" value="1" id="trackStock" @checked(old('track_stock', $product?->track_stock ?? true))>
                        <label class="form-check-label" for="trackStock">Track stock for this product</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Low-stock alert level</label>
                        <input type="number" step="0.001" min="0" name="stock_alert_level" value="{{ old('stock_alert_level', $product?->stock_alert_level ?? 5) }}" class="form-control">
                    </div>
                    @unless ($product)
                        <div class="mb-3">
                            <label class="form-label">Opening stock</label>
                            <input type="number" step="0.001" min="0" name="opening_stock" value="{{ old('opening_stock') }}" class="form-control" placeholder="0">
                        </div>
                        <div>
                            <label class="form-label">Warehouse for opening stock</label>
                            <select name="warehouse_id" class="form-select">
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" @selected($warehouse->is_default)>{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endunless
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Visibility</div>
                <div class="card-body">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" value="1" id="status" @checked(old('status', $product?->status ?? true))>
                        <label class="form-check-label" for="status">Active and sellable</label>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg">{{ $product ? 'Save changes' : 'Create product' }}</button>
                <a href="{{ route('tenant.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
