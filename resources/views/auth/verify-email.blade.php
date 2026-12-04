@extends('layouts.auth')

@section('title', 'Verify your email')

@section('content')
<div class="text-center mb-4">
    <span class="feature-icon icon-primary mx-auto"><i class="bi bi-envelope-check"></i></span>
    <h1 class="h3 fw-bold mb-1">Verify your email</h1>
    <p class="text-muted mb-0">We sent a verification link to <strong>{{ auth()->user()->email }}</strong>. Click the link to activate full access.</p>
</div>

<form method="POST" action="{{ route('verification.send') }}" class="mb-3">
    @csrf
    <button class="btn btn-primary w-100 py-2">Resend verification email</button>
</form>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn btn-link w-100 text-muted small">Sign out</button>
</form>
@endsection
