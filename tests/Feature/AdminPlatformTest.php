<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\User;
use App\Services\InvoiceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPlatform;
use Tests\TestCase;

class AdminPlatformTest extends TestCase
{
    use InteractsWithPlatform, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlatform();
    }

    protected function admin(): User
    {
        return User::where('email', 'admin@businesshub.test')->firstOrFail();
    }

    public function test_platform_admin_can_access_key_admin_pages(): void
    {
        $tenant = $this->makeTenant();

        $this->actingAs($this->admin())->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.tenants.index'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.tenants.show', $tenant))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.plans.index'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.subscriptions.index'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.invoices.index'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.settings.index'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.activity.index'))->assertOk();

        $this->actingAs($this->admin())->get(route('admin.content.index', 'pages'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.content.index', 'posts'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.content.index', 'faqs'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.content.index', 'testimonials'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.email-templates.index'))->assertOk();
    }

    public function test_tenant_user_cannot_access_platform_administration(): void
    {
        $tenant = $this->makeTenant();

        $this->actingAs($tenant->owner)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_approve_a_manual_payment_and_activate_subscription(): void
    {
        $tenant = $this->makeTenant(['plan_slug' => 'professional']);
        $subscription = $tenant->currentSubscription;

        $invoice = app(InvoiceService::class)->create($tenant, $subscription, 49);

        $payment = $tenant->payments()->create([
            'subscription_id' => $subscription->id,
            'invoice_id' => $invoice->id,
            'gateway' => 'manual',
            'gateway_reference' => 'MANUAL-TEST-1',
            'amount' => 49,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.payments.approve', $payment))
            ->assertRedirect();

        $this->assertSame('completed', $payment->fresh()->status);
        $this->assertSame('active', $subscription->fresh()->status);
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertNotNull($payment->fresh()->paid_at);
        $this->assertSame($this->admin()->id, $payment->fresh()->approved_by);
    }

    public function test_admin_can_reject_a_pending_payment(): void
    {
        $tenant = $this->makeTenant(['plan_slug' => 'starter']);
        $subscription = $tenant->currentSubscription;
        $invoice = app(InvoiceService::class)->create($tenant, $subscription, 19);

        $payment = $tenant->payments()->create([
            'subscription_id' => $subscription->id,
            'invoice_id' => $invoice->id,
            'gateway' => 'manual',
            'gateway_reference' => 'MANUAL-TEST-2',
            'amount' => 19,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.payments.reject', $payment), ['reason' => 'Funds not received'])
            ->assertRedirect();

        $this->assertSame('rejected', $payment->fresh()->status);
        $this->assertSame('Funds not received', $payment->fresh()->failure_reason);
        $this->assertNotSame('completed', $payment->fresh()->status);
    }

    public function test_only_pending_payments_can_be_approved(): void
    {
        $tenant = $this->makeTenant();
        $payment = Payment::create([
            'tenant_id' => $tenant->id,
            'gateway' => 'manual',
            'gateway_reference' => 'ALREADY-DONE',
            'amount' => 10,
            'currency' => 'USD',
            'status' => 'completed',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.payments.approve', $payment))
            ->assertSessionHas('error');

        $this->assertSame('completed', $payment->fresh()->status);
    }

    public function test_admin_can_suspend_and_reactivate_a_tenant(): void
    {
        $tenant = $this->makeTenant();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.tenants.suspend', $tenant), ['reason' => 'Chargeback investigation'])
            ->assertRedirect();

        $this->assertSame('suspended', $tenant->fresh()->status);
        $this->assertSame('Chargeback investigation', $tenant->fresh()->suspension_reason);

        $this->actingAs($admin)
            ->post(route('admin.tenants.activate', $tenant))
            ->assertRedirect();

        $this->assertSame('active', $tenant->fresh()->status);
    }
}
