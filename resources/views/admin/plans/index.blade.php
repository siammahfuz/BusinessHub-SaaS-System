@extends('layouts.admin')

@section('title', 'Plans')
@section('heading', 'Subscription plans')

@section('content')
<x-page-header title="Subscription plans" subtitle="Pricing, limits and features available to tenants">
    <a href="{{ route('admin.plans.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New plan</a>
</x-page-header>

<div class="row g-3">
    @forelse ($plans as $plan)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 {{ $plan->is_popular ? 'border-primary' : '' }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h2 class="h5 fw-bold mb-1">{{ $plan->name }}</h2>
                            <div class="text-muted small">{{ $plan->slug }}</div>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-1">
                            @if ($plan->is_popular)<span class="badge badge-soft-primary">Popular</span>@endif
                            <span class="badge badge-soft-{{ $plan->is_active ? 'success' : 'secondary' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <span class="h4 fw-bold">{{ format_money($plan->monthly_price) }}</span><span class="text-muted small">/mo</span>
                        <span class="text-muted small ms-2">· {{ format_money($plan->yearly_price) }}/yr</span>
                    </div>
                    <div class="row g-2 small mb-3">
                        <div class="col-6"><span class="text-muted">Employees</span><div class="fw-semibold">{{ $plan->max_employees ?? '∞' }}</div></div>
                        <div class="col-6"><span class="text-muted">Products</span><div class="fw-semibold">{{ $plan->max_products ? number_format($plan->max_products) : '∞' }}</div></div>
                        <div class="col-6"><span class="text-muted">Customers</span><div class="fw-semibold">{{ $plan->max_customers ? number_format($plan->max_customers) : '∞' }}</div></div>
                        <div class="col-6"><span class="text-muted">Warehouses</span><div class="fw-semibold">{{ $plan->max_warehouses ?? '∞' }}</div></div>
                        <div class="col-6"><span class="text-muted">Storage</span><div class="fw-semibold">{{ $plan->storage_limit_mb ? $plan->storage_limit_mb.' MB' : '∞' }}</div></div>
                        <div class="col-6"><span class="text-muted">Trial</span><div class="fw-semibold">{{ $plan->trial_days }} days</div></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small text-muted border-top pt-2">
                        <span>{{ $plan->active_count }} active subscriptions</span>
                        <span class="text-capitalize">{{ $plan->support_level }} support</span>
                    </div>
                </div>
                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-sm btn-outline-primary flex-fill"><i class="bi bi-pencil me-1"></i>Edit</a>
                    <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" onsubmit="return confirm('Delete this plan? Plans with subscriptions cannot be deleted.');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><x-empty icon="bi-layers" title="No plans yet" message="Create your first subscription plan." /></div></div>
    @endforelse
</div>
@endsection
