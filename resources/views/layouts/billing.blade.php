<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Billing') — {{ $platformName ?? platform_name() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('bh-theme') || 'light');</script>
    @stack('styles')
    @stack('head')
</head>
<body class="bg-body-tertiary">
@php $tenant = current_tenant(); @endphp
<header class="topbar" style="position:sticky;">
    <a href="{{ route('tenant.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-body fw-bold">
        <span class="brand-mark"><i class="bi bi-box-seam-fill"></i></span>
        <span>{{ $tenant?->name ?? $platformName }}</span>
    </a>
    <nav class="ms-4 d-none d-lg-flex gap-1">
        <a href="{{ route('tenant.billing.index') }}" class="btn btn-sm {{ request()->routeIs('tenant.billing.index') ? 'btn-primary' : 'btn-link text-muted text-decoration-none' }}">Overview</a>
        <a href="{{ route('tenant.billing.plans') }}" class="btn btn-sm {{ request()->routeIs('tenant.billing.plans') ? 'btn-primary' : 'btn-link text-muted text-decoration-none' }}">Plans</a>
        <a href="{{ route('tenant.billing.invoices') }}" class="btn btn-sm {{ request()->routeIs('tenant.billing.invoices', 'tenant.billing.invoice') ? 'btn-primary' : 'btn-link text-muted text-decoration-none' }}">Invoices</a>
        <a href="{{ route('tenant.billing.payments') }}" class="btn btn-sm {{ request()->routeIs('tenant.billing.payments') ? 'btn-primary' : 'btn-link text-muted text-decoration-none' }}">Payments</a>
    </nav>
    <div class="ms-auto d-flex align-items-center gap-2">
        <button class="topbar-icon-btn" type="button" onclick="toggleTheme()"><i class="bi bi-moon-stars"></i></button>
        <a href="{{ route('tenant.dashboard') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to app</a>
    </div>
</header>
<main class="container py-4" style="max-width:1080px;">
    @include('components.alert')
    @yield('content')
</main>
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
