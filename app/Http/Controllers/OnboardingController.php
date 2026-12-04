<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\PlanLimitService;
use App\Services\StockService;
use App\Support\AccessControl;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    public function index(Request $request, TenantManager $tenants)
    {
        $tenant = $tenants->tenant();

        if ($tenant->onboarding_completed_at) {
            return redirect()->route('tenant.dashboard');
        }

        $step = min(5, max(1, (int) $request->query('step', 1)));
        $plan = $tenant->subscribedPlan();

        return view('onboarding.index', compact('tenant', 'step', 'plan'));
    }

    public function store(Request $request, TenantManager $tenants, PlanLimitService $limits, StockService $stock, ActivityLogger $logger)
    {
        $tenant = $tenants->tenant();
        $step = (int) $request->input('step', 1);

        match ($step) {
            1 => $this->businessStep($request, $tenant),
            2 => $this->localizationStep($request, $tenant),
            3 => $this->invoiceStep($request, $tenant),
            4 => $this->productStep($request, $tenant, $limits, $stock),
            5 => $this->employeeStep($request, $tenant, $limits),
            default => null,
        };

        $logger->log('onboarding.step', "Completed onboarding step {$step}", $tenant);

        return redirect()->route('onboarding.index', ['step' => min(5, $step + 1)])
            ->with('success', 'Progress saved.');
    }

    public function complete(TenantManager $tenants, ActivityLogger $logger)
    {
        $tenant = $tenants->tenant();
        $tenant->update(['onboarding_completed_at' => now()]);
        $logger->log('onboarding.completed', 'Onboarding completed', $tenant);

        return redirect()->route('tenant.dashboard')->with('success', 'Your workspace is ready. Welcome to '.platform_name().'!');
    }

    protected function businessStep(Request $request, $tenant): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'business_type' => ['nullable', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('tenants/'.$tenant->id.'/branding', 'public');
        }

        $tenant->update($data);
    }

    protected function localizationStep(Request $request, $tenant): void
    {
        $currencies = ['USD' => '$', 'EUR' => '€', 'GBP' => '£', 'BDT' => '৳', 'INR' => '₹', 'CAD' => 'C$', 'AUD' => 'A$', 'JPY' => '¥', 'AED' => 'د.إ', 'SAR' => 'ر.س'];

        $data = $request->validate([
            'currency' => ['required', Rule::in(array_keys($currencies))],
            'timezone' => ['required', 'timezone'],
            'date_format' => ['required', 'string', 'max:30'],
        ]);

        $tenant->update([
            'currency' => $data['currency'],
            'currency_symbol' => $currencies[$data['currency']],
            'timezone' => $data['timezone'],
        ]);
        $tenant->setSetting('date_format', $data['date_format']);
    }

    protected function invoiceStep(Request $request, $tenant): void
    {
        $data = $request->validate([
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'invoice_prefix' => ['required', 'string', 'max:20'],
            'invoice_footer' => ['nullable', 'string', 'max:255'],
        ]);

        $tenant->update(['settings' => array_merge($tenant->settings ?? [], ['tax_rate' => $data['tax_rate'] ?? 0])]);
        $tenant->setSetting('tax_rate', $data['tax_rate'] ?? 0);
        $tenant->setSetting('invoice_prefix', $data['invoice_prefix']);
        $tenant->setSetting('invoice_footer', $data['invoice_footer'] ?? '');
    }

    protected function productStep(Request $request, $tenant, PlanLimitService $limits, StockService $stock): void
    {
        if ($request->boolean('skip')) {
            return;
        }

        $data = $request->validate([
            'product_name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->where('tenant_id', $tenant->id)],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'opening_stock' => ['nullable', 'numeric', 'min:0'],
            'track_stock' => ['nullable', 'boolean'],
        ]);

        $limits->ensureCanAdd($tenant, 'products');

        $product = $tenant->products()->create([
            'tenant_id' => $tenant->id,
            'name' => $data['product_name'],
            'slug' => Str::slug($data['product_name']).'-'.Str::lower(Str::random(4)),
            'sku' => $data['sku'],
            'purchase_price' => $data['purchase_price'] ?? 0,
            'selling_price' => $data['selling_price'],
            'track_stock' => $request->boolean('track_stock', true),
            'status' => true,
        ]);

        if (! empty($data['opening_stock']) && $request->boolean('track_stock', true)) {
            $warehouse = $tenant->warehouses()->where('is_default', true)->first() ?? $tenant->warehouses()->first();

            if ($warehouse) {
                $stock->increase($warehouse, $product, (float) $data['opening_stock'], (float) ($data['purchase_price'] ?? 0), 'opening', null, 'Opening stock');
            }
        }
    }

    protected function employeeStep(Request $request, $tenant, PlanLimitService $limits): void
    {
        if ($request->boolean('skip')) {
            return;
        }

        $data = $request->validate([
            'employee_name' => ['required', 'string', 'max:120'],
            'employee_email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'role' => ['required', 'string', Rule::in(['manager', 'accountant', 'sales_staff', 'inventory_manager', 'employee'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $limits->ensureCanAdd($tenant, 'employees');

        DB::transaction(function () use ($tenant, $data) {
            $roleDefinition = AccessControl::tenantRoles()[$data['role']];
            $role = Role::firstOrCreate(
                ['tenant_id' => $tenant->id, 'slug' => $data['role']],
                ['name' => $roleDefinition['name'], 'is_system' => true]
            );
            $role->permissions()->sync(
                Permission::whereIn('slug', $roleDefinition['permissions'])->pluck('id')
            );

            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $data['employee_name'],
                'email' => $data['employee_email'],
                'password' => Hash::make($data['password']),
                'status' => 'active',
            ]);
            $user->roles()->attach($role);

            $tenant->employees()->create([
                'user_id' => $user->id,
                'employee_no' => 'EMP-'.str_pad((string) ($tenant->employees()->count() + 1), 4, '0', STR_PAD_LEFT),
                'designation' => $roleDefinition['name'],
                'joining_date' => today(),
                'status' => true,
            ]);
        });
    }
}
