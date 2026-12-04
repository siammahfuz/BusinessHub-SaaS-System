<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $platformName ?? platform_name() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('bh-theme') || 'light');</script>
    @stack('styles')
    @stack('head')
</head>
<body>
@php
    $tenant = current_tenant();
    $user = auth()->user();
    $nav = [
        ['section' => 'Main'],
        ['route' => 'tenant.dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid-1x2-fill', 'match' => 'tenant.dashboard'],
        ['route' => 'tenant.pos', 'label' => 'Point of Sale', 'icon' => 'bi-basket-fill', 'match' => 'tenant.pos', 'permission' => 'sales.create'],
        ['route' => 'tenant.sales.index', 'label' => 'Sales', 'icon' => 'bi-receipt-cutoff', 'match' => 'tenant.sales.*', 'permission' => 'sales.view'],
        ['route' => 'tenant.purchases.index', 'label' => 'Purchases', 'icon' => 'bi-bag-check', 'match' => 'tenant.purchases.*', 'permission' => 'purchases.view'],
        ['section' => 'Operations'],
        ['route' => 'tenant.products.index', 'label' => 'Products', 'icon' => 'bi-box-seam', 'match' => 'tenant.products.*', 'permission' => 'products.view'],
        ['route' => 'tenant.inventory.index', 'label' => 'Inventory', 'icon' => 'bi-boxes', 'match' => 'tenant.inventory.*', 'permission' => 'inventory.view'],
        ['route' => 'tenant.customers.index', 'label' => 'Customers', 'icon' => 'bi-people', 'match' => 'tenant.customers.*', 'permission' => 'customers.view'],
        ['route' => 'tenant.suppliers.index', 'label' => 'Suppliers', 'icon' => 'bi-truck', 'match' => 'tenant.suppliers.*', 'permission' => 'suppliers.view'],
        ['route' => 'tenant.expenses.index', 'label' => 'Expenses', 'icon' => 'bi-wallet2', 'match' => 'tenant.expenses.*', 'permission' => 'expenses.view'],
        ['route' => 'tenant.finance.index', 'label' => 'Finance', 'icon' => 'bi-graph-up-arrow', 'match' => 'tenant.finance.*', 'permission' => 'finance.view'],
        ['route' => 'tenant.employees.index', 'label' => 'Employees', 'icon' => 'bi-person-badge', 'match' => 'tenant.employees.*', 'permission' => 'employees.view'],
        ['route' => 'tenant.reports.index', 'label' => 'Reports', 'icon' => 'bi-file-earmark-bar-graph', 'match' => 'tenant.reports.*', 'permission' => 'reports.view'],
        ['section' => 'Catalog'],
        ['route' => 'tenant.catalog.index', 'label' => 'Categories', 'icon' => 'bi-tags', 'match' => 'tenant.catalog.*', 'permission' => 'catalog.manage', 'params' => ['type' => 'categories']],
        ['route' => 'tenant.catalog.index', 'label' => 'Brands', 'icon' => 'bi-award', 'match' => 'tenant.catalog.brands*', 'permission' => 'catalog.manage', 'params' => ['type' => 'brands']],
        ['route' => 'tenant.catalog.index', 'label' => 'Units', 'icon' => 'bi-rulers', 'match' => 'tenant.catalog.units*', 'permission' => 'catalog.manage', 'params' => ['type' => 'units']],
        ['route' => 'tenant.catalog.index', 'label' => 'Warehouses', 'icon' => 'bi-building', 'match' => 'tenant.catalog.warehouses*', 'permission' => 'inventory.manage', 'params' => ['type' => 'warehouses']],
        ['route' => 'tenant.catalog.index', 'label' => 'Customer Groups', 'icon' => 'bi-person-lines-fill', 'match' => 'tenant.catalog.customer-groups*', 'permission' => 'catalog.manage', 'params' => ['type' => 'customer-groups']],
        ['route' => 'tenant.catalog.index', 'label' => 'Expense Categories', 'icon' => 'bi-receipt', 'match' => 'tenant.catalog.expense-categories*', 'permission' => 'expenses.create', 'params' => ['type' => 'expense-categories']],
        ['route' => 'tenant.catalog.index', 'label' => 'Cash Registers', 'icon' => 'bi-cash-stack', 'match' => 'tenant.catalog.cash-registers*', 'permission' => 'finance.view', 'params' => ['type' => 'cash-registers']],
        ['section' => 'Account'],
        ['route' => 'tenant.billing.index', 'label' => 'Subscription', 'icon' => 'bi-credit-card', 'match' => 'tenant.billing.*', 'permission' => 'subscription.manage'],
        ['route' => 'tenant.support.index', 'label' => 'Support', 'icon' => 'bi-life-preserver', 'match' => 'tenant.support.*', 'permission' => 'support.view', 'badge' => $openTenantTicketsCount ?? null],
        ['route' => 'tenant.settings.index', 'label' => 'Settings', 'icon' => 'bi-gear', 'match' => 'tenant.settings.*', 'permission' => 'settings.manage'],
    ];
@endphp
<div class="app-shell">
    <div class="sidebar-backdrop"></div>
    <aside class="sidebar">
        <a href="{{ route('tenant.dashboard') }}" class="sidebar-brand">
            @if ($tenant?->logo)
                <img src="{{ asset('storage/'.$tenant->logo) }}" alt="" style="width:32px;height:32px;border-radius:9px;object-fit:cover;">
            @else
                <span class="brand-mark"><i class="bi bi-box-seam-fill"></i></span>
            @endif
            <span class="text-truncate">{{ $tenant?->name ?? $platformName }}</span>
        </a>
        <div class="sidebar-scroll">
            @foreach ($nav as $item)
                @if (isset($item['section']))
                    <div class="sidebar-section">{{ $item['section'] }}</div>
                @else
                    @php
                        $allowed = ! isset($item['permission']) || $user?->hasPermission($item['permission']);
                        $active = request()->routeIs($item['match']);
                        $url = route($item['route'], $item['params'] ?? []);
                    @endphp
                    @if ($allowed)
                        <a href="{{ $url }}" class="sidebar-link {{ $active ? 'active' : '' }}">
                            <i class="bi {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                            @if (! empty($item['badge']))
                                <span class="badge text-bg-primary">{{ $item['badge'] }}</span>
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
                    <div class="small text-truncate" style="font-size:.72rem;">{{ $user?->roles->first()?->name ?? 'Member' }}</div>
                </div>
            </div>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <button class="topbar-icon-btn d-lg-none" type="button" data-sidebar-toggle><i class="bi bi-list"></i></button>
            <div>
                <div class="page-title">@yield('heading', 'Dashboard')</div>
            </div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <button class="topbar-icon-btn" type="button" onclick="toggleTheme()" title="Toggle theme"><i class="bi bi-moon-stars"></i></button>
                <a href="{{ route('tenant.notifications.index') }}" class="topbar-icon-btn position-relative" title="Notifications">
                    <i class="bi bi-bell"></i>
                    @if (! empty($unreadNotificationsCount))
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadNotificationsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('tenant.pos') }}" class="btn btn-primary btn-sm d-none d-md-inline-flex"><i class="bi bi-lightning-charge-fill me-1"></i> New sale</a>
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
                        <li><a class="dropdown-item" href="{{ route('tenant.profile.edit') }}"><i class="bi bi-person me-2"></i>My profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('tenant.settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><a class="dropdown-item" href="{{ route('tenant.billing.index') }}"><i class="bi bi-credit-card me-2"></i>Billing</a></li>
                        <li><hr class="dropdown-divider"></li>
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
            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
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
