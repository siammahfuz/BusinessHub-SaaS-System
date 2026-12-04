<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CashRegister;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\WarehouseStock;
use App\Support\Tenancy\TenantManager;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(Tenant $tenant): void
    {
        $tenants = app(TenantManager::class);

        $tenants->runFor($tenant, function () use ($tenant) {
            $warehouse = $tenant->warehouses()->where('is_default', true)->first() ?? $tenant->warehouses()->first();
            $category = $tenant->products()->exists() ? null : Category::where('slug', 'general')->first();
            $unit = Unit::first();
            $group = CustomerGroup::first();

            $brandNames = ['Northwind', 'Aurora', 'Everly', 'Kestrel', 'Lumen'];
            $brands = collect($brandNames)->map(fn ($name) => Brand::firstOrCreate(
                ['tenant_id' => $tenant->id, 'slug' => Str::slug($name)],
                ['name' => $name, 'status' => true]
            ));

            $productSeeds = [
                ['Espresso Beans 1kg', 'BEV-001', 12.50, 22.00, 80],
                ['Green Tea Box (50)', 'BEV-002', 6.00, 11.50, 120],
                ['Ceramic Mug 350ml', 'HOM-001', 3.20, 8.90, 60],
                ['Glass Water Bottle', 'HOM-002', 4.10, 12.50, 45],
                ['Notebook A5 Hardcover', 'STA-001', 2.40, 7.00, 150],
                ['Gel Pen Pack (10)', 'STA-002', 1.80, 5.50, 200],
                ['Desk Organiser', 'OFF-001', 6.40, 15.00, 30],
                ['Wireless Mouse', 'OFF-002', 9.80, 24.00, 25],
                ['USB-C Cable 2m', 'TEC-001', 3.60, 10.00, 70],
                ['Bluetooth Speaker', 'TEC-002', 18.00, 42.00, 18],
                ['Canvas Tote Bag', 'ACC-001', 4.25, 14.00, 55],
                ['Stainless Lunch Box', 'HOM-003', 7.10, 18.50, 35],
            ];

            $products = collect($productSeeds)->map(function ($seed, $i) use ($tenant, $category, $unit, $brands, $warehouse) {
                [$name, $sku, $cost, $price, $stock] = $seed;

                $product = Product::firstOrCreate(
                    ['tenant_id' => $tenant->id, 'sku' => $sku],
                    [
                        'category_id' => $category?->id,
                        'brand_id' => $brands[$i % $brands->count()]->id,
                        'unit_id' => $unit?->id,
                        'name' => $name,
                        'slug' => Str::slug($name),
                        'purchase_price' => $cost,
                        'selling_price' => $price,
                        'tax_rate' => 0,
                        'stock_alert_level' => 10,
                        'track_stock' => true,
                        'status' => true,
                    ]
                );

                if ($warehouse) {
                    WarehouseStock::firstOrCreate(
                        ['tenant_id' => $tenant->id, 'warehouse_id' => $warehouse->id, 'product_id' => $product->id],
                        ['quantity' => $stock, 'avg_cost' => $cost]
                    );
                }

                return $product;
            });

            $customerSeeds = [
                ['Olivia Bennett', 'olivia@example.com', '+1 555 0101', 'Bennett Studio'],
                ['Marcus Chen', 'marcus@example.com', '+1 555 0102', 'Chen & Co.'],
                ['Sofia Alvarez', 'sofia@example.com', '+1 555 0103', 'Alvarez Café'],
                ['Ethan Brooks', 'ethan@example.com', '+1 555 0104', 'Brooks Fitness'],
                ['Amara Osei', 'amara@example.com', '+1 555 0105', 'Osei Design'],
                ['Liam Parker', 'liam@example.com', '+1 555 0106', 'Parker Offices'],
                ['Walk-in Customer', null, null, null],
            ];

            $customers = collect($customerSeeds)->map(fn ($seed) => Customer::firstOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $seed[0]],
                [
                    'customer_group_id' => $group?->id,
                    'email' => $seed[1],
                    'phone' => $seed[2],
                    'company' => $seed[3],
                    'status' => true,
                ]
            ));

            $supplierSeeds = [
                ['Meridian Wholesale', 'orders@meridian.test', '+1 555 0201'],
                ['Harbour Imports', 'sales@harbour.test', '+1 555 0202'],
                ['Atlas Supply Co.', 'hello@atlas.test', '+1 555 0203'],
            ];

            $suppliers = collect($supplierSeeds)->map(fn ($seed) => Supplier::firstOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $seed[0]],
                ['email' => $seed[1], 'phone' => $seed[2], 'status' => true]
            ));

            if ($tenant->sales()->exists()) {
                return;
            }

            $cashCategory = ExpenseCategory::where('name', 'Miscellaneous')->first() ?? ExpenseCategory::first();
            $register = CashRegister::first();

            // Purchases (stock is already seeded above, so these are opening purchase records).
            for ($p = 1; $p <= 5; $p++) {
                $supplier = $suppliers->random();
                $items = $products->random(rand(2, 4));
                $subtotal = 0;
                $purchase = Purchase::create([
                    'tenant_id' => $tenant->id,
                    'supplier_id' => $supplier->id,
                    'warehouse_id' => $warehouse->id,
                    'user_id' => $tenant->owner_id,
                    'reference_no' => 'PUR-'.str_pad((string) (1000 + $p), 5, '0', STR_PAD_LEFT),
                    'purchase_date' => now()->subDays(rand(10, 70)),
                    'status' => 'received',
                    'note' => 'Seeded purchase order',
                ]);

                foreach ($items as $product) {
                    $qty = rand(5, 30);
                    $total = round($qty * (float) $product->purchase_price, 2);
                    $subtotal += $total;
                    $purchase->items()->create([
                        'tenant_id' => $tenant->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $qty,
                        'unit_cost' => $product->purchase_price,
                        'total' => $total,
                    ]);
                }

                $paid = $p <= 3 ? $subtotal : round($subtotal / 2, 2);
                $purchase->update([
                    'subtotal' => $subtotal,
                    'total' => $subtotal,
                    'paid' => $paid,
                    'due' => round($subtotal - $paid, 2),
                ]);
            }

            // Sales spread across the last 45 days.
            for ($s = 1; $s <= 26; $s++) {
                $customer = $customers->random();
                $date = now()->subDays(rand(0, 45));
                $lineItems = $products->random(rand(1, 4));
                $subtotal = 0;
                $itemRows = [];

                foreach ($lineItems as $product) {
                    $qty = rand(1, 6);
                    $lineTotal = round($qty * (float) $product->selling_price, 2);
                    $subtotal += $lineTotal;
                    $itemRows[] = [
                        'tenant_id' => $tenant->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $qty,
                        'unit_price' => $product->selling_price,
                        'unit_cost' => $product->purchase_price,
                        'total' => $lineTotal,
                        'tax_rate' => 0,
                        'tax_amount' => 0,
                    ];
                }

                $discount = $s % 7 === 0 ? round($subtotal * 0.05, 2) : 0;
                $total = round($subtotal - $discount, 2);
                $paid = match (true) {
                    $s % 5 === 0 => 0,
                    $s % 3 === 0 => round($total / 2, 2),
                    default => $total,
                };

                $sale = Sale::create([
                    'tenant_id' => $tenant->id,
                    'customer_id' => $customer->id,
                    'warehouse_id' => $warehouse->id,
                    'user_id' => $tenant->owner_id,
                    'invoice_no' => 'SINV-'.str_pad((string) (10000 + $s), 6, '0', STR_PAD_LEFT),
                    'sale_date' => $date,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $total,
                    'paid' => $paid,
                    'due' => round($total - $paid, 2),
                    'status' => 'completed',
                    'payment_method' => $paid > 0 ? 'cash' : null,
                ]);

                $sale->items()->createMany($itemRows);

                if ($paid > 0) {
                    $sale->payments()->create([
                        'tenant_id' => $tenant->id,
                        'user_id' => $tenant->owner_id,
                        'amount' => $paid,
                        'method' => 'cash',
                        'paid_at' => $date,
                    ]);

                    DB::table('financial_transactions')->insert([
                        'tenant_id' => $tenant->id,
                        'user_id' => $tenant->owner_id,
                        'type' => 'payment_received',
                        'category' => 'Customer payment',
                        'amount' => $paid,
                        'payment_method' => 'cash',
                        'reference_type' => Sale::class,
                        'reference_id' => $sale->id,
                        'description' => 'Payment for sale '.$sale->invoice_no,
                        'transaction_date' => $date->toDateString(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            foreach ([
                ['Rent', 1200, 25], ['Utilities', 240, 18], ['Marketing', 380, 9],
                ['Salaries', 2400, 30], ['Transport', 95, 4], ['Miscellaneous', 60, 2],
            ] as [$categoryName, $amount, $daysAgo]) {
                $expenseCategory = ExpenseCategory::where('name', $categoryName)->first() ?? $cashCategory;
                $expense = Expense::create([
                    'tenant_id' => $tenant->id,
                    'expense_category_id' => $expenseCategory?->id,
                    'warehouse_id' => $warehouse->id,
                    'user_id' => $tenant->owner_id,
                    'reference_no' => 'EXP-'.Str::upper(Str::random(8)),
                    'expense_date' => now()->subDays($daysAgo),
                    'amount' => $amount,
                    'payment_method' => 'cash',
                    'note' => $categoryName.' expense',
                ]);

                if ($register) {
                    $register->decrement('current_balance', $amount);
                }

                DB::table('financial_transactions')->insert([
                    'tenant_id' => $tenant->id,
                    'user_id' => $tenant->owner_id,
                    'type' => 'expense',
                    'category' => $categoryName,
                    'amount' => $amount,
                    'payment_method' => 'cash',
                    'reference_type' => Expense::class,
                    'reference_id' => $expense->id,
                    'description' => $categoryName.' expense',
                    'transaction_date' => now()->subDays($daysAgo)->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $tenant->supportTickets()->create([
                'user_id' => $tenant->owner_id,
                'ticket_no' => 'TKT-'.Str::upper(Str::random(8)),
                'category' => 'Billing',
                'subject' => 'Question about upgrading to Professional',
                'priority' => 'medium',
                'status' => 'open',
                'last_reply_at' => now()->subHours(5),
            ]);
        });
    }
}
