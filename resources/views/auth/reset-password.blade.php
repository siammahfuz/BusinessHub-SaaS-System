@extends('layouts.auth')

@section('title', 'Choose a new password')

@section('content')
<h1 class="h3 fw-bold mb-1">Choose a new password</h1>
<p class="text-muted mb-4">Make it something strong and memorable.</p>

<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $email) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">New password</label>
        <input type="password" name="password" class="form-control" required>
        <div class="form-text">At least 8 characters.</div>
    </div>
    <div class="mb-4">
        <label class="form-label">Confirm new password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button class="btn btn-primary w-100 py-2">Reset password</button>
</form>
@endsection
