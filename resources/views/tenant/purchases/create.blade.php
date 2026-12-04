@extends('layouts.tenant')

@section('title', 'New purchase')
@section('heading', 'New purchase')

@section('content')
@php
    $productsData = $products->map(fn ($product) => [
        'id' => $product->id,
        'name' => $product->name,
        'sku' => $product->sku,
        'cost' => (float) $product->purchase_price,
        'tax' => (float) $product->tax_rate,
    ])->values();
    $defaults = [
        'supplier' => old('supplier_id'),
        'warehouse' => old('warehouse_id', $defaultWarehouse?->id),
        'date' => old('purchase_date', now()->toDateString()),
        'items' => old('items', []),
        'discount' => old('discount', 0),
        'paid' => old('paid', 0),
        'note' => old('note'),
    ];
@endphp

<x-page-header title="New purchase" subtitle="Receive stock and record supplier payable">
    <a href="{{ route('tenant.purchases.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ route('tenant.purchases.store') }}" x-data="purchaseForm()" @submit="if (! items.some(r => r.product_id)) { $event.preventDefault(); alert('Add at least one product.'); }">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Purchase details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id" class="form-select" x-model="supplier">
                                <option value="">No supplier</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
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
                            <label class="form-label">Purchase date <span class="text-danger">*</span></label>
                            <input type="date" name="purchase_date" class="form-control" x-model="purchaseDate" required>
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
                        <thead><tr><th style="min-width:220px;">Product</th><th style="width:110px;">Qty</th><th style="width:130px;">Unit cost</th><th style="width:120px;">Discount</th><th class="text-end">Total</th><th></th></tr></thead>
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
                                </td>
                                <td><input type="number" min="0.001" step="0.001" class="form-control" x-model.number="row.quantity" :name="`items[${index}][quantity]`" required></td>
                                <td><input type="number" min="0" step="0.01" class="form-control" x-model.number="row.unit_cost" :name="`items[${index}][unit_cost]`" required></td>
                                <td><input type="number" min="0" step="0.01" class="form-control" x-model.number="row.discount" :name="`items[${index}][discount]`"></td>
                                <td class="text-end fw-semibold" x-text="money(lineTotal(row))"></td>
                                <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger" @click="removeRow(index)"><i class="bi bi-x-lg"></i></button></td>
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
                    <textarea name="note" rows="2" class="form-control" x-model="note" placeholder="Optional note about this purchase"></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card" style="position:sticky;top:88px;">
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
                    <div class="mb-3">
                        <label class="form-label">Amount paid</label>
                        <input type="number" min="0" step="0.01" name="paid" class="form-control" x-model.number="paid">
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Balance due</span>
                        <span class="fw-semibold text-danger" x-text="money(Math.max(0, total() - Number(paid || 0)))"></span>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-lg"><i class="bi bi-check-circle me-1"></i>Record purchase</button>
                        <a href="{{ route('tenant.purchases.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
window.purchaseProducts = @json($productsData);
window.purchaseDefaults = @json($defaults);

function purchaseForm() {
    const defaults = window.purchaseDefaults || {};
    let oldItems = Array.isArray(defaults.items) && defaults.items.length ? defaults.items : [{ product_id: '', quantity: 1, unit_cost: 0, discount: 0 }];
    let key = 0;
    return {
        products: window.purchaseProducts || [],
        supplier: defaults.supplier ?? '',
        warehouse: defaults.warehouse ?? '',
        purchaseDate: defaults.date,
        note: defaults.note ?? '',
        discount: Number(defaults.discount || 0),
        paid: Number(defaults.paid || 0),
        items: oldItems.map((row) => ({
            key: key++,
            product_id: row.product_id ?? '',
            quantity: row.quantity ?? 1,
            unit_cost: row.unit_cost ?? 0,
            discount: row.discount ?? 0,
        })),
        addRow() { this.items.push({ key: key++, product_id: '', quantity: 1, unit_cost: 0, discount: 0 }); },
        removeRow(index) { this.items.splice(index, 1); if (!this.items.length) this.addRow(); },
        product(id) { return this.products.find((p) => p.id == id); },
        selectProduct(row) {
            const p = this.product(row.product_id);
            if (p && (!row.unit_cost || Number(row.unit_cost) === 0)) row.unit_cost = p.cost;
        },
        lineSubtotal(row) {
            const gross = Number(row.quantity || 0) * Number(row.unit_cost || 0);
            return Math.max(0, gross - Math.min(Number(row.discount || 0), gross));
        },
        lineTotal(row) {
            const p = this.product(row.product_id);
            const tax = p ? Number(p.tax || 0) : 0;
            return this.lineSubtotal(row) * (1 + tax / 100);
        },
        subtotal() { return this.items.reduce((s, r) => s + this.lineSubtotal(r), 0); },
        taxTotal() { return this.items.reduce((s, r) => s + (this.lineTotal(r) - this.lineSubtotal(r)), 0); },
        total() { return Math.max(0, this.subtotal() + this.taxTotal() - Number(this.discount || 0)); },
        money(v) { return '{{ current_tenant()->currency_symbol }}' + Number(v || 0).toFixed(2); },
    };
}
</script>
@endpush
