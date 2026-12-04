<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\User;
use App\Services\InvoiceService;
use App\Services\TenantRegistrationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoTenantSeeder extends Seeder
{
    public function run(TenantRegistrationService $registration, InvoiceService $invoices): void
    {
        $demoTenants = [
            [
                'business_name' => 'Acme Retail',
                'business_type' => 'Retail',
                'owner_name' => 'Ava Thompson',
                'email' => 'owner@acme.test',
                'phone' => '+1 555 0100',
                'country' => 'United States',
                'address' => '120 Market Street, San Francisco, CA',
                'currency' => 'USD',
                'plan_slug' => 'professional',
                'with_data' => true,
            ],
            [
                'business_name' => 'Nova Traders',
                'business_type' => 'Wholesale',
                'owner_name' => 'Noah Patel',
                'email' => 'owner@nova.test',
                'phone' => '+44 20 7946 0102',
                'country' => 'United Kingdom',
                'address' => '48 Bishopsgate, London',
                'currency' => 'GBP',
                'plan_slug' => 'starter',
                'with_data' => true,
            ],
        ];

        $dataSeeder = new DemoDataSeeder;

        foreach ($demoTenants as $demo) {
            if (User::where('email', $demo['email'])->exists()) {
                continue;
            }

            $plan = Plan::where('slug', $demo['plan_slug'])->firstOrFail();

            $tenant = $registration->register($demo + [
                'password' => 'password',
                'plan_id' => $plan->id,
            ]);

            $tenant->owner->markEmailAsVerified();

            if ($demo['with_data']) {
                $dataSeeder->run($tenant);
            }

            if ($demo['plan_slug'] === 'starter') {
                $subscription = $tenant->currentSubscription;
                if ($subscription) {
                    $invoice = $invoices->create($tenant, $subscription, (float) $plan->monthly_price);
                    $tenant->payments()->create([
                        'subscription_id' => $subscription->id,
                        'invoice_id' => $invoice->id,
                        'gateway' => 'manual',
                        'gateway_reference' => (string) Str::uuid(),
                        'amount' => $plan->monthly_price,
                        'currency' => $tenant->currency,
                        'status' => 'pending',
                    ]);
                }
            }
        }
    }
}
