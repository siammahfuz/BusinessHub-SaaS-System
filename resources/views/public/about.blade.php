@extends('layouts.public')

@section('title', $page?->meta_title ?? 'About — '.platform_name())
@section('meta_description', $page?->meta_description)

@section('content')
<section class="hero py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="eyebrow">About us</div>
                <h1 class="mb-3">{{ $page?->title ?? 'About '.platform_name() }}</h1>
                <p class="lead">We build practical software that helps small and medium businesses run smoother, sell more and sleep better.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Join us</a>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body p-4 p-lg-5 cms-content">
                        @if ($page)
                            {!! $page->content !!}
                        @else
                            <p class="lead">We started {{ platform_name() }} because too many great businesses were being held back by spreadsheets, disconnected tools and paperwork.</p>
                            <h2>Our mission</h2>
                            <p>Give every business the same calibre of operational software that large enterprises take for granted. No consultants. No six-month rollout.</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>What we believe</h5>
                        @foreach ([
                            ['bi-bullseye', 'Clarity beats complexity', 'Software should make the next right action obvious.'],
                            ['bi-shield-check', 'Your data is yours', 'Export anything, any time, without asking permission.'],
                            ['bi-lock', 'Security is a feature', 'Tenant isolation and audit trails are built in.'],
                            ['bi-chat-heart', 'Support should be human', 'Real people, quick answers, no ticket ping-pong.'],
                        ] as [$icon, $title, $text])
                            <div class="d-flex gap-3 {{ ! $loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                                <span class="stat-icon icon-primary flex-shrink-0"><i class="bi {{ $icon }}"></i></span>
                                <div><div class="fw-semibold">{{ $title }}</div><div class="text-muted small">{{ $text }}</div></div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h5>Talk to a human</h5>
                        <p class="text-muted small">Questions about fit, migration or pricing? We reply quickly.</p>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary w-100">Contact us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
