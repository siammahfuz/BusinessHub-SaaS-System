@extends('layouts.tenant')

@section('title', 'New sale')
@section('heading', 'New sale')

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
    ])->values();
    $defaults = [
        'warehouse' => old('warehouse_id', $defaultWarehouse?->id),
        'customer' => old('customer_id'),
        'date' => old('sale_date', now()->toDateString()),
        'items' => old('items', []),
        'discount' => old('discount', 0),
        'paid' => old('paid', 0),
        'method' => old('payment_method', 'cash'),
        'note' => old('note'),
        'symbol' => $currencySymbol,
    ];
@endphp

<x-page-header title="New sale" subtitle="Create an invoice and update stock in one step">
    <a href="{{ route('tenant.sales.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <a href="{{ route('tenant.pos') }}" class="btn btn-outline-primary"><i class="bi bi-basket me-1"></i>Open POS</a>
</x-page-header>

<form method="POST" action="{{ route('tenant.sales.store') }}" x-data="saleForm()" @submit="if (! items.some(r => r.product_id)) { $event.preventDefault(); alert('Add at least one product.'); }">
    @csrf

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Sale details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Warehouse <span class="text-danger">*</span></label>
                            <select name="warehouse_id" class="form-select" x-model="warehouse" required>
                                <option value="">Select warehouse</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Customer</label>
                            <select name="customer_id" class="form-select" x-model="customer">
                                <option value="">Walk-in customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sale date <span class="text-danger">*</span></label>
                            <input type="date" name="sale_date" class="form-control" x-model="saleDate" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Items</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" @click="addRow()"><i class="bi bi-plus-lg me-1"></i>Add row</button>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th style="min-width:220px;">Product</th><th style="width:110px;">Qty</th><th style="width:130px;">Price</th><th style="width:120px;">Discount</th><th class="text-end">Total</th><th></th></tr></thead>
                        <tbody>
                        <template x-for="(row, index) in items" :key="row.key">
                            <tr>
                                <td>
                                    <select class="form-select" x-model="row.product_id" :name="`items[${index}][product_id]`" @change="selectProduct(row)" required>
                                        <option value="">Choose product</option>
                                        <template x-for="product in products" :key="product.id">
                                            <option :value="product.id" x-text="product.name + ' · ' + product.sku"></option>
                                        </template>
                                    </select>
                                    <div class="small text-muted mt-1" x-show="row.product_id">
                                        <span x-text="'In stock: ' + stock(row.product_id) + ' ' + unitOf(row.product_id)"></span>
                                    </div>
                                </td>
                                <td><input type="number" min="0.001" step="0.001" class="form-control" x-model.number="row.quantity" :name="`items[${index}][quantity]`" required></td>
                                <td><input type="number" min="0" step="0.01" class="form-control" x-model.number="row.unit_price" :name="`items[${index}][unit_price]`" required></td>
                                <td><input type="number" min="0" step="0.01" class="form-control" x-model.number="row.discount" :name="`items[${index}][discount]`"></td>
                                <td class="text-end fw-semibold" x-text="money(lineTotal(row))"></td>
                                <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger" @click="removeRow(index)" title="Remove"><i class="bi bi-x-lg"></i></button></td>
                            </tr>
                        </template>
                        <tr x-show="! items.length"><td colspan="6" class="text-center text-muted py-4">No items yet. Add a row to begin.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Note</div>
                <div class="card-body">
                    <textarea name="note" rows="2" class="form-control" x-model="note" placeholder="Optional note printed on the invoice"></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3" style="position:sticky;top:88px;">
                <div class="card-header">Summary</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span x-text="money(subtotal())"></span></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Tax</span><span x-text="money(taxTotal())"></span></div>
                    <div class="d-flex justify-content-between mb-2 align-items-center">
                        <span class="text-muted">Order discount</span>
                        <input type="number" min="0" step="0.01" name="discount" class="form-control form-control-sm text-end" style="width:110px;" x-model.number="discount">
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3"><span class="fw-bold">Total</span><span class="fw-bold fs-5" x-text="money(total())"></span></div>
                    <div class="mb-2">
                        <label class="form-label">Amount paid</label>
                        <input type="number" min="0" step="0.01" name="paid" class="form-control" x-model.number="paid">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment method</label>
                        <select name="payment_method" class="form-select" x-model="method">
                            @foreach (['cash' => 'Cash', 'card' => 'Card', 'bank' => 'Bank transfer', 'mobile' => 'Mobile money', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Balance due</span>
                        <span class="fw-semibold" :class="remaining() > 0 ? 'text-danger' : 'text-success'" x-text="money(remaining())"></span>
                    </div>
                    <div class="d-grid gap-2">
                        <button name="print" value="1" class="btn btn-outline-primary"><i class="bi bi-printer me-1"></i>Save &amp; print</button>
                        <button class="btn btn-primary btn-lg">Record sale</button>
                        <a href="{{ route('tenant.sales.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
window.saleProducts = @json($productsData);
window.saleStocks = @json($productStocks);
window.saleDefaults = @json($defaults);

function saleForm() {
    const defaults = window.saleDefaults || {};
    let oldItems = Array.isArray(defaults.items) && defaults.items.length ? defaults.items : [];
    if (!oldItems.length) {
        oldItems = [{ product_id: '', quantity: 1, unit_price: 0, discount: 0 }];
    }
    let key = 0;
    return {
        products: window.saleProducts || [],
        stocks: window.saleStocks || {},
        warehouse: defaults.warehouse ?? '',
        customer: defaults.customer ?? '',
        saleDate: defaults.date,
        note: defaults.note ?? '',
        discount: Number(defaults.discount || 0),
        paid: Number(defaults.paid || 0),
        method: defaults.method || 'cash',
        symbol: defaults.symbol || '$',
        items: oldItems.map((row) => ({
            key: key++,
            product_id: row.product_id ?? '',
            quantity: row.quantity ?? 1,
            unit_price: row.unit_price ?? 0,
            discount: row.discount ?? 0,
        })),
        addRow() {
            this.items.push({ key: key++, product_id: '', quantity: 1, unit_price: 0, discount: 0 });
        },
        removeRow(index) {
            this.items.splice(index, 1);
            if (!this.items.length) this.addRow();
        },
        product(id) {
            return this.products.find((p) => p.id == id);
        },
        unitOf(id) {
            const p = this.product(id);
            return p ? p.unit : 'pcs';
        },
        stock(id) {
            const row = this.stocks[id];
            if (!row || !this.warehouse) return 0;
            return Number(row[this.warehouse] || 0);
        },
        selectProduct(row) {
            const p = this.product(row.product_id);
            if (p && (!row.unit_price || Number(row.unit_price) === 0)) {
                row.unit_price = p.price;
            }
        },
        lineSubtotal(row) {
            const qty = Number(row.quantity || 0);
            const price = Number(row.unit_price || 0);
            const disc = Math.min(Number(row.discount || 0), qty * price);
            return Math.max(0, qty * price - disc);
        },
        lineTotal(row) {
            const p = this.product(row.product_id);
            const tax = p ? Number(p.tax || 0) : 0;
            return this.lineSubtotal(row) * (1 + tax / 100);
        },
        subtotal() {
            return this.items.reduce((sum, row) => sum + this.lineSubtotal(row), 0);
        },
        taxTotal() {
            return this.items.reduce((sum, row) => sum + (this.lineTotal(row) - this.lineSubtotal(row)), 0);
        },
        total() {
            return Math.max(0, this.subtotal() + this.taxTotal() - Number(this.discount || 0));
        },
        remaining() {
            return Math.max(0, this.total() - Number(this.paid || 0));
        },
        money(value) {
            return this.symbol + Number(value || 0).toFixed(2);
        },
    };
}
</script>
@endpush
