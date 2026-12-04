@extends('layouts.admin')

@section('title', 'Coupons')
@section('heading', 'Coupons')

@section('content')
<x-page-header title="Coupons" subtitle="Discount codes for subscription checkouts">
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New coupon</a>
</x-page-header>

<div class="card">
    @if ($coupons->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Code</th><th>Name</th><th>Discount</th><th class="text-end">Used</th><th>Valid window</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($coupons as $coupon)
                    <tr>
                        <td class="fw-semibold">{{ $coupon->code }}</td>
                        <td class="small">{{ $coupon->name ?? '—' }}</td>
                        <td class="small">{{ $coupon->type === 'percentage' ? (float) $coupon->value.'%' : format_money($coupon->value) }}</td>
                        <td class="text-end">{{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}</td>
                        <td class="small text-muted">
                            {{ $coupon->valid_from ? format_date($coupon->valid_from) : 'Anytime' }}
                            –
                            {{ $coupon->valid_until ? format_date($coupon->valid_until) : 'No expiry' }}
                        </td>
                        <td><span class="badge badge-soft-{{ $coupon->isValid() ? 'success' : 'secondary' }}">{{ $coupon->isValid() ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('Delete this coupon? Used coupons cannot be deleted.');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $coupons->links() }}</div>
    @else
        <x-empty icon="bi-ticket-perforated" title="No coupons yet" message="Create a coupon to offer discounts on subscriptions.">
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm">New coupon</a>
        </x-empty>
    @endif
</div>
@endsection
