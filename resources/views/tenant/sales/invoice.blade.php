<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $sale->invoice_no }} — {{ $tenant->name }}</title>
    @vite(['resources/css/app.css'])
    <style>
        body { background: #f3f4f6; }
        .invoice-sheet { max-width: 820px; margin: 2rem auto; background: #fff; padding: 2.5rem; border-radius: 12px; box-shadow: 0 18px 50px -30px rgba(16,24,40,.4); }
        @media print {
            body { background: #fff; }
            .invoice-sheet { box-shadow: none; margin: 0; max-width: none; border-radius: 0; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="no-print container pt-3 d-flex justify-content-between">
    <a href="{{ route('tenant.sales.show', $sale) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to sale</a>
    <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print invoice</button>
</div>

<div class="invoice-sheet">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                @if ($tenant->logo)
                    <img src="{{ asset('storage/'.$tenant->logo) }}" alt="" style="width:44px;height:44px;border-radius:10px;object-fit:cover;">
                @endif
                <div class="fs-4 fw-bold">{{ $tenant->name }}</div>
            </div>
            <div class="text-muted small">{{ $tenant->address }}</div>
            <div class="text-muted small">{{ $tenant->phone }} @if ($tenant->email) · {{ $tenant->email }} @endif</div>
        </div>
        <div class="text-end">
            <div class="fs-3 fw-bold text-uppercase text-primary">Invoice</div>
            <div class="fw-semibold">{{ $sale->invoice_no }}</div>
            <div class="text-muted small">Date: {{ format_date($sale->sale_date) }}</div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Billed to</div>
            <div class="fw-semibold">{{ $sale->customer?->name ?? 'Walk-in customer' }}</div>
            @if ($sale->customer)
                <div class="small text-muted">{{ $sale->customer->address }}</div>
                <div class="small text-muted">{{ $sale->customer->phone }}</div>
                <div class="small text-muted">{{ $sale->customer->email }}</div>
            @endif
        </div>
        <div class="col-6 text-end">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Details</div>
            <div class="small">Warehouse: {{ $sale->warehouse?->name ?? '—' }}</div>
            <div class="small">Cashier: {{ $sale->user?->name ?? '—' }}</div>
            <div class="small">Status: {{ $sale->paymentLabel() }}</div>
        </div>
    </div>

    <table class="table align-middle">
        <thead class="table-light"><tr><th>Item</th><th class="text-end">Qty</th><th class="text-end">Price</th><th class="text-end">Discount</th><th class="text-end">Tax</th><th class="text-end">Total</th></tr></thead>
        <tbody>
        @foreach ($sale->items as $item)
            <tr>
                <td>
                    <div class="fw-semibold">{{ $item->product_name }}</div>
                    <div class="text-muted small">{{ $item->product?->sku }}</div>
                </td>
                <td class="text-end">{{ (float) $item->quantity }}</td>
                <td class="text-end">{{ format_money($item->unit_price) }}</td>
                <td class="text-end">{{ format_money($item->discount) }}</td>
                <td class="text-end">{{ format_money($item->tax_amount) }}</td>
                <td class="text-end fw-semibold">{{ format_money($item->total) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="row justify-content-end">
        <div class="col-md-6">
            <div class="d-flex justify-content-between py-1"><span class="text-muted">Subtotal</span><span>{{ format_money($sale->subtotal) }}</span></div>
            <div class="d-flex justify-content-between py-1"><span class="text-muted">Discount</span><span>-{{ format_money($sale->discount) }}</span></div>
            <div class="d-flex justify-content-between py-1"><span class="text-muted">Tax</span><span>{{ format_money($sale->tax) }}</span></div>
            <div class="d-flex justify-content-between py-2 border-top"><span class="fw-bold">Total</span><span class="fw-bold">{{ format_money($sale->total) }}</span></div>
            <div class="d-flex justify-content-between py-1"><span class="text-muted">Paid</span><span class="text-success">{{ format_money($sale->paid) }}</span></div>
            <div class="d-flex justify-content-between py-2 border-top"><span class="fw-bold">Balance due</span><span class="fw-bold">{{ format_money($sale->due) }}</span></div>
        </div>
    </div>

    @if ($sale->note)
        <div class="mt-4 p-3 bg-light rounded small">{{ $sale->note }}</div>
    @endif

    <div class="text-center text-muted small mt-5 pt-3 border-top">
        {{ current_tenant()->setting('invoice_footer', 'Thank you for your business.') }}
    </div>
</div>
</body>
</html>
