@extends('layouts.tenant')

@section('title', ($item ? 'Edit ' : 'New ').$config['singular'])
@section('heading', ($item ? 'Edit ' : 'New ').$config['singular'])

@section('content')
<x-page-header :title="($item ? 'Edit ' : 'New ').strtolower($config['singular'])" :subtitle="$config['label']">
    <a href="{{ route('tenant.catalog.index', $type) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $item ? route('tenant.catalog.update', [$type, $item->id]) : route('tenant.catalog.store', $type) }}">
    @csrf
    @if ($item) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">{{ $config['singular'] }} details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="{{ in_array($type, ['units', 'warehouses', 'customer-groups', 'cash-registers']) ? 'col-md-6' : 'col-12' }}">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $item?->name) }}" class="form-control" required>
                        </div>

                        @if ($type === 'units')
                            <div class="col-md-6">
                                <label class="form-label">Short name <span class="text-danger">*</span></label>
                                <input type="text" name="short_name" value="{{ old('short_name', $item?->short_name) }}" class="form-control" required>
                            </div>
                        @endif

                        @if ($type === 'warehouses')
                            <div class="col-md-6">
                                <label class="form-label">Code</label>
                                <input type="text" name="code" value="{{ old('code', $item?->code) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone', $item?->phone) }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" rows="2" class="form-control">{{ old('address', $item?->address) }}</textarea>
                            </div>
                        @endif

                        @if ($type === 'customer-groups')
                            <div class="col-md-6">
                                <label class="form-label">Discount percent</label>
                                <input type="number" step="0.01" min="0" max="100" name="discount_percent" value="{{ old('discount_percent', $item?->discount_percent ?? 0) }}" class="form-control">
                            </div>
                        @endif

                        @if ($type === 'cash-registers')
                            <div class="col-md-6">
                                <label class="form-label">Opening balance</label>
                                <input type="number" step="0.01" min="0" name="opening_balance" value="{{ old('opening_balance', $item?->opening_balance ?? 0) }}" class="form-control">
                            </div>
                        @endif

                        @if ($type === 'categories')
                            <div class="col-md-6">
                                <label class="form-label">Parent category</label>
                                <select name="parent_id" class="form-select">
                                    <option value="">None (top level)</option>
                                    @foreach ($parents as $parent)
                                        <option value="{{ $parent->id }}" @selected(old('parent_id', $item?->parent_id) == $parent->id)>{{ $parent->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (in_array($type, ['categories', 'brands', 'expense-categories'], true))
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="3" class="form-control">{{ old('description', $item?->description) }}</textarea>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @if (! in_array($type, ['customer-groups'], true))
                <div class="card mb-3">
                    <div class="card-header">Settings</div>
                    <div class="card-body">
                        <div class="form-check form-switch {{ $type === 'warehouses' ? 'mb-3' : '' }}">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="status" @checked(old('status', $item?->status ?? true))>
                            <label class="form-check-label" for="status">Active</label>
                        </div>
                        @if ($type === 'warehouses')
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_default" value="1" id="isDefault" @checked(old('is_default', $item?->is_default))>
                                <label class="form-check-label" for="isDefault">Default warehouse</label>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="d-grid gap-2">
                <button class="btn btn-primary">{{ $item ? 'Save changes' : 'Create '.strtolower($config['singular']) }}</button>
                <a href="{{ route('tenant.catalog.index', $type) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
