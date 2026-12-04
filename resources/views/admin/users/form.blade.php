@extends('layouts.admin')

@section('title', $user ? 'Edit platform user' : 'New platform user')
@section('heading', $user ? 'Edit platform user' : 'New platform user')

@section('content')
<x-page-header :title="$user ? 'Edit platform user' : 'New platform user'" :subtitle="$user ? $user->email : 'Grant a staff member access to platform administration'">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    @if ($user) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">Account details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user?->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                @foreach ($assignable as $slug => $definition)
                                    <option value="{{ $slug }}" @selected(old('role', $user?->roles->first()?->slug) === $slug)>{{ $definition['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ $user ? 'New password (optional)' : 'Password' }} @unless($user)<span class="text-danger">*</span>@endunless</label>
                            <input type="text" name="password" class="form-control" @unless($user) required minlength="8" @endunless>
                            @if ($user)
                                <div class="form-text">Leave blank to keep the current password.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header">Role permissions</div>
                <div class="card-body small text-muted">
                    <p class="mb-2"><strong>Super admin</strong> — full access to every platform module and setting.</p>
                    <p class="mb-2"><strong>Platform admin</strong> — manage tenants, plans, subscriptions and content.</p>
                    <p class="mb-2"><strong>Support staff</strong> — handle support tickets and contact messages.</p>
                    <p class="mb-0"><strong>Billing admin</strong> — manage payments, invoices and coupons.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $user ? 'Save changes' : 'Create user' }}</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
