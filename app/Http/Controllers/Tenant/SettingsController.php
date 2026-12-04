<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\TenantRegistrationService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index(TenantManager $tenants)
    {
        $tenant = $tenants->tenant();
        $settings = $tenant->settings()->pluck('value', 'key');

        return view('tenant.settings.index', compact('tenant', 'settings'));
    }

    public function business(Request $request, TenantManager $tenants, TenantRegistrationService $registration, ActivityLogger $logger)
    {
        $tenant = $tenants->tenant();

        $currencies = ['USD', 'EUR', 'GBP', 'BDT', 'INR', 'CAD', 'AUD', 'JPY', 'AED', 'SAR'];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'business_type' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:500'],
            'currency' => ['required', Rule::in($currencies)],
            'timezone' => ['required', 'timezone'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($tenant->logo) {
                Storage::disk('public')->delete($tenant->logo);
            }
            $data['logo'] = $request->file('logo')->store('tenants/'.$tenant->id.'/branding', 'public');
        }

        $data['currency_symbol'] = $registration->symbolFor($data['currency']);
        $tenant->update($data);

        $logger->log('settings.business', 'Business profile updated', $tenant);

        return back()->with('success', 'Business profile updated.');
    }

    public function invoice(Request $request, TenantManager $tenants, ActivityLogger $logger)
    {
        $tenant = $tenants->tenant();

        $data = $request->validate([
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'invoice_prefix' => ['required', 'string', 'max:20'],
            'invoice_footer' => ['nullable', 'string', 'max:255'],
            'receipt_footer' => ['nullable', 'string', 'max:255'],
            'date_format' => ['required', 'string', 'max:30'],
            'low_stock_alerts' => ['nullable', 'boolean'],
            'enable_pos' => ['nullable', 'boolean'],
        ]);

        $values = [
            'tax_rate' => $data['tax_rate'] ?? 0,
            'invoice_prefix' => $data['invoice_prefix'],
            'invoice_footer' => $data['invoice_footer'] ?? '',
            'receipt_footer' => $data['receipt_footer'] ?? '',
            'date_format' => $data['date_format'],
            'low_stock_alerts' => $request->boolean('low_stock_alerts') ? 1 : 0,
            'enable_pos' => $request->boolean('enable_pos') ? 1 : 0,
        ];

        foreach ($values as $key => $value) {
            $tenant->setSetting($key, $value);
        }

        $logger->log('settings.invoice', 'Invoice preferences updated', $tenant);

        return back()->with('success', 'Invoice and POS preferences updated.');
    }

    public function notifications(Request $request, TenantManager $tenants, ActivityLogger $logger)
    {
        $tenant = $tenants->tenant();

        $request->validate([
            'email_notifications' => ['nullable', 'boolean'],
            'low_stock_alerts' => ['nullable', 'boolean'],
            'payment_alerts' => ['nullable', 'boolean'],
            'daily_summary' => ['nullable', 'boolean'],
        ]);

        foreach (['email_notifications', 'low_stock_alerts', 'payment_alerts', 'daily_summary'] as $key) {
            $tenant->setSetting($key, $request->boolean($key) ? 1 : 0);
        }

        $logger->log('settings.notifications', 'Notification preferences updated', $tenant);

        return back()->with('success', 'Notification preferences updated.');
    }
}
