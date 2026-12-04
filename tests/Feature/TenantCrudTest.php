<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Support\Tenancy\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPlatform;
use Tests\TestCase;

class TenantCrudTest extends TestCase
{
    use InteractsWithPlatform, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlans();
    }

    public function test_owner_can_create_update_and_delete_a_product(): void
    {
        $tenant = $this->makeTenant();

        $this->actingAs($tenant->owner)->post(route('tenant.products.store'), [
            'name' => 'Coffee Beans',
            'sku' => 'COF-1',
            'purchase_price' => 8,
            'selling_price' => 12,
            'tax_rate' => 5,
            'stock_alert_level' => 10,
            'track_stock' => 0,
            'status' => 1,
        ])->assertRedirect(route('tenant.products.index'));

        $product = Product::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->where('sku', 'COF-1')->firstOrFail();

        $this->actingAs($tenant->owner)->put(route('tenant.products.update', $product), [
            'name' => 'Premium Coffee Beans',
            'sku' => 'COF-1',
            'purchase_price' => 9,
            'selling_price' => 14,
            'track_stock' => 0,
            'status' => 1,
        ])->assertRedirect(route('tenant.products.index'));

        $this->assertSame('Premium Coffee Beans', $product->fresh()->name);

        $this->actingAs($tenant->owner)
            ->delete(route('tenant.products.destroy', $product))
            ->assertRedirect();

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_duplicate_sku_within_a_tenant_is_rejected(): void
    {
        $tenant = $this->makeTenant();

        app(TenantManager::class)->runFor($tenant, fn () => Product::create([
            'name' => 'Existing',
            'slug' => 'existing',
            'sku' => 'DUP-1',
            'purchase_price' => 1,
            'selling_price' => 2,
        ]));

        $this->actingAs($tenant->owner)->from(route('tenant.products.create'))->post(route('tenant.products.store'), [
            'name' => 'Duplicate',
            'sku' => 'DUP-1',
            'purchase_price' => 1,
            'selling_price' => 2,
        ])->assertSessionHasErrors('sku');
    }

    public function test_same_sku_can_exist_in_different_tenants(): void
    {
        $tenantA = $this->makeTenant();
        $tenantB = $this->makeTenant();

        foreach ([$tenantA, $tenantB] as $tenant) {
            $this->actingAs($tenant->owner)->post(route('tenant.products.store'), [
                'name' => 'Shared SKU product',
                'sku' => 'SHARED-1',
                'purchase_price' => 3,
                'selling_price' => 5,
                'track_stock' => 0,
                'status' => 1,
            ])->assertRedirect(route('tenant.products.index'));
        }

        $this->assertSame(2, Product::withoutGlobalScope('tenant')->where('sku', 'SHARED-1')->count());
    }

    public function test_owner_can_create_a_customer(): void
    {
        $tenant = $this->makeTenant();

        $this->actingAs($tenant->owner)->post(route('tenant.customers.store'), [
            'name' => 'Walk-in Customer',
            'email' => 'walkin@example.test',
            'phone' => '+1 555 0199',
            'opening_balance' => 25,
        ])->assertRedirect(route('tenant.customers.index'));

        $this->assertDatabaseHas('customers', [
            'tenant_id' => $tenant->id,
            'name' => 'Walk-in Customer',
        ]);
    }

    public function test_owner_can_create_a_catalog_category(): void
    {
        $tenant = $this->makeTenant();

        $this->actingAs($tenant->owner)->post(route('tenant.catalog.store', 'categories'), [
            'name' => 'Beverages',
            'status' => 1,
        ])->assertRedirect(route('tenant.catalog.index', 'categories'));

        $this->assertDatabaseHas('categories', [
            'tenant_id' => $tenant->id,
            'name' => 'Beverages',
        ]);
    }

    public function test_tenant_dashboard_and_reports_render(): void
    {
        $tenant = $this->makeTenant();

        $this->actingAs($tenant->owner)->get(route('tenant.dashboard'))->assertOk();
        $this->actingAs($tenant->owner)->get(route('tenant.reports.index'))->assertOk();

        foreach (['sales', 'purchases', 'profit', 'inventory', 'dues'] as $type) {
            $this->actingAs($tenant->owner)->get(route('tenant.reports.show', $type))->assertOk();
        }
    }

    public function test_employee_with_limited_role_cannot_delete_products(): void
    {
        $tenant = $this->makeTenant();

        $product = app(TenantManager::class)->runFor($tenant, fn () => Product::create([
            'name' => 'Guarded product',
            'slug' => 'guarded-product',
            'sku' => 'GRD-1',
            'purchase_price' => 1,
            'selling_price' => 2,
        ]));

        // The built-in "employee" role can view products but not delete them.
        $employee = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Limited Employee',
            'email' => 'limited@example.test',
            'password' => 'password123',
            'status' => 'active',
        ]);
        $employee->markEmailAsVerified();
        $role = Role::where('tenant_id', $tenant->id)->where('slug', 'business_owner')->firstOrFail();

        // Create a tenant-scoped role with view-only product access.
        $viewer = Role::create([
            'tenant_id' => $tenant->id,
            'name' => 'Product Viewer',
            'slug' => 'product_viewer',
            'is_system' => false,
        ]);
        $viewer->permissions()->sync(
            Permission::whereIn('slug', ['dashboard.view', 'products.view'])->pluck('id')
        );
        $employee->roles()->attach($viewer);

        $this->assertFalse($employee->hasPermission('products.delete'));

        $this->actingAs($employee)
            ->delete(route('tenant.products.destroy', $product))
            ->assertForbidden();

        $this->assertNotSoftDeleted('products', ['id' => $product->id]);
    }
}
