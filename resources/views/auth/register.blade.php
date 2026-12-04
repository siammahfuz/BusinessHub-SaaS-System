@extends('layouts.auth')

@section('title', 'Create your account')
@section('width', 'wide')

@section('content')
<h1 class="h3 fw-bold mb-1">Start your free trial</h1>
<p class="text-muted mb-4">Create your workspace in under two minutes. No credit card required.</p>

<form method="POST" action="{{ route('register.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label">Business name</label>
            <input type="text" name="business_name" class="form-control" value="{{ old('business_name') }}" placeholder="e.g. Acme Retail" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Your name</label>
            <input type="text" name="owner_name" class="form-control" value="{{ old('owner_name') }}" placeholder="Full name" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@business.com" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone <span class="text-muted">(optional)</span></label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Business type</label>
            <select name="business_type" class="form-select">
                @foreach (['Retail', 'Wholesale', 'Distribution', 'Service', 'Manufacturing', 'Other'] as $type)
                    <option value="{{ $type }}" @selected(old('business_type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Country</label>
            <input type="text" name="country" class="form-control" value="{{ old('country') }}" placeholder="Country">
        </div>
        <div class="col-md-6">
            <label class="form-label">Currency</label>
            <select name="currency" class="form-select">
                @foreach (['USD' => 'USD — US Dollar', 'EUR' => 'EUR — Euro', 'GBP' => 'GBP — Pound', 'BDT' => 'BDT — Taka', 'INR' => 'INR — Rupee', 'CAD' => 'CAD — Canadian Dollar', 'AUD' => 'AUD — Australian Dollar', 'AED' => 'AED — Dirham'] as $code => $label)
                    <option value="{{ $code }}" @selected(old('currency', 'USD') === $code)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Address <span class="text-muted">(optional)</span></label>
            <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Street, city">
        </div>
        <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="At least 8 characters" required>
            <div class="form-text">Use at least 8 characters with a letter and a number.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
        </div>
        @if ($plans->isNotEmpty())
            <div class="col-12">
                <label class="form-label">Choose a plan</label>
                <div class="row g-2">
                    @foreach ($plans as $plan)
                        <div class="col-6 col-md-4">
                            <input type="radio" class="btn-check" name="plan_id" id="plan{{ $plan->id }}" value="{{ $plan->id }}" @checked((string) old('plan_id', $selected) === (string) $plan->id) @checked($loop->first && ! old('plan_id') && ! $selected)>
                            <label class="btn btn-outline-primary w-100 text-start p-2" for="plan{{ $plan->id }}">
                                <div class="fw-bold small">{{ $plan->name }}</div>
                                <div class="small text-muted">${{ number_format($plan->monthly_price, 0) }}/mo</div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                <label class="form-check-label small" for="terms">
                    I agree to the <a href="{{ route('terms') }}" target="_blank">Terms of Service</a> and <a href="{{ route('privacy') }}" target="_blank">Privacy Policy</a>.
                </label>
            </div>
        </div>
        <div class="col-12">
            <button class="btn btn-primary w-100 py-2">Create my workspace</button>
        </div>
    </div>
</form>

<div class="text-center mt-4 small text-muted">
    Already have an account? <a href="{{ route('login') }}" class="fw-semibold">Sign in</a>
</div>
@endsection
