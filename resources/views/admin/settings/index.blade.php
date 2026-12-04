@extends('layouts.admin')

@section('title', 'Platform settings')
@section('heading', 'Platform settings')

@php
    $logo = \App\Models\SystemSetting::get('platform_logo');
    $groupLabels = [
        'general' => ['General', 'bi-sliders'],
        'contact' => ['Contact details', 'bi-telephone'],
        'social' => ['Social profiles', 'bi-share'],
        'billing' => ['Billing defaults', 'bi-cash-coin'],
        'seo' => ['SEO', 'bi-search'],
    ];
@endphp

@section('content')
<x-page-header title="Platform settings" subtitle="Branding, contact details, billing defaults and SEO" />

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            @foreach ($settings as $group => $groupSettings)
                <div class="card mb-3">
                    <div class="card-header">
                        <i class="bi {{ $groupLabels[$group][1] ?? 'bi-gear' }} me-2"></i>{{ $groupLabels[$group][0] ?? ucfirst($group) }}
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($groupSettings as $setting)
                                @php
                                    $multiline = in_array($setting->key, ['footer_about', 'meta_description', 'contact_address', 'tagline'], true);
                                    $label = \Illuminate\Support\Str::headline($setting->key);
                                @endphp
                                <div class="col-12">
                                    <label class="form-label" for="setting-{{ $setting->key }}">{{ $label }}</label>
                                    @if ($multiline)
                                        <textarea name="settings[{{ $setting->key }}]" id="setting-{{ $setting->key }}" rows="3" class="form-control">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                                    @else
                                        <input type="text" name="settings[{{ $setting->key }}]" id="setting-{{ $setting->key }}" value="{{ old('settings.' . $setting->key, $setting->value) }}" class="form-control">
                                    @endif
                                    <div class="form-text"><code>{{ $setting->key }}</code></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Branding</div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if ($logo)
                            <img src="{{ asset('storage/' . $logo) }}" alt="Platform logo" class="img-fluid rounded border p-2 bg-white" style="max-height:90px;">
                        @else
                            <div class="text-muted small">No logo uploaded. The platform name is used instead.</div>
                        @endif
                    </div>
                    <label class="form-label">Upload logo</label>
                    <input type="file" name="logo" class="form-control" accept="image/*">
                    <div class="form-text">PNG, JPG, WebP or SVG up to 2 MB.</div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Cached values</div>
                <div class="card-body small text-muted">
                    Settings are cached for speed. Saving clears the cache automatically so changes apply immediately across the platform.
                </div>
            </div>

            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Save settings</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
