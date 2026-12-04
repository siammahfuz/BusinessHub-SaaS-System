@extends('layouts.public')

@section('title', 'Blog — '.platform_name())
@section('meta_description', 'Practical advice on inventory, finance, operations and growing a small business.')

@section('content')
<section class="hero py-5">
    <div class="container">
        <div class="eyebrow">Resources</div>
        <h1 class="mb-3">Practical advice for business owners</h1>
        <p class="lead">No fluff. Just habits, systems and ideas you can apply this week.</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        @if ($posts->count())
            <div class="row g-4">
                @foreach ($posts as $post)
                    <div class="col-md-6 col-lg-4">
                        <article class="card h-100 hover-lift">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge badge-soft-primary">{{ $post->category ?? 'Insights' }}</span>
                                    <span class="small text-muted">{{ format_date($post->published_at) }}</span>
                                </div>
                                <h5><a href="{{ route('blog.show', $post) }}" class="text-body">{{ $post->title }}</a></h5>
                                <p class="text-muted small flex-grow-1">{{ Str::limit($post->excerpt, 130) }}</p>
                                <a href="{{ route('blog.show', $post) }}" class="small fw-semibold">Read article <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $posts->links() }}</div>
        @else
            <x-empty icon="bi-journal-richtext" title="No articles yet" message="We are writing our first posts. Check back soon." />
        @endif
    </div>
</section>
@endsection
