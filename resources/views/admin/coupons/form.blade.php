@extends('layouts.admin')

@section('title', $coupon ? 'Edit coupon' : 'New coupon')
@section('heading', $coupon ? 'Edit coupon' : 'New coupon')

@section('content')
<x-page-header :title="$coupon ? 'Edit '.$coupon->code : 'New coupon'" subtitle="Set a percentage or fixed discount for subscription checkouts">
    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $coupon ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">
    @csrf
    @if ($coupon) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">Coupon details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" value="{{ old('code', $coupon?->code) }}" class="form-control text-uppercase" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="{{ old('name', $coupon?->name) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="percentage" @selected(old('type', $coupon?->type) === 'percentage')>Percentage</option>
                                <option value="fixed" @selected(old('type', $coupon?->type) === 'fixed')>Fixed amount</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Value <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="value" value="{{ old('value', $coupon?->value) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Maximum uses</label>
                            <input type="number" min="1" name="max_uses" value="{{ old('max_uses', $coupon?->max_uses) }}" class="form-control">
                            <div class="form-text">Leave blank for unlimited uses.</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Valid from</label>
                            <input type="date" name="valid_from" value="{{ old('valid_from', $coupon?->valid_from?->toDateString()) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Valid until</label>
                            <input type="date" name="valid_until" value="{{ old('valid_until', $coupon?->valid_until?->toDateString()) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header">Status</div>
                <div class="card-body">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $coupon?->is_active ?? true))>
                        <label class="form-check-label" for="is_active">
                            <span class="fw-semibold">Active</span>
                            <span class="d-block small text-muted">Allow this coupon to be redeemed.</span>
                        </label>
                    </div>
                    @if ($coupon)
                        <hr>
                        <div class="d-flex justify-content-between small"><span class="text-muted">Times used</span><span class="fw-semibold">{{ $coupon->used_count }}</span></div>
                    @endif
                </div>
            </div>
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $coupon ? 'Save coupon' : 'Create coupon' }}</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
