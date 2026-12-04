@extends('layouts.auth')

@section('title', 'Log in')
@section('width', '')

@section('content')
<h1 class="h3 fw-bold mb-1">Welcome back</h1>
<p class="text-muted mb-4">Sign in to your workspace and pick up where you left off.</p>

<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@business.com" required autofocus>
        </div>
    </div>
    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <label class="form-label">Password</label>
            <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
        </div>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Your password" required>
        </div>
    </div>
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        <label class="form-check-label small" for="remember">Keep me signed in for 30 days</label>
    </div>
    <button class="btn btn-primary w-100 py-2">Sign in</button>
</form>

<div class="text-center mt-4 small text-muted">
    New to {{ platform_name() }}? <a href="{{ route('register') }}" class="fw-semibold">Create a free account</a>
</div>

<div class="card mt-4" style="background:var(--bh-body-bg);border-style:dashed;">
    <div class="card-body p-3 small">
        <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Demo accounts</div>
        <div class="text-muted">Platform admin: <code>admin@businesshub.test</code> / <code>password</code></div>
        <div class="text-muted">Business owner: <code>owner@acme.test</code> / <code>password</code></div>
    </div>
</div>
@endsection
