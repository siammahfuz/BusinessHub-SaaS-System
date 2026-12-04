@extends('layouts.public')

@section('title', $post->meta_title ?? $post->title.' — '.platform_name())
@section('meta_description', $post->meta_description ?? $post->excerpt)

@section('content')
<section class="py-5" style="background:var(--bh-card-bg);border-bottom:1px solid var(--bh-border);">
    <div class="container" style="max-width:820px;">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width:240px;">{{ $post->title }}</li>
            </ol>
        </nav>
        <span class="badge badge-soft-primary mb-2">{{ $post->category ?? 'Insights' }}</span>
        <h1 class="mb-3" style="font-size:clamp(1.8rem,4vw,2.6rem);">{{ $post->title }}</h1>
        <div class="d-flex align-items-center gap-2 text-muted small">
            <x-avatar :name="$post->author?->name ?? 'Editor'" />
            <span>{{ $post->author?->name ?? 'BusinessHub team' }}</span>
            <span>&middot;</span>
            <span>{{ format_date($post->published_at) }}</span>
        </div>
    </div>
</section>
<section class="section">
    <div class="container" style="max-width:820px;">
        <div class="card">
            <div class="card-body p-4 p-lg-5 cms-content">
                {!! $post->body !!}
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="mb-1">Ready to put this into practice?</h5>
                    <div class="text-muted small">Start a free trial and run your business in one place.</div>
                </div>
                <a href="{{ route('register') }}" class="btn btn-primary">Start free trial</a>
            </div>
        </div>

        @if ($related->count())
            <h4 class="mt-5 mb-3">Related reading</h4>
            <div class="row g-3">
                @foreach ($related as $item)
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <span class="badge badge-soft-primary mb-2">{{ $item->category ?? 'Insights' }}</span>
                                <h6><a href="{{ route('blog.show', $item) }}" class="text-body">{{ $item->title }}</a></h6>
                                <div class="small text-muted">{{ format_date($item->published_at) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
