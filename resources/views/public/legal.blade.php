@extends('layouts.public')

@section('title', $page->meta_title ?? $page->title.' — '.platform_name())
@section('meta_description', $page->meta_description)

@section('content')
<section class="py-5" style="background:var(--bh-card-bg);border-bottom:1px solid var(--bh-border);">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0"><li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item active">{{ $page->title }}</li></ol>
        </nav>
        <h1 class="mb-0" style="font-size:clamp(1.8rem,4vw,2.5rem);">{{ $page->title }}</h1>
    </div>
</section>
<section class="section">
    <div class="container" style="max-width:860px;">
        <div class="card">
            <div class="card-body p-4 p-lg-5 cms-content">
                {!! $page->content !!}
            </div>
        </div>
        <div class="text-center mt-4 small text-muted">
            Questions? <a href="{{ route('contact') }}">Contact us</a>.
        </div>
    </div>
</section>
@endsection
