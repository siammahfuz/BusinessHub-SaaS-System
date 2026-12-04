@extends('layouts.admin')

@php
    $meta = [
        'pages' => ['title' => 'Page', 'icon' => 'bi-file-earmark-text'],
        'posts' => ['title' => 'Blog post', 'icon' => 'bi-journal-richtext'],
        'faqs' => ['title' => 'FAQ', 'icon' => 'bi-question-circle'],
        'testimonials' => ['title' => 'Testimonial', 'icon' => 'bi-chat-quote'],
    ][$type];
    $heading = ($item ? 'Edit ' : 'New ') . strtolower($meta['title']);
@endphp

@section('title', ucfirst($heading))
@section('heading', ucfirst($heading))

@section('content')
<x-page-header :title="ucfirst($heading)" :subtitle="'Content shown on the public marketing site'">
    <a href="{{ route('admin.content.index', $type) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<form method="POST" action="{{ $item ? route('admin.content.update', ['type' => $type, 'id' => $item->id]) : route('admin.content.store', $type) }}">
    @csrf
    @if ($item) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">{{ $meta['title'] }} content</div>
                <div class="card-body">
                    @if ($type === 'pages')
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" value="{{ old('title', $item?->title) }}" class="form-control" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Slug <span class="text-danger">*</span></label>
                                <input type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="form-control" required placeholder="about">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Content <span class="text-danger">*</span></label>
                                <textarea name="content" rows="14" class="form-control font-monospace" required>{{ old('content', $item?->content) }}</textarea>
                                <div class="form-text">HTML is allowed. This content renders inside the public page layout.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta title</label>
                                <input type="text" name="meta_title" value="{{ old('meta_title', $item?->meta_title) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta description</label>
                                <input type="text" name="meta_description" value="{{ old('meta_description', $item?->meta_description) }}" class="form-control">
                            </div>
                        </div>
                    @elseif ($type === 'posts')
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" value="{{ old('title', $item?->title) }}" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Category</label>
                                <input type="text" name="category" value="{{ old('category', $item?->category) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Slug</label>
                                <input type="text" name="slug" value="{{ old('slug', $item?->slug) }}" class="form-control" placeholder="auto-generated from title">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Published at</label>
                                <input type="datetime-local" name="published_at" value="{{ old('published_at', $item?->published_at?->format('Y-m-d\TH:i')) }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Excerpt</label>
                                <textarea name="excerpt" rows="2" class="form-control">{{ old('excerpt', $item?->excerpt) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Body <span class="text-danger">*</span></label>
                                <textarea name="body" rows="14" class="form-control font-monospace" required>{{ old('body', $item?->body) }}</textarea>
                                <div class="form-text">HTML is allowed.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta title</label>
                                <input type="text" name="meta_title" value="{{ old('meta_title', $item?->meta_title) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta description</label>
                                <input type="text" name="meta_description" value="{{ old('meta_description', $item?->meta_description) }}" class="form-control">
                            </div>
                        </div>
                    @elseif ($type === 'faqs')
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Question <span class="text-danger">*</span></label>
                                <input type="text" name="question" value="{{ old('question', $item?->question) }}" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Answer <span class="text-danger">*</span></label>
                                <textarea name="answer" rows="7" class="form-control" required>{{ old('answer', $item?->answer) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category</label>
                                <input type="text" name="category" value="{{ old('category', $item?->category) }}" class="form-control" placeholder="General">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sort order</label>
                                <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $item?->sort_order ?? 0) }}" class="form-control">
                            </div>
                        </div>
                    @else
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $item?->name) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <input type="text" name="role" value="{{ old('role', $item?->role) }}" class="form-control" placeholder="Owner">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Company</label>
                                <input type="text" name="company" value="{{ old('company', $item?->company) }}" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" @selected((int) old('rating', $item?->rating ?? 5) === $i)>{{ $i }} star{{ $i === 1 ? '' : 's' }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Sort order</label>
                                <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $item?->sort_order ?? 0) }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Content <span class="text-danger">*</span></label>
                                <textarea name="content" rows="5" class="form-control" required>{{ old('content', $item?->content) }}</textarea>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Publishing</div>
                <div class="card-body">
                    @if ($type === 'posts')
                        <div class="mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="draft" @selected(old('status', $item?->status ?? 'draft') === 'draft')>Draft</option>
                                <option value="published" @selected(old('status', $item?->status) === 'published')>Published</option>
                            </select>
                        </div>
                    @else
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published" @checked(old('is_published', $item?->is_published ?? true))>
                            <label class="form-check-label" for="is_published">
                                <span class="fw-semibold">Published</span>
                                <span class="d-block small text-muted">Visible on the public site.</span>
                            </label>
                        </div>
                        @if ($type === 'pages')
                            <hr>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="show_in_footer" value="1" id="show_in_footer" @checked(old('show_in_footer', $item?->show_in_footer ?? true))>
                                <label class="form-check-label" for="show_in_footer">
                                    <span class="fw-semibold">Show in footer</span>
                                    <span class="d-block small text-muted">Link this page in the site footer.</span>
                                </label>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $item ? 'Save changes' : 'Create ' . strtolower($meta['title']) }}</button>
                    <a href="{{ route('admin.content.index', $type) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
