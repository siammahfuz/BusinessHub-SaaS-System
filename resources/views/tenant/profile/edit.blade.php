@extends('layouts.tenant')

@section('title', 'My profile')
@section('heading', 'My profile')

@section('content')
<x-page-header title="My profile" subtitle="Your personal details and login credentials" />

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Profile details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tenant.profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <x-avatar :name="$user->name" :image="$user->avatar" size="avatar-xl" />
                        <div class="flex-fill">
                            <label class="form-label">Profile photo</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                            <div class="form-text">JPG, PNG or WebP up to 2 MB.</div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                            @if (! $user->email_verified_at)
                                <div class="form-text text-warning">Your email is not verified yet.</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Designation</label>
                            <input type="text" name="designation" value="{{ old('designation', $user->designation) }}" class="form-control">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3">Save profile</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Change password</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tenant.profile.password') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Current password <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">New password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" minlength="8" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Confirm password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3">Update password</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Account</div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Role</span><span class="small fw-semibold">{{ $user->roles->first()?->name ?? 'Member' }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Workspace</span><span class="small fw-semibold">{{ current_tenant()->name }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Joined</span><span class="small fw-semibold">{{ format_date($user->created_at) }}</span></div>
                <div class="d-flex justify-content-between py-2"><span class="text-muted small">Email verified</span><span class="small fw-semibold {{ $user->email_verified_at ? 'text-success' : 'text-warning' }}">{{ $user->email_verified_at ? 'Yes' : 'No' }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
