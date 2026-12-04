@extends('layouts.tenant')

@section('title', $expense ? 'Edit expense' : 'New expense')
@section('heading', $expense ? 'Edit expense' : 'New expense')

@section('content')
<x-page-header :title="$expense ? 'Edit expense' : 'New expense'" :subtitle="$expense ? $expense->reference_no : 'Record an operating cost'">
    <a href="{{ route('tenant.expenses.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $expense ? route('tenant.expenses.update', $expense) : route('tenant.expenses.store') }}">
    @csrf
    @if ($expense) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Expense details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="expense_category_id" class="form-select">
                                <option value="">Uncategorized</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('expense_category_id', $expense?->expense_category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Warehouse</label>
                            <select name="warehouse_id" class="form-select">
                                <option value="">All / none</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" @selected(old('warehouse_id', $expense?->warehouse_id) == $warehouse->id)>{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="expense_date" value="{{ old('expense_date', $expense?->expense_date?->toDateString() ?? now()->toDateString()) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount', $expense?->amount) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment method <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                @foreach (['cash' => 'Cash', 'card' => 'Card', 'bank' => 'Bank transfer', 'mobile' => 'Mobile money', 'other' => 'Other'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('payment_method', $expense?->payment_method ?? 'cash') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Note</label>
                            <textarea name="note" rows="3" class="form-control">{{ old('note', $expense?->note) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Save</div>
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary">{{ $expense ? 'Save changes' : 'Record expense' }}</button>
                    <a href="{{ route('tenant.expenses.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
