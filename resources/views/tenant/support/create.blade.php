@extends('layouts.tenant')

@section('title', 'New support ticket')
@section('heading', 'New support ticket')

@section('content')
<x-page-header title="New support ticket" subtitle="Describe the issue and we'll respond as soon as possible">
    <a href="{{ route('tenant.support.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Ticket details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tenant.support.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ ucfirst(str_replace('_', ' ', $category)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Priority <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select" required>
                                @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subject <span class="text-danger">*</span></label>
                            <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" maxlength="190" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea name="message" rows="7" class="form-control" minlength="10" maxlength="5000" required placeholder="Include what happened, what you expected, and any relevant references.">{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-primary"><i class="bi bi-send me-1"></i>Submit ticket</button>
                        <a href="{{ route('tenant.support.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Before you submit</div>
            <div class="card-body small text-muted">
                <p>Search the help documentation and FAQ for common answers first.</p>
                <p>For billing issues, include your invoice number and payment reference.</p>
                <p class="mb-0">Urgent priority is reserved for outages or blocked sales. Abusing priority may slow response times.</p>
            </div>
            <div class="card-body border-top">
                <a href="{{ route('faq') }}" class="btn btn-outline-secondary btn-sm w-100" target="_blank"><i class="bi bi-question-circle me-1"></i>Browse FAQ</a>
            </div>
        </div>
    </div>
</div>
@endsection
