@extends('layouts.tenant')

@section('title', 'Products')
@section('heading', 'Products')

@section('content')
<x-page-header title="Products" :subtitle="'Manage your catalogue · '.$products->total().' products'">
    @permission('products.export')
        <a href="{{ route('tenant.products.export') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-download me-1"></i>Export</a>
    @endpermission
    @permission('products.create')
        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#importModal"><i class="bi bi-upload me-1"></i>Import CSV</button>
        <a href="{{ route('tenant.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add product</a>
    @endpermission
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, SKU or barcode">
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label d-block">Low stock only</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="low" value="1" id="lowStock" @checked(request('low'))>
                    <label class="form-check-label small" for="lowStock">Show low</label>
                </div>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
                <a href="{{ route('tenant.products.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($products->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Product</th><th>SKU</th><th>Category</th><th class="text-end">Cost</th>
                        <th class="text-end">Price</th><th class="text-center">Stock</th><th>Status</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="" width="38" height="38" class="rounded" style="object-fit:cover;">
                                @else
                                    <span class="stat-icon icon-primary" style="width:38px;height:38px;font-size:.9rem;"><i class="bi bi-box-seam"></i></span>
                                @endif
                                <div class="min-w-0">
                                    <div class="fw-semibold text-truncate">{{ $product->name }}</div>
                                    <div class="text-muted" style="font-size:.74rem;">{{ $product->brand?->name ?? 'No brand' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $product->sku }}</td>
                        <td class="small">{{ $product->category?->name ?? '—' }}</td>
                        <td class="text-end small">{{ format_money($product->purchase_price) }}</td>
                        <td class="text-end fw-semibold">{{ format_money($product->selling_price) }}</td>
                        <td class="text-center">
                            @if ($product->track_stock)
                                <span class="badge {{ (float) ($product->total_stock ?? 0) <= (float) $product->stock_alert_level ? 'badge-soft-danger' : 'badge-soft-success' }}">
                                    {{ (float) ($product->total_stock ?? 0) }} {{ $product->unit?->short_name }}
                                </span>
                            @else
                                <span class="badge badge-soft-secondary">Service</span>
                            @endif
                        </td>
                        <td><span class="badge badge-soft-{{ $product->status ? 'success' : 'secondary' }}">{{ $product->status ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                @permission('products.update')
                                    <a href="{{ route('tenant.products.edit', $product) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                @endpermission
                                @permission('products.delete')
                                    <form method="POST" action="{{ route('tenant.products.destroy', $product) }}" onsubmit="return confirm('Delete {{ addslashes($product->name) }}?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endpermission
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $products->links() }}</div>
    @else
        <x-empty icon="bi-box-seam" title="No products found" message="Add products to start selling, or import your catalogue from CSV.">
            @permission('products.create')
                <a href="{{ route('tenant.products.create') }}" class="btn btn-primary btn-sm">Add your first product</a>
            @endpermission
        </x-empty>
    @endif
</div>

@permission('products.create')
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('tenant.products.import') }}" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Import products</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="small text-muted">Upload a CSV file with columns: <code>name, sku, barcode, purchase_price, selling_price, stock_alert_level</code>. Existing SKUs are updated.</p>
                <input type="file" name="file" accept=".csv,text/csv" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary">Import</button>
            </div>
        </form>
    </div>
</div>
@endpermission
@endsection
