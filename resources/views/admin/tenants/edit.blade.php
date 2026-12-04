@extends('layouts.admin')

@section('title', 'Edit '.$tenant->name)
@section('heading', 'Edit tenant')

@section('content')
<x-page-header :title="'Edit '.$tenant->name" subtitle="Update workspace profile and access status">
    <a href="{{ route('admin.tenants.show', $tenant) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ route('admin.tenants.update', $tenant) }}">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Business profile</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Business name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $tenant->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Business type</label>
                            <input type="text" name="business_type" value="{{ old('business_type', $tenant->business_type) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $tenant->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $tenant->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" value="{{ old('country', $tenant->country) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Currency <span class="text-danger">*</span></label>
                            <input type="text" name="currency" value="{{ old('currency', $tenant->currency) }}" class="form-control" maxlength="3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone <span class="text-danger">*</span></label>
                            <select name="timezone" class="form-select" required>
                                @foreach (timezone_identifiers_list() as $timezone)
                                    <option value="{{ $timezone }}" @selected(old('timezone', $tenant->timezone) === $timezone)>{{ $timezone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" value="{{ old('address', $tenant->address) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Access status</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            @foreach (['trial' => 'Trial', 'active' => 'Active', 'suspended' => 'Suspended', 'expired' => 'Expired', 'cancelled' => 'Cancelled'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $tenant->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Suspension reason</label>
                        <textarea name="suspension_reason" rows="3" class="form-control">{{ old('suspension_reason', $tenant->suspension_reason) }}</textarea>
                    </div>
                    <div class="alert alert-info small mb-0">
                        Suspended tenants cannot sign in to their workspace. Platform staff can still manage their data.
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Save changes</button>
                    <a href="{{ route('admin.tenants.show', $tenant) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
