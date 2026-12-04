<?php

namespace App\Services;

use App\Models\CashRegister;
use App\Models\Category;
use App\Models\CustomerGroup;
use App\Models\Employee;
use App\Models\ExpenseCategory;
use App\Models\Permission;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use App\Support\AccessControl;
use App\Support\Tenancy\TenantManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TenantRegistrationService
{
    public function __construct(
        protected SubscriptionService $subscriptions,
        protected ActivityLogger $logger,
    ) {}

    public function register(array $data): Tenant
    {
        $plan = isset($data['plan_id'])
            ? Plan::where('is_active', true)->find($data['plan_id'])
            : null;

        $plan ??= Plan::where('is_active', true)->where('slug', $data['plan_slug'] ?? config('businesshub.default_plan'))->first()
            ?? Plan::where('is_active', true)->orderBy('sort_order')->firstOrFail();

        $tenant = DB::transaction(function () use ($data, $plan) {
            $tenant = Tenant::create([
                'name' => $data['business_name'],
                'business_type' => $data['business_type'] ?? null,
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'country' => $data['country'] ?? null,
                'address' => $data['address'] ?? null,
                'currency' => strtoupper($data['currency'] ?? 'USD'),
                'currency_symbol' => $data['currency_symbol'] ?? $this->symbolFor($data['currency'] ?? 'USD'),
                'timezone' => $data['timezone'] ?? config('businesshub.default_timezone'),
                'status' => 'trial',
            ]);

            return app(TenantManager::class)->runFor($tenant, function () use ($tenant, $data, $plan) {
                $owner = User::create([
                    'tenant_id' => $tenant->id,
                    'name' => $data['owner_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'password' => Hash::make($data['password']),
                    'status' => 'active',
                ]);

                $tenant->update(['owner_id' => $owner->id]);

                $role = Role::create([
                    'tenant_id' => $tenant->id,
                    'name' => 'Business Owner',
                    'slug' => 'business_owner',
                    'description' => 'Full access to the business workspace and billing.',
                    'is_system' => true,
                ]);

                $permissionIds = Permission::whereIn('slug', AccessControl::tenantRoles()['business_owner']['permissions'])->pluck('id');
                $role->permissions()->sync($permissionIds);
                $owner->roles()->attach($role);

                Employee::create([
                    'tenant_id' => $tenant->id,
                    'user_id' => $owner->id,
                    'employee_no' => 'EMP-0001',
                    'designation' => 'Business Owner',
                    'joining_date' => today(),
                    'phone' => $owner->phone,
                    'status' => true,
                ]);

                Warehouse::create([
                    'tenant_id' => $tenant->id,
                    'name' => 'Main Warehouse',
                    'code' => 'MAIN',
                    'is_default' => true,
                    'status' => true,
                ]);

                CashRegister::create([
                    'tenant_id' => $tenant->id,
                    'name' => 'Main Cash Register',
                    'opening_balance' => 0,
                    'current_balance' => 0,
                    'status' => true,
                ]);

                Category::create(['tenant_id' => $tenant->id, 'name' => 'General', 'slug' => 'general', 'status' => true]);
                CustomerGroup::create(['tenant_id' => $tenant->id, 'name' => 'General', 'discount_percent' => 0]);

                foreach (['Rent', 'Utilities', 'Salaries', 'Transport', 'Marketing', 'Miscellaneous'] as $category) {
                    ExpenseCategory::create(['tenant_id' => $tenant->id, 'name' => $category, 'status' => true]);
                }

                foreach ([['Piece', 'pcs'], ['Kilogram', 'kg'], ['Litre', 'L'], ['Box', 'box']] as [$name, $short]) {
                    Unit::create(['tenant_id' => $tenant->id, 'name' => $name, 'short_name' => $short, 'status' => true]);
                }

                $defaults = [
                    'invoice_prefix' => 'INV',
                    'invoice_footer' => 'Thank you for your business.',
                    'receipt_footer' => 'Thank you! Please come again.',
                    'invoice_tax_percent' => 0,
                    'low_stock_alerts' => 1,
                    'email_notifications' => 1,
                    'date_format' => 'M d, Y',
                    'enable_pos' => 1,
                ];

                foreach ($defaults as $key => $value) {
                    $tenant->settings()->create(['key' => $key, 'value' => (string) $value]);
                }

                $this->subscriptions->startTrial($tenant, $plan);

                return $tenant->fresh();
            });
        });

        $tenant->owner->sendEmailVerificationNotification();
        $this->logger->log('tenant.registered', "Business {$tenant->name} registered on plan {$plan->name}", $tenant);

        return $tenant;
    }

    public function symbolFor(string $currency): string
    {
        return match (strtoupper($currency)) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'BDT' => '৳',
            'INR' => '₹',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'JPY' => '¥',
            'CNY' => '¥',
            'AED' => 'د.إ',
            'SAR' => 'ر.س',
            default => strtoupper($currency),
        };
    }
}
