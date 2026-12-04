@extends('layouts.admin')

@section('title', 'Edit email template')
@section('heading', 'Edit email template')

@section('content')
<x-page-header :title="$template->name" :subtitle="'Key: ' . $template->key">
    <a href="{{ route('admin.email-templates.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ route('admin.email-templates.update', $template) }}">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Template</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $template->name) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" value="{{ old('subject', $template->subject) }}" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Body <span class="text-danger">*</span></label>
                        <textarea name="body" rows="16" class="form-control font-monospace" required>{{ old('body', $template->body) }}</textarea>
                        <div class="form-text">HTML is allowed. Placeholders are wrapped in double braces.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Status</div>
                <div class="card-body">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $template->is_active))>
                        <label class="form-check-label" for="is_active">
                            <span class="fw-semibold">Active</span>
                            <span class="d-block small text-muted">Send this template instead of the built-in default.</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Available placeholders</div>
                <div class="card-body small text-muted">
                    <code>@{{ name }}</code> recipient name<br>
                    <code>@{{ platform }}</code> platform name<br>
                    <code>@{{ business }}</code> workspace name<br>
                    <code>@{{ url }}</code> action link<br>
                    <code>@{{ amount }}</code> money amount<br>
                    <code>@{{ invoice }}</code> invoice number<br>
                    <code>@{{ days }}</code> days remaining<br>
                    <code>@{{ date }}</code> relevant date
                </div>
            </div>
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Save template</button>
                    <a href="{{ route('admin.email-templates.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
