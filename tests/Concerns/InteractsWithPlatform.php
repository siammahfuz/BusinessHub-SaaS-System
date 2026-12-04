<?php

namespace Tests\Concerns;

use App\Models\Plan;
use App\Models\Tenant;
use App\Services\TenantRegistrationService;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\PlanSeeder;
use Database\Seeders\PlatformSeeder;

trait InteractsWithPlatform
{
    protected function seedPlatform(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->seed(PlatformSeeder::class);
        $this->seed(PlanSeeder::class);
    }

    protected function seedPlans(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->seed(PlanSeeder::class);
    }

    protected function makeTenant(array $overrides = []): Tenant
    {
        static $sequence = 0;
        $sequence++;

        $data = array_merge([
            'business_name' => 'Test Business '.$sequence,
            'owner_name' => 'Owner '.$sequence,
            'email' => 'owner'.$sequence.'@example.test',
            'password' => 'password123',
            'currency' => 'USD',
            'plan_slug' => 'professional',
        ], $overrides);

        $tenant = app(TenantRegistrationService::class)->register($data);
        $tenant->owner->markEmailAsVerified();

        return $tenant;
    }

    protected function plan(string $slug): Plan
    {
        return Plan::where('slug', $slug)->firstOrFail();
    }
}
