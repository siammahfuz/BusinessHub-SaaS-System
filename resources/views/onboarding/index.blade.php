@extends('layouts.auth')

@section('title', 'Welcome')
@section('width', 'auth-card-lg')

@section('content')
@php
    $steps = [
        1 => ['label' => 'Business', 'icon' => 'bi-shop'],
        2 => ['label' => 'Localization', 'icon' => 'bi-globe2'],
        3 => ['label' => 'Invoicing', 'icon' => 'bi-receipt'],
        4 => ['label' => 'First product', 'icon' => 'bi-box-seam'],
        5 => ['label' => 'Invite team', 'icon' => 'bi-people'],
    ];
    $currencyOptions = ['USD' => '$', 'EUR' => '€', 'GBP' => '£', 'BDT' => '৳', 'INR' => '₹', 'CAD' => 'C$', 'AUD' => 'A$', 'JPY' => '¥', 'AED' => 'د.إ', 'SAR' => '﷼'];
@endphp

<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <div class="text-muted small text-uppercase fw-semibold mb-1">Step {{ $step }} of 5</div>
        <h1 class="h3 fw-bold mb-1">Let's set up {{ $tenant->name }}</h1>
        <p class="text-muted mb-0">A few quick steps and your workspace is ready to use.</p>
    </div>
    <a href="{{ route('tenant.dashboard') }}" class="btn btn-sm btn-outline-secondary">Skip for now</a>
</div>

<div class="d-flex gap-1 mb-4">
    @foreach ($steps as $number => $meta)
        <div class="flex-fill">
            <div class="progress" style="height:6px;">
                <div class="progress-bar {{ $number <= $step ? '' : 'bg-secondary-subtle' }}" style="width:100%;"></div>
            </div>
            <div class="small mt-2 {{ $number === $step ? 'fw-semibold text-primary' : 'text-muted' }}">
                <i class="bi {{ $meta['icon'] }} me-1"></i>{{ $meta['label'] }}
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-body p-4">
        @if ($step === 1)
            <form method="POST" action="{{ route('onboarding.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="step" value="1">
                <h2 class="h5 fw-bold mb-3">Tell us about your business</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Business name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $tenant->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Business type</label>
                        <input type="text" name="business_type" value="{{ old('business_type', $tenant->business_type) }}" class="form-control" placeholder="Retail, wholesale, services…">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $tenant->phone) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" value="{{ old('country', $tenant->country) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" value="{{ old('address', $tenant->address) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Business logo</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        <div class="form-text">JPG, PNG or WebP up to 2 MB.</div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary">Continue <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
            </form>
        @elseif ($step === 2)
            <form method="POST" action="{{ route('onboarding.store') }}">
                @csrf
                <input type="hidden" name="step" value="2">
                <h2 class="h5 fw-bold mb-3">Currency, timezone and dates</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Currency <span class="text-danger">*</span></label>
                        <select name="currency" class="form-select" required>
                            @foreach ($currencyOptions as $code => $symbol)
                                <option value="{{ $code }}" @selected(old('currency', $tenant->currency) === $code)>{{ $code }} ({{ $symbol }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Timezone <span class="text-danger">*</span></label>
                        <select name="timezone" class="form-select" required>
                            @foreach (timezone_identifiers_list() as $timezone)
                                <option value="{{ $timezone }}" @selected(old('timezone', $tenant->timezone) === $timezone)>{{ $timezone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date format <span class="text-danger">*</span></label>
                        <select name="date_format" class="form-select" required>
                            @foreach (['d M Y' => '31 Dec 2026', 'd/m/Y' => '31/12/2026', 'm/d/Y' => '12/31/2026', 'Y-m-d' => '2026-12-31'] as $format => $example)
                                <option value="{{ $format }}" @selected(old('date_format', $tenant->setting('date_format', 'd M Y')) === $format)>{{ $example }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('onboarding.index', ['step' => 1]) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
                    <button class="btn btn-primary">Continue <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
            </form>
        @elseif ($step === 3)
            <form method="POST" action="{{ route('onboarding.store') }}">
                @csrf
                <input type="hidden" name="step" value="3">
                <h2 class="h5 fw-bold mb-3">Invoice preferences</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Default tax rate (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="tax_rate" value="{{ old('tax_rate', $tenant->setting('tax_rate', 0)) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Invoice prefix <span class="text-danger">*</span></label>
                        <input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', $tenant->setting('invoice_prefix', 'INV')) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Invoice footer</label>
                        <input type="text" name="invoice_footer" value="{{ old('invoice_footer', $tenant->setting('invoice_footer', 'Thank you for your business.')) }}" class="form-control">
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('onboarding.index', ['step' => 2]) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
                    <button class="btn btn-primary">Continue <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
            </form>
        @elseif ($step === 4)
            <form method="POST" action="{{ route('onboarding.store') }}">
                @csrf
                <input type="hidden" name="step" value="4">
                <div class="d-flex justify-content-between align-items-start">
                    <h2 class="h5 fw-bold mb-3">Add your first product</h2>
                    <span class="badge badge-soft-primary">{{ $plan?->name ?? 'Free' }} plan</span>
                </div>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Product name <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" value="{{ old('product_name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">SKU <span class="text-danger">*</span></label>
                        <input type="text" name="sku" value="{{ old('sku') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Selling price <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="selling_price" value="{{ old('selling_price') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Purchase price</label>
                        <input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Opening stock</label>
                        <input type="number" step="0.001" min="0" name="opening_stock" value="{{ old('opening_stock', 0) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="track_stock" value="1" id="track_stock" @checked(old('track_stock', true))>
                            <label class="form-check-label" for="track_stock">Track inventory for this product</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('onboarding.index', ['step' => 3]) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
                    <div class="d-flex gap-2">
                        <button name="skip" value="1" class="btn btn-outline-secondary">Skip</button>
                        <button class="btn btn-primary">Continue <i class="bi bi-arrow-right ms-1"></i></button>
                    </div>
                </div>
            </form>
        @else
            <form method="POST" action="{{ route('onboarding.store') }}">
                @csrf
                <input type="hidden" name="step" value="5">
                <h2 class="h5 fw-bold mb-3">Invite a team member</h2>
                <p class="text-muted small">They will receive access based on the role you choose. You can add more people later.</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full name <span class="text-danger">*</span></label>
                        <input type="text" name="employee_name" value="{{ old('employee_name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="employee_email" value="{{ old('employee_email') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            @foreach (['manager' => 'Manager', 'accountant' => 'Accountant', 'sales_manager' => 'Sales manager', 'sales_staff' => 'Sales staff', 'inventory_manager' => 'Inventory manager', 'employee' => 'Employee'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Temporary password <span class="text-danger">*</span></label>
                        <input type="text" name="password" value="{{ old('password') }}" class="form-control" minlength="8" required>
                        <div class="form-text">At least 8 characters. Share it securely.</div>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('onboarding.index', ['step' => 4]) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
                    <div class="d-flex gap-2">
                        <button name="skip" value="1" class="btn btn-outline-secondary">Skip</button>
                        <button class="btn btn-primary">Continue <i class="bi bi-arrow-right ms-1"></i></button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>

@if ($step === 5)
    <form method="POST" action="{{ route('onboarding.complete') }}" class="mt-3">
        @csrf
        <div class="card border-success-subtle">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-bold">You're all set!</div>
                    <div class="small text-muted">Finish setup and jump into your dashboard.</div>
                </div>
                <button class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Complete setup</button>
            </div>
        </div>
    </form>
@endif
@endsection
