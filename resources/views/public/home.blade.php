@extends('layouts.public')

@section('title', \App\Models\SystemSetting::get('meta_title', platform_name().' — All-in-one business management platform'))
@section('meta_description', \App\Models\SystemSetting::get('meta_description'))

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-badge"><i class="bi bi-stars text-primary"></i> Trusted by {{ number_format(max($businessCount, 120)) }}+ growing businesses</span>
                <h1 class="mt-3 mb-3">Run your entire business from <span class="text-primary">one workspace.</span></h1>
                <p class="lead mb-4">Sales, inventory, purchasing, accounting, people and customers — connected by default. Replace spreadsheets and disconnected tools with one platform your whole team will actually use.</p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4"><i class="bi bi-rocket-takeoff me-2"></i>Start free trial</a>
                    <a href="{{ route('pricing') }}" class="btn btn-outline-primary btn-lg px-4">See pricing</a>
                </div>
                <div class="d-flex flex-wrap gap-4 small text-muted">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>14-day free trial</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>No credit card</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Cancel anytime</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-preview">
                    <div class="hero-preview-inner">
                        <div class="d-flex gap-2 mb-3">
                            <span class="preview-sidebar d-none d-sm-block" style="width:78px;">
                                <div class="preview-line" style="background:rgba(255,255,255,.5)"></div>
                                <div class="preview-line"></div>
                                <div class="preview-line short"></div>
                                <div class="preview-line"></div>
                            </span>
                            <div class="flex-grow-1">
                                <div class="row g-2 mb-2">
                                    <div class="col-4"><div class="preview-kpi"><div class="small-label">Revenue</div><div class="fw-bold">$48.2k</div><div class="small text-success">+12.4%</div></div></div>
                                    <div class="col-4"><div class="preview-kpi"><div class="small-label">Orders</div><div class="fw-bold">1,284</div><div class="small text-success">+8.1%</div></div></div>
                                    <div class="col-4"><div class="preview-kpi"><div class="small-label">Stock value</div><div class="fw-bold">$92.7k</div><div class="small text-muted">412 SKUs</div></div></div>
                                </div>
                                <div class="preview-kpi">
                                    <div class="d-flex justify-content-between align-items-center mb-2"><span class="small fw-semibold">Sales this month</span><span class="badge badge-soft-success">Live</span></div>
                                    <div class="d-flex align-items-end gap-1" style="height:90px;">
                                        @foreach ([38, 55, 42, 68, 74, 58, 88, 72, 95, 82, 100, 91] as $h)
                                            <div class="flex-fill rounded-top" style="height:{{ $h }}%;background:linear-gradient(180deg,rgba(79,70,229,.85),rgba(6,182,212,.55));"></div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small text-muted px-1">
                            <span><i class="bi bi-shield-check me-1"></i>Tenant-isolated &amp; audited</span>
                            <span>Updated just now</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4 border-bottom" style="background:var(--bh-card-bg);">
    <div class="container">
        <div class="row text-center g-4 py-2">
            @foreach ([['48k+', 'Invoices created'], ['12k+', 'Products managed'], ['99.9%', 'Uptime target'], ['24/7', 'Support coverage']] as [$value, $label])
                <div class="col-6 col-md-3">
                    <div class="fs-3 fw-bold">{{ $value }}</div>
                    <div class="text-muted small">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Everything in one place</div>
            <h2 class="section-title">The operating system for your business</h2>
            <p class="section-subtitle">Stop stitching together spreadsheets, chat messages and paper receipts. BusinessHub connects every part of your operation.</p>
        </div>
        <div class="row g-4">
            @foreach ([
                ['bi-basket-fill', 'primary', 'Point of Sale & Sales', 'Ring up sales in seconds, take partial payments, print professional invoices and track every customer due automatically.'],
                ['bi-boxes', 'info', 'Inventory & Warehouses', 'Multi-warehouse stock, transfers, movement history, low-stock alerts and average costing that stays accurate.'],
                ['bi-bag-check-fill', 'success', 'Purchases & Suppliers', 'Record supplier bills, partial payments, returns and keep payable balances under control.'],
                ['bi-graph-up-arrow', 'warning', 'Finance & Accounting', 'Cash registers, expenses, profit and loss, cash flow and customer dues — without an accountant on speed dial.'],
                ['bi-people-fill', 'primary', 'Customers & CRM', 'Profiles, purchase history, credit limits and outstanding balances in one clean view.'],
                ['bi-person-badge-fill', 'info', 'Team & Permissions', 'Invite employees with precise roles. Everyone sees exactly what they need and nothing else.'],
            ] as [$icon, $color, $title, $text])
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card">
                        <div class="card-body">
                            <span class="feature-icon icon-{{ $color }}"><i class="bi {{ $icon }}"></i></span>
                            <h5>{{ $title }}</h5>
                            <p class="text-muted mb-0">{{ $text }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('features') }}" class="btn btn-outline-primary">Explore all features <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

<section class="section" style="background:var(--bh-card-bg);">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="eyebrow">Built for real work</div>
                <h2 class="section-title">From first sale to month-end close</h2>
                <p class="text-muted">Every workflow is designed around how businesses actually operate — not how enterprise software thinks they should.</p>
                <div class="d-flex gap-3 mt-4">
                    <div class="flex-shrink-0"><span class="icon-primary stat-icon"><i class="bi bi-1-circle-fill"></i></span></div>
                    <div><h6 class="mb-1">Sell</h6><p class="text-muted small mb-3">POS, invoices, partial payments and returns that update stock and cash instantly.</p></div>
                </div>
                <div class="d-flex gap-3">
                    <div class="flex-shrink-0"><span class="icon-info stat-icon"><i class="bi bi-2-circle-fill"></i></span></div>
                    <div><h6 class="mb-1">Stock</h6><p class="text-muted small mb-3">Purchase, transfer and count inventory with a full audit trail behind every unit.</p></div>
                </div>
                <div class="d-flex gap-3">
                    <div class="flex-shrink-0"><span class="icon-success stat-icon"><i class="bi bi-3-circle-fill"></i></span></div>
                    <div><h6 class="mb-1">Understand</h6><p class="text-muted small mb-0">Profit, cash flow and dues calculated automatically so decisions are never guesswork.</p></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-receipt me-2"></i>Profit &amp; Loss — This month</span>
                        <span class="badge badge-soft-success">+18.2%</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-6 col-md-3"><div class="small-label">Revenue</div><div class="fw-bold fs-5">$48,240</div></div>
                            <div class="col-6 col-md-3"><div class="small-label">COGS</div><div class="fw-bold fs-5">$21,180</div></div>
                            <div class="col-6 col-md-3"><div class="small-label">Expenses</div><div class="fw-bold fs-5">$9,420</div></div>
                            <div class="col-6 col-md-3"><div class="small-label">Net profit</div><div class="fw-bold fs-5 text-success">$17,640</div></div>
                        </div>
                        <div class="chart-wrap" style="height:180px;"><canvas id="homeChart"></canvas></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Loved by teams</div>
            <h2 class="section-title">Businesses grow on BusinessHub</h2>
        </div>
        <div class="row g-4">
            @forelse ($testimonials as $testimonial)
                <div class="col-md-6 col-lg-4">
                    <div class="card testimonial-card">
                        <div class="card-body">
                            <div class="testimonial-stars mb-2">@for ($i = 0; $i < $testimonial->rating; $i++)<i class="bi bi-star-fill"></i>@endfor</div>
                            <p class="mb-3">“{{ $testimonial->content }}”</p>
                            <div class="d-flex align-items-center gap-2">
                                <x-avatar :name="$testimonial->name" />
                                <div><div class="fw-semibold small">{{ $testimonial->name }}</div><div class="text-muted" style="font-size:.76rem;">{{ $testimonial->role }}@if($testimonial->company), {{ $testimonial->company }}@endif</div></div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><p class="text-center text-muted">Testimonials coming soon.</p></div>
            @endforelse
        </div>
    </div>
</section>

<section class="section" style="background:var(--bh-card-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Simple pricing</div>
            <h2 class="section-title">Plans that grow with you</h2>
            <p class="section-subtitle">Start free. Upgrade when you are ready. Every paid plan includes a free trial.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach ($plans->take(4) as $plan)
                <div class="col-md-6 col-lg-3">
                    <div class="card pricing-card {{ $plan->is_popular ? 'popular' : '' }}">
                        @if ($plan->is_popular)<span class="popular-badge">Most popular</span>@endif
                        <div class="card-body p-4">
                            <h5>{{ $plan->name }}</h5>
                            <div class="d-flex align-items-end gap-1 my-2">
                                <span class="price-amount">${{ number_format($plan->monthly_price, 0) }}</span>
                                <span class="price-period mb-2">/month</span>
                            </div>
                            <p class="text-muted small">{{ $plan->description }}</p>
                            <a href="{{ route('register', ['plan' => $plan->id]) }}" class="btn {{ $plan->is_popular ? 'btn-primary' : 'btn-outline-primary' }} w-100 mb-3">Start free trial</a>
                            <ul class="pricing-features mb-0">
                                @foreach (array_slice($plan->featureList(), 0, 5) as $feature)
                                    <li><i class="bi bi-check-circle-fill"></i> {{ $feature }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4"><a href="{{ route('pricing') }}" class="btn btn-link">Compare all plans <i class="bi bi-arrow-right"></i></a></div>
    </div>
</section>

@if ($posts->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div><div class="eyebrow">Resources</div><h2 class="section-title mb-0">Practical advice for business owners</h2></div>
            <a href="{{ route('blog.index') }}" class="btn btn-outline-primary d-none d-md-inline-flex">All articles</a>
        </div>
        <div class="row g-4">
            @foreach ($posts as $post)
                <div class="col-md-4">
                    <article class="card h-100 hover-lift">
                        <div class="card-body">
                            <span class="badge badge-soft-primary mb-2">{{ $post->category ?? 'Insights' }}</span>
                            <h5><a href="{{ route('blog.show', $post) }}" class="text-body">{{ $post->title }}</a></h5>
                            <p class="text-muted small">{{ Str::limit($post->excerpt, 110) }}</p>
                            <a href="{{ route('blog.show', $post) }}" class="small fw-semibold">Read article <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section" style="background:var(--bh-card-bg);">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="eyebrow">Questions</div>
                <h2 class="section-title">Frequently asked</h2>
                <p class="text-muted">Everything you need to know before starting. Still curious? <a href="{{ route('contact') }}">Talk to us</a>.</p>
            </div>
            <div class="col-lg-7">
                <div class="accordion" id="faqAccordion">
                    @foreach ($faqs as $i => $faq)
                        <div class="accordion-item border-0 mb-2" style="background:var(--bh-body-bg);border-radius:12px;">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }} bg-transparent shadow-none fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">
                                    {{ $faq->question }}
                                </button>
                            </h2>
                            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted pt-0">{{ $faq->answer }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="cta-band text-center">
            <h2 class="fw-bold mb-3 position-relative" style="font-size:clamp(1.8rem,4vw,2.6rem);">Ready to run a calmer business?</h2>
            <p class="mb-4 mx-auto position-relative" style="max-width:560px;color:rgba(255,255,255,.82);">Start your free trial today. Set up your workspace in minutes and bring every part of your business into one place.</p>
            <div class="d-flex justify-content-center flex-wrap gap-2 position-relative">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-bold">Start free trial</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4">Talk to sales</a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('homeChart');
    if (el && window.Chart) {
        new Chart(el, {
            type: 'line',
            data: {
                labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                datasets: [
                    { label: 'Revenue', data: [26,31,29,36,41,38,45,43,49,46,52,58], borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,.12)', fill: true, tension: .4, borderWidth: 2, pointRadius: 0 },
                    { label: 'Expenses', data: [18,20,19,22,24,23,26,25,27,26,28,30], borderColor: '#06b6d4', borderDash: [5,5], tension: .4, borderWidth: 2, pointRadius: 0 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { grid: { color: 'rgba(148,163,184,.12)' }, ticks: { callback: v => '$' + v + 'k' } } } }
        });
    }
});
</script>
@endpush
