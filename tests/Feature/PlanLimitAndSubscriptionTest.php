<?php

namespace Tests\Feature;

use App\Exceptions\PlanLimitReachedException;
use App\Services\PlanLimitService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPlatform;
use Tests\TestCase;

class PlanLimitAndSubscriptionTest extends TestCase
{
    use InteractsWithPlatform, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlans();
    }

    public function test_free_plan_employee_limit_is_enforced(): void
    {
        $tenant = $this->makeTenant(['plan_slug' => 'free']);
        $limits = app(PlanLimitService::class);

        // Registration creates one employee (the owner), which is the Free cap.
        $this->assertSame(1, $limits->used($tenant, 'employees'));
        $this->assertFalse($limits->canAdd($tenant, 'employees'));

        $this->expectException(PlanLimitReachedException::class);
        $limits->ensureCanAdd($tenant, 'employees');
    }

    public function test_adding_an_employee_beyond_the_limit_is_blocked(): void
    {
        $tenant = $this->makeTenant(['plan_slug' => 'free']);

        $response = $this->actingAs($tenant->owner)->post(route('tenant.employees.store'), [
            'name' => 'Second Employee',
            'email' => 'second.employee@example.test',
            'password' => 'password123',
            'role' => 'employee',
        ]);

        $response->assertSessionHas('upgrade_required');
        $this->assertDatabaseMissing('users', ['email' => 'second.employee@example.test']);
    }

    public function test_professional_plan_allows_additional_employees(): void
    {
        $tenant = $this->makeTenant(['plan_slug' => 'professional']);

        $this->actingAs($tenant->owner)->post(route('tenant.employees.store'), [
            'name' => 'Extra Employee',
            'email' => 'extra.employee@example.test',
            'password' => 'password123',
            'role' => 'employee',
        ])->assertRedirect(route('tenant.employees.index'));

        $this->assertDatabaseHas('users', [
            'tenant_id' => $tenant->id,
            'email' => 'extra.employee@example.test',
        ]);
    }

    public function test_expired_subscription_redirects_to_billing(): void
    {
        $tenant = $this->makeTenant(['plan_slug' => 'professional']);

        $tenant->currentSubscription->update([
            'status' => 'expired',
            'ends_at' => now()->subDay(),
            'grace_ends_at' => null,
        ]);
        $tenant->update(['status' => 'expired']);

        $this->actingAs($tenant->owner)
            ->get(route('tenant.dashboard'))
            ->assertRedirect(route('tenant.billing.plans'));

        // Billing remains accessible while the workspace is locked.
        $this->actingAs($tenant->owner)
            ->get(route('tenant.billing.index'))
            ->assertOk();
    }

    public function test_expiration_command_moves_subscription_through_grace_period(): void
    {
        $tenant = $this->makeTenant(['plan_slug' => 'starter']);
        $subscription = $tenant->currentSubscription;

        $subscription->update([
            'status' => 'active',
            'ends_at' => now()->subDay(),
            'grace_ends_at' => null,
        ]);

        $this->artisan('subscriptions:process-expirations')->assertSuccessful();

        $subscription->refresh();
        $this->assertSame('past_due', $subscription->status);
        $this->assertNotNull($subscription->grace_ends_at);

        $subscription->update(['grace_ends_at' => now()->subDay()]);

        $this->artisan('subscriptions:process-expirations')->assertSuccessful();

        $this->assertSame('expired', $subscription->fresh()->status);
        $this->assertSame('expired', $tenant->fresh()->status);
    }
}
