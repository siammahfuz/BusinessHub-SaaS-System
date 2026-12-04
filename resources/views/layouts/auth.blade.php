<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account') — {{ platform_name() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('bh-theme') || 'light');</script>
</head>
<body>
    <div class="auth-layout">
        <aside class="auth-aside">
            <a href="{{ route('home') }}" class="navbar-brand text-white d-flex align-items-center gap-2 position-relative" style="z-index:1;">
                <span class="brand-mark"><i class="bi bi-box-seam-fill"></i></span>
                <span class="fs-5 fw-bold">{{ platform_name() }}</span>
            </a>
            <div class="quote">
                <h2 class="fw-bold mb-3" style="font-size:2rem;line-height:1.2;">Run your entire business from one beautiful workspace.</h2>
                <p class="mb-4" style="color:rgba(255,255,255,.75);">Sales, inventory, purchasing, finance and people — connected by default. Set up in minutes, grow for years.</p>
                <div class="d-flex gap-4 small" style="color:rgba(255,255,255,.7);">
                    <span><i class="bi bi-check-circle-fill me-1"></i> 14-day free trial</span>
                    <span><i class="bi bi-check-circle-fill me-1"></i> No card required</span>
                </div>
            </div>
            <div class="small position-relative" style="color:rgba(255,255,255,.55);z-index:1;">
                &copy; {{ date('Y') }} {{ platform_name() }}. All rights reserved.
            </div>
        </aside>
        <main class="auth-main">
            <div class="auth-card @yield('width')">
                <div class="d-flex justify-content-between align-items-center mb-4 d-lg-none">
                    <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center gap-2">
                        <span class="brand-mark"><i class="bi bi-box-seam-fill"></i></span>
                        <span class="fw-bold">{{ platform_name() }}</span>
                    </a>
                </div>
                @include('components.alert')
                @yield('content')
                <div class="text-center mt-4 small text-muted">
                    <a href="{{ route('home') }}" class="text-muted"><i class="bi bi-arrow-left me-1"></i>Back to website</a>
                </div>
            </div>
        </main>
    </div>
    @stack('scripts')
</body>
</html>
