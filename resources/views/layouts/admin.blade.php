<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Platform') — {{ $platformName ?? platform_name() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('bh-theme') || 'light');</script>
    @stack('styles')
    @stack('head')
</head>
<body>
@php
    $user = auth()->user();
    $nav = [
        ['section' => 'Overview'],
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'match' => 'admin.dashboard', 'permission' => null],
        ['route' => 'admin.reports.index', 'label' => 'Reports', 'icon' => 'bi-file-earmark-bar-graph', 'match' => 'admin.reports.*', 'permission' => 'platform.reports.view'],
        ['section' => 'Customers'],
        ['route' => 'admin.tenants.index', 'label' => 'Tenants', 'icon' => 'bi-buildings', 'match' => 'admin.tenants.*', 'permission' => 'platform.tenants.view'],
        ['route' => 'admin.users.index', 'label' => 'Platform users', 'icon' => 'bi-person-gear', 'match' => 'admin.users.*', 'permission' => 'platform.users.view'],
        ['route' => 'admin.support.index', 'label' => 'Support tickets', 'icon' => 'bi-life-preserver', 'match' => 'admin.support.*', 'permission' => 'platform.support.manage', 'badge' => $openTicketsCount ?? null],
        ['route' => 'admin.messages.index', 'label' => 'Contact messages', 'icon' => 'bi-envelope', 'match' => 'admin.messages.*', 'permission' => 'platform.support.manage'],
        ['section' => 'Billing'],
        ['route' => 'admin.plans.index', 'label' => 'Plans', 'icon' => 'bi-layers', 'match' => 'admin.plans.*', 'permission' => 'platform.plans.manage'],
        ['route' => 'admin.subscriptions.index', 'label' => 'Subscriptions', 'icon' => 'bi-arrow-repeat', 'match' => 'admin.subscriptions.*', 'permission' => 'platform.subscriptions.view'],
        ['route' => 'admin.payments.index', 'label' => 'Payments', 'icon' => 'bi-cash-coin', 'match' => 'admin.payments.*', 'permission' => 'platform.billing.view', 'badge' => $pendingPaymentsCount ?? null],
        ['route' => 'admin.invoices.index', 'label' => 'Invoices', 'icon' => 'bi-receipt', 'match' => 'admin.invoices.*', 'permission' => 'platform.billing.view'],
        ['route' => 'admin.coupons.index', 'label' => 'Coupons', 'icon' => 'bi-ticket-perforated', 'match' => 'admin.coupons.*', 'permission' => 'platform.coupons.manage'],
        ['section' => 'Content'],
        ['route' => 'admin.content.index', 'label' => 'Pages', 'icon' => 'bi-file-earmark-text', 'match' => 'admin.content.pages*', 'permission' => 'platform.cms.manage', 'params' => ['type' => 'pages']],
        ['route' => 'admin.content.index', 'label' => 'Blog posts', 'icon' => 'bi-journal-richtext', 'match' => 'admin.content.posts*', 'permission' => 'platform.cms.manage', 'params' => ['type' => 'posts']],
        ['route' => 'admin.content.index', 'label' => 'FAQs', 'icon' => 'bi-question-circle', 'match' => 'admin.content.faqs*', 'permission' => 'platform.cms.manage', 'params' => ['type' => 'faqs']],
        ['route' => 'admin.content.index', 'label' => 'Testimonials', 'icon' => 'bi-chat-quote', 'match' => 'admin.content.testimonials*', 'permission' => 'platform.cms.manage', 'params' => ['type' => 'testimonials']],
        ['route' => 'admin.announcements.index', 'label' => 'Announcements', 'icon' => 'bi-megaphone', 'match' => 'admin.announcements.*', 'permission' => 'platform.announcements.manage'],
        ['section' => 'System'],
        ['route' => 'admin.email-templates.index', 'label' => 'Email templates', 'icon' => 'bi-envelope-paper', 'match' => 'admin.email-templates.*', 'permission' => 'platform.settings.manage'],
        ['route' => 'admin.settings.index', 'label' => 'Settings', 'icon' => 'bi-gear', 'match' => 'admin.settings.*', 'permission' => 'platform.settings.manage'],
        ['route' => 'admin.activity.index', 'label' => 'Activity logs', 'icon' => 'bi-clock-history', 'match' => 'admin.activity.*', 'permission' => 'platform.audit.view'],
    ];
@endphp
<div class="app-shell">
    <div class="sidebar-backdrop"></div>
    <aside class="sidebar" style="--bh-sidebar-bg:#0b1120;">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <span class="brand-mark"><i class="bi bi-shield-lock-fill"></i></span>
            <span>{{ $platformName }} <span class="badge bg-primary ms-1" style="font-size:.55rem;">PLATFORM</span></span>
        </a>
        <div class="sidebar-scroll">
            @foreach ($nav as $item)
                @if (isset($item['section']))
                    <div class="sidebar-section">{{ $item['section'] }}</div>
                @else
                    @php
                        $allowed = $item['permission'] === null || $user?->hasPermission($item['permission']);
                        $active = request()->routeIs($item['match']);
                    @endphp
                    @if ($allowed)
                        <a href="{{ route($item['route'], $item['params'] ?? []) }}" class="sidebar-link {{ $active ? 'active' : '' }}">
                            <i class="bi {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                            @if (! empty($item['badge']))
                                <span class="badge bg-danger">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endif
                @endif
            @endforeach
        </div>
        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <x-avatar :name="$user?->name ?? ''" :image="$user?->avatar" />
                <div class="min-w-0">
                    <div class="text-white small fw-semibold text-truncate">{{ $user?->name }}</div>
                    <div class="small text-truncate" style="font-size:.72rem;">{{ $user?->roles->first()?->name ?? 'Platform' }}</div>
                </div>
            </div>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <button class="topbar-icon-btn d-lg-none" type="button" data-sidebar-toggle><i class="bi bi-list"></i></button>
            <div class="page-title">@yield('heading', 'Platform administration')</div>
            <div class="ms-auto d-flex align-items-center gap-2">
                @if (session()->has('admin_tenant_id'))
                    <form method="POST" action="{{ route('admin.workspace.exit') }}">
                        @csrf
                        <button class="btn btn-warning btn-sm"><i class="bi bi-box-arrow-left me-1"></i> Exit workspace view</button>
                    </form>
                @endif
                <button class="topbar-icon-btn" type="button" onclick="toggleTheme()" title="Toggle theme"><i class="bi bi-moon-stars"></i></button>
                <a href="{{ route('admin.support.index') }}" class="topbar-icon-btn position-relative" title="Support">
                    <i class="bi bi-life-preserver"></i>
                    @if (! empty($openTicketsCount))
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $openTicketsCount }}</span>
                    @endif
                </a>
                <div class="dropdown">
                    <button class="btn p-0 border-0" type="button" data-bs-toggle="dropdown">
                        <x-avatar :name="$user?->name ?? ''" :image="$user?->avatar" />
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end mt-2">
                        <li class="px-3 py-2">
                            <div class="fw-semibold small">{{ $user?->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $user?->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i class="bi bi-gear me-2"></i>Platform settings</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <div class="content-area">
            @include('components.alert')
            @yield('content')
        </div>
    </div>
</div>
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
