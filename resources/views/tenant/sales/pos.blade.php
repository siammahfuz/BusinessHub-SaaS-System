@extends('layouts.tenant')

@section('title', 'Point of Sale')
@section('heading', 'Point of Sale')

@section('content')
@php
    $productsData = $products->map(fn ($product) => [
        'id' => $product->id,
        'name' => $product->name,
        'sku' => $product->sku,
        'price' => (float) $product->selling_price,
        'tax' => (float) $product->tax_rate,
        'unit' => $product->unit?->short_name ?? 'pcs',
        'track' => (bool) $product->track_stock,
        'stock' => (float) ($product->total_stock ?? 0),
    ])->values();
    $defaults = [
        'warehouse' => $defaultWarehouse?->id,
        'symbol' => $currencySymbol,
        'date' => now()->toDateString(),
    ];
@endphp

<x-page-header title="Point of Sale" subtitle="Fast checkout with live stock and automatic tax">
    <a href="{{ route('tenant.sales.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Sales</a>
    <a href="{{ route('tenant.sales.create') }}" class="btn btn-outline-primary"><i class="bi bi-receipt me-1"></i>Full invoice form</a>
</x-page-header>

<form method="POST" action="{{ route('tenant.sales.store') }}" x-data="posForm()" @submit="if (! cart.length) { $event.preventDefault(); alert('Add at least one product to the cart.'); }">
    @csrf
    <input type="hidden" name="sale_date" :value="date">

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <input type="search" class="form-control" placeholder="Search products by name or SKU…" x-model="search">
                        </div>
                        <div class="col-md-4">
                            <select name="warehouse_id" class="form-select" x-model="warehouse" required>
                                <option value="">Select warehouse</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="customer_id" class="form-select" x-model="customer">
                                <option value="">Walk-in customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-2" style="max-height:calc(100vh - 260px);overflow-y:auto;">
                <template x-for="product in filteredProducts()" :key="product.id">
                    <div class="col-sm-6 col-xl-4">
                        <button type="button" class="card w-100 h-100 text-start border-0 shadow-sm product-tile" @click="add(product)">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-truncate" x-text="product.name"></div>
                                        <div class="text-muted small" x-text="product.sku"></div>
                                    </div>
                                    <span class="badge badge-soft-primary" x-text="money(product.price)"></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="small" :class="available(product) > 0 ? 'text-success' : 'text-danger'" x-text="available(product) + ' ' + product.unit + ' available'"></span>
                                    <span class="stat-icon icon-primary" style="width:32px;height:32px;font-size:.8rem;"><i class="bi bi-plus-lg"></i></span>
                                </div>
                            </div>
                        </button>
                    </div>
                </template>
                <div class="col-12" x-show="! filteredProducts().length">
                    <div class="card"><div class="card-body text-center text-muted py-5">No products match your search.</div></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card" style="position:sticky;top:88px;">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cart3 me-2"></i>Cart</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0" x-show="cart.length" @click="cart = []">Clear</button>
                </div>
                <div class="table-responsive" style="max-height:320px;overflow-y:auto;">
                    <table class="table align-middle mb-0">
                        <tbody>
                        <template x-for="(row, index) in cart" :key="row.id">
                            <tr>
                                <td>
                                    <div class="fw-semibold small" x-text="row.name"></div>
                                    <div class="text-muted" style="font-size:.72rem;" x-text="money(row.price) + ' each'"></div>
                                </td>
                                <td style="width:110px;">
                                    <div class="input-group input-group-sm">
                                        <button type="button" class="btn btn-outline-secondary" @click="decrease(index)">−</button>
                                        <input type="number" min="0.001" step="0.001" class="form-control text-center" x-model.number="row.quantity">
                                        <button type="button" class="btn btn-outline-secondary" @click="row.quantity = Number(row.quantity) + 1">+</button>
                                    </div>
                                </td>
                                <td class="text-end small fw-semibold" x-text="money(lineTotal(row))"></td>
                                <td class="text-end"><button type="button" class="btn btn-sm btn-link text-danger p-0" @click="cart.splice(index, 1)"><i class="bi bi-x-lg"></i></button></td>
                            </tr>
                        </template>
                        <tr x-show="! cart.length"><td colspan="4" class="text-center text-muted py-4">Cart is empty. Tap a product to add it.</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-body border-top">
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted small">Subtotal</span><span class="small" x-text="money(subtotal())"></span></div>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted small">Tax</span><span class="small" x-text="money(taxTotal())"></span></div>
                    <div class="d-flex justify-content-between mb-2 align-items-center">
                        <span class="text-muted small">Discount</span>
                        <input type="number" min="0" step="0.01" name="discount" class="form-control form-control-sm text-end" style="width:100px;" x-model.number="discount">
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3"><span class="fw-bold fs-5">Total</span><span class="fw-bold fs-4" x-text="money(total())"></span></div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Paid now</label>
                            <input type="number" min="0" step="0.01" name="paid" class="form-control" x-model.number="paid">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Method</label>
                            <select name="payment_method" class="form-select" x-model="method">
                                @foreach (['cash' => 'Cash', 'card' => 'Card', 'bank' => 'Bank', 'mobile' => 'Mobile'] as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small">Change / balance</span>
                        <span class="fw-semibold" :class="(Number(paid) - total()) >= 0 ? 'text-success' : 'text-danger'" x-text="money(Number(paid) - total())"></span>
                    </div>

                    <template x-for="(row, index) in cart" :key="'h' + row.id">
                        <div>
                            <input type="hidden" :name="`items[${index}][product_id]`" :value="row.id">
                            <input type="hidden" :name="`items[${index}][quantity]`" :value="row.quantity">
                            <input type="hidden" :name="`items[${index}][unit_price]`" :value="row.price">
                            <input type="hidden" :name="`items[${index}][discount]`" :value="row.discount || 0">
                        </div>
                    </template>
                    <input type="hidden" name="note" value="POS sale">

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-lg"><i class="bi bi-check-circle me-1"></i>Complete sale</button>
                        <button name="print" value="1" class="btn btn-outline-secondary" :disabled="! cart.length"><i class="bi bi-printer me-1"></i>Complete &amp; print</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('styles')
<style>
    .product-tile { transition: transform .12s ease, box-shadow .12s ease; }
    .product-tile:hover { transform: translateY(-2px); box-shadow: 0 12px 28px -18px rgba(16,24,40,.4) !important; }
</style>
@endpush

@push('scripts')
<script>
window.posProducts = @json($productsData);
window.posStocks = @json($productStocks);
window.posDefaults = @json($defaults);

function posForm() {
    const defaults = window.posDefaults || {};
    return {
        products: window.posProducts || [],
        stocks: window.posStocks || {},
        search: '',
        warehouse: defaults.warehouse ?? '',
        customer: '',
        date: defaults.date,
        symbol: defaults.symbol || '$',
        discount: 0,
        paid: 0,
        method: 'cash',
        cart: [],
        filteredProducts() {
            const term = this.search.toLowerCase().trim();
            return this.products.filter((p) => !term || p.name.toLowerCase().includes(term) || String(p.sku || '').toLowerCase().includes(term));
        },
        available(product) {
            if (!product.track) return 999999;
            const row = this.stocks[product.id];
            if (!row || !this.warehouse) return product.stock;
            return Number(row[this.warehouse] || 0);
        },
        add(product) {
            if (!this.warehouse) {
                alert('Choose a warehouse before adding products.');
                return;
            }
            const existing = this.cart.find((r) => r.id === product.id);
            if (existing) {
                existing.quantity = Number(existing.quantity) + 1;
                return;
            }
            this.cart.push({
                id: product.id,
                name: product.name,
                price: product.price,
                tax: product.tax,
                quantity: 1,
                discount: 0,
            });
        },
        decrease(index) {
            const row = this.cart[index];
            row.quantity = Number(row.quantity) - 1;
            if (row.quantity <= 0) this.cart.splice(index, 1);
        },
        lineSubtotal(row) {
            const gross = Number(row.quantity || 0) * Number(row.price || 0);
            return Math.max(0, gross - Math.min(Number(row.discount || 0), gross));
        },
        lineTotal(row) {
            return this.lineSubtotal(row) * (1 + Number(row.tax || 0) / 100);
        },
        subtotal() { return this.cart.reduce((s, r) => s + this.lineSubtotal(r), 0); },
        taxTotal() { return this.cart.reduce((s, r) => s + (this.lineTotal(r) - this.lineSubtotal(r)), 0); },
        total() { return Math.max(0, this.subtotal() + this.taxTotal() - Number(this.discount || 0)); },
        money(value) { return this.symbol + Number(value || 0).toFixed(2); },
    };
}
</script>
@endpush
