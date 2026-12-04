@extends('layouts.public')

@section('title', 'FAQ — '.platform_name())
@section('meta_description', 'Answers to common questions about BusinessHub, billing, security and features.')

@section('content')
<section class="hero py-5">
    <div class="container text-center">
        <div class="eyebrow">Help centre</div>
        <h1 class="mb-3">Frequently asked questions</h1>
        <p class="lead mx-auto">If you can't find what you need, our team is one message away.</p>
        <a href="{{ route('contact') }}" class="btn btn-outline-primary mt-2"><i class="bi bi-envelope me-1"></i>Ask a question</a>
    </div>
</section>

<section class="section pt-0">
    <div class="container" style="max-width:860px;">
        @php $categories = $faqs->groupBy(fn ($f) => $f->category ?: 'General'); @endphp
        @foreach ($categories as $category => $items)
            <h5 class="text-uppercase small text-muted fw-bold mt-4 mb-3">{{ $category }}</h5>
            <div class="accordion" id="faqCat{{ $loop->index }}">
                @foreach ($items as $i => $faq)
                    <div class="accordion-item border-0 mb-2 card">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }} bg-transparent shadow-none fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#f{{ $loop->parent->index }}-{{ $i }}">{{ $faq->question }}</button>
                        </h2>
                        <div id="f{{ $loop->parent->index }}-{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqCat{{ $loop->parent->index }}">
                            <div class="accordion-body text-muted pt-0">{{ $faq->answer }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <div class="cta-band text-center mt-5">
            <h3 class="fw-bold mb-2 position-relative">Still have questions?</h3>
            <p class="mb-3 position-relative" style="color:rgba(255,255,255,.82);">We usually respond within one business day.</p>
            <a href="{{ route('contact') }}" class="btn btn-light position-relative">Contact support</a>
        </div>
    </div>
</section>
@endsection
