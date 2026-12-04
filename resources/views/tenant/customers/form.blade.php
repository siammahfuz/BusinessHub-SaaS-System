@extends('layouts.tenant')

@section('title', $customer ? 'Edit customer' : 'New customer')
@section('heading', $customer ? 'Edit customer' : 'New customer')

@section('content')
<x-page-header :title="$customer ? 'Edit customer' : 'New customer'" :subtitle="$customer ? $customer->name : 'Add a customer record'">
    <a href="{{ route('tenant.customers.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $customer ? route('tenant.customers.update', $customer) : route('tenant.customers.store') }}">
    @csrf
    @if ($customer) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Customer information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $customer?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input type="text" name="company" value="{{ old('company', $customer?->company) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $customer?->email) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $customer?->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Customer group</label>
                            <select name="customer_group_id" class="form-select">
                                <option value="">None</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}" @selected(old('customer_group_id', $customer?->customer_group_id) == $group->id)>{{ $group->name }}@if ($group->discount_percent) — {{ $group->discount_percent }}% off @endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Credit limit</label>
                            <input type="number" step="0.01" min="0" name="credit_limit" value="{{ old('credit_limit', $customer?->credit_limit ?? 0) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" value="{{ old('address', $customer?->address) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input type="text" name="city" value="{{ old('city', $customer?->city) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" value="{{ old('country', $customer?->country) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Opening balance</label>
                            <input type="number" step="0.01" min="0" name="opening_balance" value="{{ old('opening_balance', $customer?->opening_balance ?? 0) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="3" class="form-control">{{ old('notes', $customer?->notes) }}</textarea>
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
                        <input class="form-check-input" type="checkbox" name="status" value="1" id="status" @checked(old('status', $customer?->status ?? true))>
                        <label class="form-check-label" for="status">Active customer</label>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-primary">{{ $customer ? 'Save changes' : 'Create customer' }}</button>
                <a href="{{ route('tenant.customers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
