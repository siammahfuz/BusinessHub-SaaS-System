@extends('layouts.tenant')

@section('title', 'Settings')
@section('heading', 'Settings')

@section('content')
<x-page-header title="Workspace settings" subtitle="Business profile, invoicing and notification preferences" />

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-shop me-2"></i>Business profile</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tenant.settings.business') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Business name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $tenant->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Business type</label>
                            <input type="text" name="business_type" value="{{ old('business_type', $tenant->business_type) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $tenant->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $tenant->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" value="{{ old('country', $tenant->country) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Currency <span class="text-danger">*</span></label>
                            <select name="currency" class="form-select" required>
                                @foreach (['USD' => 'USD — US Dollar', 'EUR' => 'EUR — Euro', 'GBP' => 'GBP — British Pound', 'BDT' => 'BDT — Bangladeshi Taka', 'INR' => 'INR — Indian Rupee', 'CAD' => 'CAD — Canadian Dollar', 'AUD' => 'AUD — Australian Dollar', 'JPY' => 'JPY — Japanese Yen', 'AED' => 'AED — UAE Dirham', 'SAR' => 'SAR — Saudi Riyal'] as $code => $label)
                                    <option value="{{ $code }}" @selected(old('currency', $tenant->currency) === $code)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" value="{{ old('address', $tenant->address) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone <span class="text-danger">*</span></label>
                            <select name="timezone" class="form-select" required>
                                @foreach (timezone_identifiers_list() as $timezone)
                                    <option value="{{ $timezone }}" @selected(old('timezone', $tenant->timezone) === $timezone)>{{ $timezone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Logo</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            @if ($tenant->logo)
                                <div class="form-text">Current logo is set. Upload a new file to replace it.</div>
                            @endif
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3">Save business profile</button>
                </form>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-receipt me-2"></i>Invoice &amp; POS</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tenant.settings.invoice') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Default tax rate (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="tax_rate" value="{{ old('tax_rate', $settings['tax_rate'] ?? 0) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Invoice prefix <span class="text-danger">*</span></label>
                            <input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', $settings['invoice_prefix'] ?? 'INV') }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date format <span class="text-danger">*</span></label>
                            <select name="date_format" class="form-select" required>
                                @foreach (['d M Y' => '31 Dec 2026', 'd/m/Y' => '31/12/2026', 'm/d/Y' => '12/31/2026', 'Y-m-d' => '2026-12-31'] as $format => $example)
                                    <option value="{{ $format }}" @selected(old('date_format', $settings['date_format'] ?? 'd M Y') === $format)>{{ $example }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Invoice footer</label>
                            <input type="text" name="invoice_footer" value="{{ old('invoice_footer', $settings['invoice_footer'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Receipt footer</label>
                            <input type="text" name="receipt_footer" value="{{ old('receipt_footer', $settings['receipt_footer'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="enable_pos" value="1" id="enable_pos" @checked(old('enable_pos', $settings['enable_pos'] ?? 1))>
                                <label class="form-check-label" for="enable_pos">Enable point of sale</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="low_stock_alerts" value="1" id="low_stock_alerts" @checked(old('low_stock_alerts', $settings['low_stock_alerts'] ?? 1))>
                                <label class="form-check-label" for="low_stock_alerts">Low stock alerts</label>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3">Save invoice preferences</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-bell me-2"></i>Notifications</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tenant.settings.notifications') }}">
                    @csrf @method('PUT')
                    @foreach ([
                        'email_notifications' => ['Email notifications', 'Receive account and billing emails'],
                        'low_stock_alerts' => ['Low stock alerts', 'Notify when products fall below their alert level'],
                        'payment_alerts' => ['Payment alerts', 'Notify about due and received payments'],
                        'daily_summary' => ['Daily summary', 'Receive a daily business performance digest'],
                    ] as $key => [$label, $description])
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" id="{{ $key }}" @checked(old($key, $settings[$key] ?? false))>
                            <label class="form-check-label" for="{{ $key }}">
                                <span class="fw-semibold">{{ $label }}</span>
                                <span class="d-block text-muted small">{{ $description }}</span>
                            </label>
                        </div>
                    @endforeach
                    <button class="btn btn-primary w-100">Save preferences</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Workspace</div>
            <div class="card-body small">
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Workspace ID</span><span class="fw-semibold">{{ $tenant->slug }}</span></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Created</span><span class="fw-semibold">{{ format_date($tenant->created_at) }}</span></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Currency</span><span class="fw-semibold">{{ $tenant->currency }} ({{ $tenant->currency_symbol }})</span></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Timezone</span><span class="fw-semibold text-end">{{ $tenant->timezone }}</span></div>
            </div>
            <div class="card-body border-top">
                <a href="{{ route('tenant.billing.index') }}" class="btn btn-outline-primary w-100"><i class="bi bi-credit-card me-1"></i>Manage subscription</a>
            </div>
        </div>
    </div>
</div>
@endsection
