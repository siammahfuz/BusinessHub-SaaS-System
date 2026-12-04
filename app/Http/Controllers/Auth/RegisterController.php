<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\ActivityLogger;
use App\Services\TenantRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function create(Request $request)
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $selected = $request->query('plan');

        return view('auth.register', compact('plans', 'selected'));
    }

    public function store(Request $request, TenantRegistrationService $registration, ActivityLogger $logger)
    {
        $currencies = ['USD', 'EUR', 'GBP', 'BDT', 'INR', 'CAD', 'AUD', 'JPY', 'AED', 'SAR'];

        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'owner_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/[a-zA-Z]/'],
            'business_type' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:500'],
            'currency' => ['required', Rule::in($currencies)],
            'plan_id' => ['nullable', 'integer', 'exists:plans,id'],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'You must accept the Terms of Service and Privacy Policy.',
            'password.regex' => 'The password must contain at least one letter.',
        ]);

        $tenant = $registration->register($data);

        Auth::login($tenant->owner);
        $request->session()->regenerate();
        $logger->log('auth.register', 'New business workspace registered', $tenant);

        return redirect()->route('verification.notice')
            ->with('success', 'Welcome to '.platform_name().'! Verify your email to unlock your workspace.');
    }
}
