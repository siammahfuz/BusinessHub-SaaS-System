@extends('layouts.admin')

@section('title', $announcement ? 'Edit announcement' : 'New announcement')
@section('heading', $announcement ? 'Edit announcement' : 'New announcement')

@section('content')
<x-page-header :title="$announcement ? 'Edit announcement' : 'New announcement'" subtitle="Write a message and choose who should see it">
    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
    @csrf
    @if ($announcement) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Content</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $announcement?->title) }}" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Body <span class="text-danger">*</span></label>
                        <textarea name="body" rows="10" class="form-control" required>{{ old('body', $announcement?->body) }}</textarea>
                        <div class="form-text">Plain text. Line breaks are preserved.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Settings</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Audience <span class="text-danger">*</span></label>
                        <select name="audience" class="form-select" required>
                            @foreach (['all' => 'Everyone', 'tenants' => 'Tenants only', 'platform' => 'Platform staff only'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('audience', $announcement?->audience ?? 'tenants') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published" @checked(old('is_published', $announcement?->is_published ?? false))>
                        <label class="form-check-label" for="is_published">
                            <span class="fw-semibold">Publish now</span>
                            <span class="d-block small text-muted">Unpublished announcements stay as drafts.</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $announcement ? 'Save announcement' : 'Create announcement' }}</button>
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
