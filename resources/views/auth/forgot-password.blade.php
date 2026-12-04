@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
<h1 class="h3 fw-bold mb-1">Reset your password</h1>
<p class="text-muted mb-4">Enter the email address linked to your account and we will send you a reset link.</p>

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-4">
        <label class="form-label">Email address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>
    </div>
    <button class="btn btn-primary w-100 py-2">Send reset link</button>
</form>

<div class="text-center mt-4 small text-muted">
    Remembered it? <a href="{{ route('login') }}" class="fw-semibold">Back to sign in</a>
</div>
@endsection
