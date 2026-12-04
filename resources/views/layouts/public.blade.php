<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', platform_name().' — All-in-one business management')</title>
    <meta name="description" content="@yield('meta_description', 'Manage sales, purchases, inventory, customers, employees and finances from one secure multi-tenant platform. Start your free trial today.')">
    <meta property="og:title" content="@yield('title', platform_name())">
    <meta property="og:description" content="@yield('meta_description', 'The all-in-one business management platform.')">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('bh-theme') || 'light');</script>
    @stack('head')
</head>
<body>
    <nav class="navbar navbar-expand-lg public-nav py-2">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-box-seam-fill"></i></span>
                {{ platform_name() }}
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav mx-auto gap-lg-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('features') ? 'active' : '' }}" href="{{ route('features') }}">Features</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('solutions') ? 'active' : '' }}" href="{{ route('solutions') }}">Solutions</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pricing') ? 'active' : '' }}" href="{{ route('pricing') }}">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <button class="topbar-icon-btn" type="button" onclick="toggleTheme()" title="Toggle theme"><i class="bi bi-moon-stars"></i></button>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-grid me-1"></i> Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-muted fw-semibold btn-sm">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3">Start free trial</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="public-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a class="navbar-brand text-white d-flex align-items-center gap-2 mb-3" href="{{ route('home') }}">
                        <span class="brand-mark"><i class="bi bi-box-seam-fill"></i></span>
                        <span class="fs-5 fw-bold">{{ platform_name() }}</span>
                    </a>
                    <p class="small pe-lg-5">{{ \App\Models\SystemSetting::get('footer_about', 'The all-in-one business management platform for modern businesses.') }}</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ \App\Models\SystemSetting::get('facebook_url', '#') }}" class="topbar-icon-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="{{ \App\Models\SystemSetting::get('twitter_url', '#') }}" class="topbar-icon-btn" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="{{ \App\Models\SystemSetting::get('linkedin_url', '#') }}" class="topbar-icon-btn" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="{{ \App\Models\SystemSetting::get('instagram_url', '#') }}" class="topbar-icon-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Product</h6>
                    <a href="{{ route('features') }}">Features</a>
                    <a href="{{ route('solutions') }}">Solutions</a>
                    <a href="{{ route('pricing') }}">Pricing</a>
                    <a href="{{ route('blog.index') }}">Blog</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Company</h6>
                    <a href="{{ route('about') }}">About</a>
                    <a href="{{ route('contact') }}">Contact</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                    <a href="{{ route('register') }}">Start trial</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Legal</h6>
                    <a href="{{ route('terms') }}">Terms</a>
                    <a href="{{ route('privacy') }}">Privacy</a>
                    <a href="{{ route('refund.policy') }}">Refund policy</a>
                    <a href="{{ route('cookie.policy') }}">Cookies</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Support</h6>
                    <a href="mailto:{{ \App\Models\SystemSetting::get('support_email', 'support@businesshub.test') }}">Email support</a>
                    <a href="{{ route('contact') }}">Send a message</a>
                    <a href="{{ route('login') }}">Customer login</a>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
                <span>&copy; {{ date('Y') }} {{ platform_name() }}. All rights reserved.</span>
                <span>Built for businesses that mean business.</span>
            </div>
        </div>
    </footer>

    <script>
        function toggleTheme() {
            const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('bh-theme', next);
        }
    </script>
    @stack('scripts')
</body>
</html>
