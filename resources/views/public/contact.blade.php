@extends('layouts.public')

@section('title', 'Contact — '.platform_name())
@section('meta_description', 'Talk to the BusinessHub team about pricing, migration, partnerships or support.')

@section('content')
<section class="hero py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="eyebrow">Contact</div>
                <h1 class="mb-3">Let's talk about your business</h1>
                <p class="lead mb-4">Questions about plans, migration or whether BusinessHub fits your workflow? Send a message and a real person will reply.</p>
                <div class="d-flex gap-3 mb-3">
                    <span class="stat-icon icon-primary"><i class="bi bi-envelope"></i></span>
                    <div><div class="small-label">Email</div><a href="mailto:{{ \App\Models\SystemSetting::get('support_email', 'support@businesshub.test') }}" class="fw-semibold">{{ \App\Models\SystemSetting::get('support_email', 'support@businesshub.test') }}</a></div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <span class="stat-icon icon-info"><i class="bi bi-telephone"></i></span>
                    <div><div class="small-label">Phone</div><div class="fw-semibold">{{ \App\Models\SystemSetting::get('contact_phone', '+1 (555) 019-2830') }}</div></div>
                </div>
                <div class="d-flex gap-3">
                    <span class="stat-icon icon-success"><i class="bi bi-geo-alt"></i></span>
                    <div><div class="small-label">Office</div><div class="fw-semibold">{{ \App\Models\SystemSetting::get('contact_address', '120 Market Street, San Francisco') }}</div></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Send us a message</h5>
                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email address</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone <span class="text-muted">(optional)</span></label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message</label>
                                    <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                                </div>
                                <div class="col-12 d-flex justify-content-between align-items-center">
                                    <span class="small text-muted"><i class="bi bi-shield-check me-1"></i>We never share your details.</span>
                                    <button class="btn btn-primary px-4">Send message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
