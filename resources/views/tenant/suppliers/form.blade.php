@extends('layouts.tenant')

@section('title', $supplier ? 'Edit supplier' : 'New supplier')
@section('heading', $supplier ? 'Edit supplier' : 'New supplier')

@section('content')
<x-page-header :title="$supplier ? 'Edit supplier' : 'New supplier'" :subtitle="$supplier ? $supplier->name : 'Add a vendor to your purchasing workflow'">
    <a href="{{ route('tenant.suppliers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $supplier ? route('tenant.suppliers.update', $supplier) : route('tenant.suppliers.store') }}">
    @csrf
    @if ($supplier) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Supplier information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Contact name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $supplier?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input type="text" name="company" value="{{ old('company', $supplier?->company) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $supplier?->email) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $supplier?->phone) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" value="{{ old('address', $supplier?->address) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input type="text" name="city" value="{{ old('city', $supplier?->city) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" value="{{ old('country', $supplier?->country) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Opening balance</label>
                            <input type="number" step="0.01" min="0" name="opening_balance" value="{{ old('opening_balance', $supplier?->opening_balance ?? 0) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="3" class="form-control">{{ old('notes', $supplier?->notes) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Status</div>
                <div class="card-body">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" value="1" id="status" @checked(old('status', $supplier?->status ?? true))>
                        <label class="form-check-label" for="status">Active supplier</label>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-primary">{{ $supplier ? 'Save changes' : 'Create supplier' }}</button>
                <a href="{{ route('tenant.suppliers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
