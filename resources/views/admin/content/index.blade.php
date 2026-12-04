@extends('layouts.admin')

@php
    $meta = [
        'pages' => ['title' => 'Pages', 'singular' => 'page', 'icon' => 'bi-file-earmark-text'],
        'posts' => ['title' => 'Blog posts', 'singular' => 'post', 'icon' => 'bi-journal-richtext'],
        'faqs' => ['title' => 'FAQs', 'singular' => 'FAQ', 'icon' => 'bi-question-circle'],
        'testimonials' => ['title' => 'Testimonials', 'singular' => 'testimonial', 'icon' => 'bi-chat-quote'],
    ][$type];
@endphp

@section('title', $meta['title'])
@section('heading', $meta['title'])

@section('content')
<x-page-header :title="$meta['title']" :subtitle="'Manage ' . $meta['title'] . ' shown on the marketing site'">
    <a href="{{ route('admin.content.create', $type) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New {{ $meta['singular'] }}</a>
</x-page-header>

<div class="card">
    @if ($items->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                @switch($type)
                    @case('pages')
                        <tr><th>Title</th><th>Slug</th><th>Footer</th><th>Status</th><th>Updated</th><th class="text-end">Actions</th></tr>
                        @break
                    @case('posts')
                        <tr><th>Title</th><th>Category</th><th>Author</th><th>Published</th><th>Status</th><th class="text-end">Actions</th></tr>
                        @break
                    @case('faqs')
                        <tr><th>Question</th><th>Category</th><th class="text-center">Order</th><th>Status</th><th class="text-end">Actions</th></tr>
                        @break
                    @case('testimonials')
                        <tr><th>Name</th><th>Company</th><th>Rating</th><th class="text-center">Order</th><th>Status</th><th class="text-end">Actions</th></tr>
                        @break
                @endswitch
                </thead>
                <tbody>
                @foreach ($items as $item)
                    <tr>
                        @switch($type)
                            @case('pages')
                                <td>
                                    <div class="fw-semibold">{{ $item->title }}</div>
                                    <div class="text-muted small text-truncate" style="max-width:360px;">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 80) }}</div>
                                </td>
                                <td class="small text-muted">/{{ $item->slug }}</td>
                                <td><span class="badge badge-soft-{{ $item->show_in_footer ? 'primary' : 'secondary' }}">{{ $item->show_in_footer ? 'Yes' : 'No' }}</span></td>
                                <td><span class="badge badge-soft-{{ $item->is_published ? 'success' : 'secondary' }}">{{ $item->is_published ? 'Published' : 'Draft' }}</span></td>
                                <td class="small text-muted">{{ format_date($item->updated_at) }}</td>
                                @break
                            @case('posts')
                                <td>
                                    <div class="fw-semibold">{{ $item->title }}</div>
                                    <div class="text-muted small text-truncate" style="max-width:360px;">{{ $item->excerpt }}</div>
                                </td>
                                <td class="small">{{ $item->category ?? '—' }}</td>
                                <td class="small">{{ $item->author?->name ?? '—' }}</td>
                                <td class="small text-muted">{{ format_date($item->published_at) }}</td>
                                <td><span class="badge badge-soft-{{ $item->status === 'published' ? 'success' : 'warning' }}">{{ ucfirst($item->status) }}</span></td>
                                @break
                            @case('faqs')
                                <td>
                                    <div class="fw-semibold">{{ $item->question }}</div>
                                    <div class="text-muted small text-truncate" style="max-width:420px;">{{ \Illuminate\Support\Str::limit($item->answer, 90) }}</div>
                                </td>
                                <td class="small">{{ $item->category ?? '—' }}</td>
                                <td class="text-center">{{ $item->sort_order }}</td>
                                <td><span class="badge badge-soft-{{ $item->is_published ? 'success' : 'secondary' }}">{{ $item->is_published ? 'Published' : 'Draft' }}</span></td>
                                @break
                            @case('testimonials')
                                <td>
                                    <div class="fw-semibold">{{ $item->name }}</div>
                                    <div class="text-muted small">{{ $item->role ?? '—' }}</div>
                                </td>
                                <td class="small">{{ $item->company ?? '—' }}</td>
                                <td>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $item->rating ? '-fill' : '' }} text-warning" style="font-size:.8rem;"></i>
                                    @endfor
                                </td>
                                <td class="text-center">{{ $item->sort_order }}</td>
                                <td><span class="badge badge-soft-{{ $item->is_published ? 'success' : 'secondary' }}">{{ $item->is_published ? 'Published' : 'Draft' }}</span></td>
                                @break
                        @endswitch
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.content.edit', ['type' => $type, 'id' => $item->id]) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.content.destroy', ['type' => $type, 'id' => $item->id]) }}" onsubmit="return confirm('Delete this {{ $meta['singular'] }}?');">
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
        <div class="card-body border-top">{{ $items->links() }}</div>
    @else
        <x-empty :icon="$meta['icon']" :title="'No ' . $meta['title'] . ' yet'" :message="'Create your first ' . $meta['singular'] . ' to show it on the marketing site.'">
            <a href="{{ route('admin.content.create', $type) }}" class="btn btn-primary btn-sm">New {{ $meta['singular'] }}</a>
        </x-empty>
    @endif
</div>
@endsection
