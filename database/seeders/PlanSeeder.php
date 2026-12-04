<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Everything a small business needs to get started with digital bookkeeping.',
                'monthly_price' => 0,
                'yearly_price' => 0,
                'trial_days' => 14,
                'max_employees' => 1,
                'max_products' => 50,
                'max_customers' => 100,
                'max_warehouses' => 1,
                'storage_limit_mb' => 100,
                'support_level' => 'Community',
                'sort_order' => 1,
                'features' => [
                    '1 user', '50 products', '100 customers', '1 warehouse', 'Sales & purchases',
                    'Basic reports', 'POS terminal', 'Email support',
                ],
            ],
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'For growing shops that need more room and richer reporting.',
                'monthly_price' => 19,
                'yearly_price' => 190,
                'trial_days' => 14,
                'max_employees' => 3,
                'max_products' => 500,
                'max_customers' => 1000,
                'max_warehouses' => 2,
                'storage_limit_mb' => 1024,
                'support_level' => 'Email',
                'sort_order' => 2,
                'features' => [
                    '3 users', '500 products', '1,000 customers', '2 warehouses', 'Inventory transfers',
                    'Profit & loss reports', 'Expense tracking', 'Email support',
                ],
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'description' => 'The complete toolkit for multi-location retail and distribution teams.',
                'monthly_price' => 49,
                'yearly_price' => 490,
                'trial_days' => 14,
                'max_employees' => 10,
                'max_products' => 5000,
                'max_customers' => 10000,
                'max_warehouses' => 5,
                'storage_limit_mb' => 5120,
                'is_popular' => true,
                'support_level' => 'Priority',
                'sort_order' => 3,
                'features' => [
                    '10 users', '5,000 products', '10,000 customers', '5 warehouses', 'Advanced reports',
                    'Cash flow & finance', 'Supplier management', 'Priority support', 'Data export',
                ],
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Built for established companies with large teams and catalogues.',
                'monthly_price' => 99,
                'yearly_price' => 990,
                'trial_days' => 14,
                'max_employees' => 50,
                'max_products' => null,
                'max_customers' => null,
                'max_warehouses' => 20,
                'storage_limit_mb' => 20480,
                'support_level' => 'Priority',
                'sort_order' => 4,
                'features' => [
                    '50 users', 'Unlimited products', 'Unlimited customers', '20 warehouses', 'All reports',
                    'Dedicated onboarding', 'Role-based access', 'Priority support',
                ],
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Unlimited scale, custom SLAs and a dedicated success manager.',
                'monthly_price' => 299,
                'yearly_price' => 2990,
                'trial_days' => 30,
                'max_employees' => null,
                'max_products' => null,
                'max_customers' => null,
                'max_warehouses' => null,
                'storage_limit_mb' => 102400,
                'support_level' => 'Dedicated',
                'sort_order' => 5,
                'features' => [
                    'Unlimited users', 'Unlimited everything', 'Unlimited warehouses', '100 GB storage',
                    'Dedicated success manager', 'Custom SLA', 'SAML-ready access control', '24/7 support',
                ],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan + ['is_active' => true]);
        }
    }
}
