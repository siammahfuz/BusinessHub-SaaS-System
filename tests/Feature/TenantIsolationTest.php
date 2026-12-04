<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Tenancy\TenantManager;
use Database\Seeders\PlatformSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPlatform;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use InteractsWithPlatform, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlans();
    }

    protected function productFor(int $tenantId, string $sku, string $name): Product
    {
        $tenant = Tenant::findOrFail($tenantId);

        return app(TenantManager::class)->runFor($tenant, fn () => Product::create([
            'name' => $name,
            'slug' => str($name)->slug()->toString(),
            'sku' => $sku,
            'purchase_price' => 10,
            'selling_price' => 15,
            'status' => true,
        ]));
    }

    public function test_global_scope_only_returns_the_current_tenants_records(): void
    {
        $tenantA = $this->makeTenant();
        $tenantB = $this->makeTenant();

        $productA = $this->productFor($tenantA->id, 'A-001', 'Tenant A widget');
        $productB = $this->productFor($tenantB->id, 'B-001', 'Tenant B widget');

        $manager = app(TenantManager::class);

        $manager->runFor($tenantA, function () use ($productA, $productB) {
            $this->assertSame([$productA->id], Product::query()->pluck('id')->all());
            $this->assertNull(Product::find($productB->id));
        });

        $manager->runFor($tenantB, function () use ($productA, $productB) {
            $this->assertSame([$productB->id], Product::query()->pluck('id')->all());
            $this->assertNull(Product::find($productA->id));
        });

        $this->assertSame(2, $manager->withoutTenant(fn () => Product::query()->count()));
    }

    public function test_tenant_cannot_open_another_tenants_product_edit_route(): void
    {
        $tenantA = $this->makeTenant();
        $tenantB = $this->makeTenant();

        $productB = $this->productFor($tenantB->id, 'B-100', 'Private product');

        $this->actingAs($tenantA->owner)
            ->get(route('tenant.products.edit', $productB->id))
            ->assertNotFound();

        $this->actingAs($tenantA->owner)
            ->put(route('tenant.products.update', $productB->id), [
                'name' => 'Hijacked',
                'sku' => 'HACK-1',
                'purchase_price' => 1,
                'selling_price' => 2,
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('products', [
            'id' => $productB->id,
            'name' => 'Private product',
            'tenant_id' => $tenantB->id,
        ]);
    }

    public function test_tenant_cannot_view_another_tenants_customer(): void
    {
        $tenantA = $this->makeTenant();
        $tenantB = $this->makeTenant();

        $customerB = app(TenantManager::class)->runFor($tenantB, fn () => Customer::create([
            'name' => 'Private customer',
            'email' => 'private@example.test',
        ]));

        $this->actingAs($tenantA->owner)
            ->get(route('tenant.customers.show', $customerB->id))
            ->assertNotFound();
    }

    public function test_records_created_through_http_are_stamped_with_the_active_tenant(): void
    {
        $tenantA = $this->makeTenant();

        $this->actingAs($tenantA->owner)
            ->post(route('tenant.products.store'), [
                'name' => 'Owner product',
                'sku' => 'OWN-1',
                'purchase_price' => 5,
                'selling_price' => 9,
                'track_stock' => 0,
                'status' => 1,
            ])
            ->assertRedirect(route('tenant.products.index'));

        $this->assertDatabaseHas('products', [
            'tenant_id' => $tenantA->id,
            'sku' => 'OWN-1',
        ]);
    }

    public function test_platform_user_cannot_access_a_tenant_workspace_without_impersonation(): void
    {
        $tenantA = $this->makeTenant();

        // A raw platform user with no tenant gets redirected to the admin dashboard.
        $this->seed(PlatformSeeder::class);
        $admin = User::where('email', 'admin@businesshub.test')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('tenant.dashboard'))
            ->assertRedirect(route('admin.dashboard'));

        // The tenant owner still sees their own workspace.
        $this->actingAs($tenantA->owner)
            ->get(route('tenant.dashboard'))
            ->assertOk();
    }
}
