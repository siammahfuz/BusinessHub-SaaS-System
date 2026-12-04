@extends('layouts.auth')

@section('title', 'Workspace suspended')

@section('content')
<div class="text-center py-4">
    <span class="stat-icon icon-danger mx-auto mb-3" style="width:72px;height:72px;font-size:1.8rem;"><i class="bi bi-slash-circle"></i></span>
    <h1 class="h4 fw-bold mb-2">This workspace is suspended</h1>
    <p class="text-muted">Access to <strong>{{ $tenant?->name ?? 'this workspace' }}</strong> has been temporarily suspended.</p>
    @if ($tenant?->suspension_reason)
        <div class="alert alert-warning text-start small">
            <i class="bi bi-info-circle me-1"></i>{{ $tenant->suspension_reason }}
        </div>
    @endif
    <p class="small text-muted">Contact platform support if you believe this is a mistake, or sign in with a platform administrator account.</p>
    <div class="d-flex justify-content-center gap-2 mt-3">
        <a href="{{ route('contact') }}" class="btn btn-outline-secondary">Contact support</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-primary">Sign out</button>
        </form>
    </div>
</div>
@endsection
