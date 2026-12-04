@extends('layouts.admin')

@section('title', $plan ? 'Edit plan' : 'New plan')
@section('heading', $plan ? 'Edit plan' : 'New plan')

@section('content')
<x-page-header :title="$plan ? 'Edit '.$plan->name : 'New plan'" subtitle="Configure pricing, limits and included features">
    <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $plan ? route('admin.plans.update', $plan) : route('admin.plans.store') }}">
    @csrf
    @if ($plan) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Plan details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Plan name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $plan?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Slug <span class="text-danger">*</span></label>
                            <input type="text" name="slug" value="{{ old('slug', $plan?->slug) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="2" class="form-control">{{ old('description', $plan?->description) }}</textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Monthly price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="monthly_price" value="{{ old('monthly_price', $plan?->monthly_price) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Yearly price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="yearly_price" value="{{ old('yearly_price', $plan?->yearly_price) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Trial days <span class="text-danger">*</span></label>
                            <input type="number" min="0" max="365" name="trial_days" value="{{ old('trial_days', $plan?->trial_days ?? 14) }}" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sort order <span class="text-danger">*</span></label>
                            <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $plan?->sort_order ?? 0) }}" class="form-control" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Limits <span class="text-muted fw-normal small">— leave blank for unlimited</span></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Employees</label>
                            <input type="number" min="1" name="max_employees" value="{{ old('max_employees', $plan?->max_employees) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Products</label>
                            <input type="number" min="1" name="max_products" value="{{ old('max_products', $plan?->max_products) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Customers</label>
                            <input type="number" min="1" name="max_customers" value="{{ old('max_customers', $plan?->max_customers) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Warehouses</label>
                            <input type="number" min="1" name="max_warehouses" value="{{ old('max_warehouses', $plan?->max_warehouses) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Storage (MB)</label>
                            <input type="number" min="10" name="storage_limit_mb" value="{{ old('storage_limit_mb', $plan?->storage_limit_mb) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Support level <span class="text-danger">*</span></label>
                            <select name="support_level" class="form-select" required>
                                @foreach (['community', 'email', 'priority', 'dedicated'] as $level)
                                    <option value="{{ $level }}" @selected(old('support_level', $plan?->support_level) === $level)>{{ ucfirst($level) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Features <span class="text-muted fw-normal small">— one feature per line</span></div>
                <div class="card-body">
                    <textarea name="features_text" rows="7" class="form-control" placeholder="Unlimited invoices&#10;Advanced reports&#10;Priority support">{{ old('features_text', $plan ? implode("\n", $plan->features ?? []) : '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Visibility</div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $plan?->is_active ?? true))>
                        <label class="form-check-label" for="is_active">
                            <span class="fw-semibold">Active</span>
                            <span class="d-block small text-muted">Available for tenants to purchase.</span>
                        </label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_popular" value="1" id="is_popular" @checked(old('is_popular', $plan?->is_popular ?? false))>
                        <label class="form-check-label" for="is_popular">
                            <span class="fw-semibold">Highlight as popular</span>
                            <span class="d-block small text-muted">Show a popular badge on pricing pages.</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $plan ? 'Save plan' : 'Create plan' }}</button>
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
