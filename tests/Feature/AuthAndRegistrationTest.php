<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPlatform;
use Tests\TestCase;

class AuthAndRegistrationTest extends TestCase
{
    use InteractsWithPlatform, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlatform();
    }

    public function test_registration_creates_a_tenant_owner_and_trial_subscription(): void
    {
        $plan = $this->plan('professional');

        $response = $this->post(route('register.store'), [
            'business_name' => 'Fresh Bakery',
            'owner_name' => 'Jamie Fresh',
            'email' => 'jamie@freshbakery.test',
            'phone' => '+1 555 0100',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'business_type' => 'Retail',
            'country' => 'United States',
            'address' => '1 Main Street',
            'currency' => 'USD',
            'plan_id' => $plan->id,
            'terms' => '1',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertAuthenticated();

        $tenant = Tenant::where('name', 'Fresh Bakery')->firstOrFail();
        $owner = User::where('email', 'jamie@freshbakery.test')->firstOrFail();

        $this->assertSame($tenant->id, $owner->tenant_id);
        $this->assertSame($owner->id, $tenant->owner_id);
        $this->assertSame('trial', $tenant->status);

        $this->assertTrue(
            $owner->roles()->where('slug', 'business_owner')->exists(),
            'The owner should receive the business_owner role.'
        );

        $subscription = $tenant->currentSubscription;
        $this->assertNotNull($subscription);
        $this->assertSame($plan->id, $subscription->plan_id);
        $this->assertSame('trialing', $subscription->status);
        $this->assertTrue($subscription->trial_ends_at->isFuture());
    }

    public function test_registration_rejects_a_duplicate_email(): void
    {
        $tenant = $this->makeTenant();

        $response = $this->from(route('register'))->post(route('register.store'), [
            'business_name' => 'Duplicate Co',
            'owner_name' => 'Someone Else',
            'email' => $tenant->owner->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'currency' => 'USD',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_active_user_can_log_in(): void
    {
        $tenant = $this->makeTenant();

        $response = $this->post(route('login.store'), [
            'email' => $tenant->owner->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($tenant->owner->fresh());
    }

    public function test_login_with_wrong_password_fails(): void
    {
        $tenant = $this->makeTenant();

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $tenant->owner->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_tenant_cannot_log_in(): void
    {
        $tenant = $this->makeTenant();
        $tenant->update(['status' => 'suspended']);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $tenant->owner->email,
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_tenant_workspace_returns_suspended_screen(): void
    {
        $tenant = $this->makeTenant();
        $tenant->update(['status' => 'suspended']);

        $this->actingAs($tenant->owner)
            ->get(route('tenant.dashboard'))
            ->assertStatus(403)
            ->assertSee('suspended', false);
    }

    public function test_platform_administrator_lands_on_the_admin_dashboard(): void
    {
        $admin = User::where('email', 'admin@businesshub.test')->firstOrFail();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin->fresh());
    }

    public function test_owner_role_has_all_tenant_permissions(): void
    {
        $tenant = $this->makeTenant();
        $owner = $tenant->owner;

        $this->assertTrue($owner->hasPermission('products.create'));
        $this->assertTrue($owner->hasPermission('subscription.manage'));
        $this->assertFalse($owner->hasPermission('platform.tenants.manage'));
        $this->assertFalse($owner->isSuperAdmin());
    }
}
