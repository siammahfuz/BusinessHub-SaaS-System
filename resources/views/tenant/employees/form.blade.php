@extends('layouts.tenant')

@section('title', $employee ? 'Edit employee' : 'New employee')
@section('heading', $employee ? 'Edit employee' : 'New employee')

@section('content')
<x-page-header :title="$employee ? 'Edit employee' : 'New employee'" :subtitle="$employee ? ($employee->user?->name ?? 'Employee') : 'Create a login and assign a role'">
    <a href="{{ route('tenant.employees.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $employee ? route('tenant.employees.update', $employee) : route('tenant.employees.store') }}">
    @csrf
    @if ($employee) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Account</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $employee?->user?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $employee?->user?->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $employee?->phone ?? $employee?->user?->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ $employee ? 'New password (optional)' : 'Temporary password' }} @unless($employee)<span class="text-danger">*</span>@endunless</label>
                            <input type="text" name="password" class="form-control" @unless($employee) required minlength="8" @endunless>
                            @if ($employee)
                                <div class="form-text">Leave blank to keep the current password.</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" @unless($employee) required @endunless>
                                @if ($employee) <option value="">Keep current role</option> @endif
                                @foreach ($roles as $slug => $definition)
                                    <option value="{{ $slug }}" @selected(old('role', $employee?->user?->roles->first()?->slug) === $slug)>{{ $definition['name'] }}</option>
                                @endforeach
                            </select>
                            @if ($employee && (int) $employee->user_id === (int) current_tenant()->owner_id)
                                <div class="form-text">The business owner's role cannot be changed.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Employment details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Designation</label>
                            <input type="text" name="designation" value="{{ old('designation', $employee?->designation) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <input type="text" name="department" value="{{ old('department', $employee?->department) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Joining date</label>
                            <input type="date" name="joining_date" value="{{ old('joining_date', $employee?->joining_date?->toDateString()) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salary</label>
                            <input type="number" step="0.01" min="0" name="salary" value="{{ old('salary', $employee?->salary) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="2" class="form-control">{{ old('address', $employee?->address) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @if ($employee)
                <div class="card mb-3">
                    <div class="card-header">Status</div>
                    <div class="card-body">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="status" @checked(old('status', $employee->status))>
                            <label class="form-check-label" for="status">Active employee</label>
                        </div>
                    </div>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Save</div>
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary">{{ $employee ? 'Save changes' : 'Create employee' }}</button>
                    <a href="{{ route('tenant.employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
