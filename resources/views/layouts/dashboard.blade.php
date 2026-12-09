<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-livewire="true">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $title ?? 'Merchant Dashboard') — {{ config('app.name', 'FunnelSaaS') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-light text-dark">
    @php
        $merchantTenant = app()->bound('current_tenant') ? app('current_tenant') : (auth()->user()?->tenant ?? null);
        $currentUser = auth()->user();
        $isTenantOwner = $merchantTenant && $currentUser && (int) $merchantTenant->user_id === (int) $currentUser->id;
        $pendingOrdersCount = $merchantTenant
            ? \App\Models\Order::query()->where('tenant_id', $merchantTenant->id)->where('order_status', \App\Models\Order::STATUS_PENDING)->count()
            : 0;
        $abandonedLeadsCount = $merchantTenant
            ? \App\Models\IncompleteLead::query()->where('tenant_id', $merchantTenant->id)->whereIn('status', [\App\Models\IncompleteLead::STATUS_ABANDONED, \App\Models\IncompleteLead::STATUS_INCOMPLETE])->count()
            : 0;
        $allNavItems = [
            ['label' => 'Overview', 'icon' => 'bi-grid-1x2-fill', 'route' => 'dashboard.index', 'active' => 'dashboard.index', 'badge' => 0, 'perm' => null],
            ['label' => 'Products', 'icon' => 'bi-box-seam-fill', 'route' => 'dashboard.products.index', 'active' => 'dashboard.products.*', 'badge' => 0, 'perm' => 'manage_products'],
            ['label' => 'Templates', 'icon' => 'bi-palette2', 'route' => 'dashboard.templates.index', 'active' => 'dashboard.templates.*', 'badge' => 0, 'perm' => 'manage_products'],
            ['label' => 'Funnel Pages', 'icon' => 'bi-layout-text-window-reverse', 'route' => 'dashboard.funnels.index', 'active' => 'dashboard.funnels.*', 'badge' => 0, 'perm' => 'manage_products'],
            ['label' => 'Orders', 'icon' => 'bi-bag-check-fill', 'route' => 'dashboard.orders.index', 'active' => 'dashboard.orders.*', 'badge' => $pendingOrdersCount, 'perm' => 'manage_orders'],
            ['label' => 'Incomplete Leads', 'icon' => 'bi-telephone-inbound-fill', 'route' => 'dashboard.leads.index', 'active' => 'dashboard.leads.*', 'badge' => $abandonedLeadsCount, 'perm' => 'manage_leads'],
            ['label' => 'Analytics', 'icon' => 'bi-graph-up-arrow', 'route' => 'dashboard.analytics.index', 'active' => 'dashboard.analytics.*', 'badge' => 0, 'perm' => 'view_analytics'],
            ['label' => 'Staff & RBAC', 'icon' => 'bi-people-fill', 'route' => 'dashboard.staff.index', 'active' => 'dashboard.staff.*', 'badge' => 0, 'perm' => 'owner_only'],
            ['label' => 'Wallet & Billing', 'icon' => 'bi-wallet2', 'route' => 'dashboard.wallet.index', 'active' => 'dashboard.wallet.*', 'badge' => 0, 'perm' => 'owner_only'],
            ['label' => 'Integrations', 'icon' => 'bi-plug-fill', 'route' => 'dashboard.integrations.index', 'active' => 'dashboard.integrations.*', 'badge' => 0, 'perm' => 'manage_settings'],
            ['label' => 'Custom Domain', 'icon' => 'bi-globe2', 'route' => 'dashboard.domain.index', 'active' => 'dashboard.domain.*', 'badge' => 0, 'perm' => 'manage_settings'],
        ];
        $navItems = array_values(array_filter($allNavItems, function (array $item) use ($merchantTenant, $currentUser, $isTenantOwner): bool {
            if ($item['perm'] === null || ! $merchantTenant || ! $currentUser) {
                return true;
            }
            if ($item['perm'] === 'owner_only') {
                return $isTenantOwner;
            }

            return $currentUser->hasTenantPermission($merchantTenant, $item['perm']);
        }));
    @endphp

    <div class="container-fluid px-0 min-vh-100 d-flex flex-column" x-data="{ sidebarCollapsed: false }">
        @if(session()->has('impersonator_id'))
            <div class="alert alert-warning mb-0 rounded-0 border-0 border-bottom py-2 px-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2 small fw-semibold">
                        <i class="bi bi-shield-exclamation fs-5"></i>
                        <span>Super Admin Impersonation Active — Viewing as {{ $merchantTenant?->store_name ?? auth()->user()?->name }}</span>
                    </div>
                    @if(Route::has('admin.impersonate.leave'))
                        <form method="POST" action="{{ route('admin.impersonate.leave', [], false) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-dark d-flex align-items-center gap-1">
                                <i class="bi bi-box-arrow-left"></i>
                                <span>Return to Super Admin</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        <div class="row g-0 flex-grow-1">
            {{-- Desktop Collapsible Flexbox Sidebar --}}
            <aside class="d-none d-lg-flex flex-column bg-dark text-white p-3 border-end border-secondary-subtle"
                   :class="sidebarCollapsed ? 'col-auto align-items-center' : 'col-lg-3 col-xl-2'">
                <div class="d-flex align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom border-secondary-subtle w-100">
                    <a href="{{ Route::has('dashboard.index') ? route('dashboard.index') : url('/dashboard') }}"
                       class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold">
                        <span class="bg-primary text-white rounded d-inline-flex align-items-center justify-content-center p-2">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </span>
                        <span class="text-truncate" x-show="!sidebarCollapsed">{{ $merchantTenant?->store_name ?? config('app.name') }}</span>
                    </a>
                </div>

                <nav class="nav nav-pills flex-column gap-1 flex-grow-1 w-100" aria-label="Merchant Sidebar">
                    @foreach($navItems as $item)
                        @php
                            $href = Route::has($item['route']) ? route($item['route']) : '#';
                            $isActive = request()->routeIs($item['active']);
                        @endphp
                        <a href="{{ $href }}"
                           class="nav-link sidebar-nav-link d-flex align-items-center gap-2 text-white-50 {{ $isActive ? 'active text-white' : '' }}"
                           :class="sidebarCollapsed ? 'justify-content-center px-2' : 'px-3'"
                           title="{{ $item['label'] }}">
                            <i class="bi {{ $item['icon'] }} fs-6"></i>
                            <span class="text-truncate flex-grow-1" x-show="!sidebarCollapsed">{{ $item['label'] }}</span>
                            @if(($item['badge'] ?? 0) > 0)
                                <span class="badge rounded-pill bg-warning text-dark" x-show="!sidebarCollapsed">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                @if($merchantTenant)
                    <div class="pt-3 mt-3 border-top border-secondary-subtle w-100" x-show="!sidebarCollapsed">
                        <div class="d-flex flex-column gap-1 small">
                            <span class="text-white-50">Prepaid Wallet</span>
                            <span class="fw-bold text-success fs-6">&#2547;{{ number_format((float) $merchantTenant->wallet_balance, 2) }}</span>
                        </div>
                    </div>
                @endif
            </aside>

            {{-- Mobile Offcanvas Sidebar --}}
            <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="merchantMobileSidebar" aria-labelledby="merchantMobileSidebarLabel">
                <div class="offcanvas-header border-bottom border-secondary-subtle">
                    <h5 class="offcanvas-title d-flex align-items-center gap-2 fw-bold" id="merchantMobileSidebarLabel">
                        <i class="bi bi-lightning-charge-fill text-primary"></i>
                        <span>{{ $merchantTenant?->store_name ?? config('app.name') }}</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column justify-content-between">
                    <nav class="nav nav-pills flex-column gap-1">
                        @foreach($navItems as $item)
                            @php
                                $href = Route::has($item['route']) ? route($item['route']) : '#';
                                $isActive = request()->routeIs($item['active']);
                            @endphp
                            <a href="{{ $href }}" class="nav-link sidebar-nav-link d-flex align-items-center gap-2 text-white-50 {{ $isActive ? 'active text-white' : '' }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span class="flex-grow-1">{{ $item['label'] }}</span>
                                @if(($item['badge'] ?? 0) > 0)
                                    <span class="badge rounded-pill bg-warning text-dark">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>

                    @if($merchantTenant)
                        <div class="pt-3 mt-3 border-top border-secondary-subtle d-flex align-items-center justify-content-between">
                            <span class="text-white-50 small">Wallet Balance</span>
                            <span class="fw-bold text-success">&#2547;{{ number_format((float) $merchantTenant->wallet_balance, 2) }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Main Content Column --}}
            <div class="col d-flex flex-column min-w-0">
                <header class="navbar navbar-expand bg-white border-bottom sticky-top px-3 px-lg-4 py-2">
                    <div class="d-flex align-items-center justify-content-between w-100 gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#merchantMobileSidebar" aria-controls="merchantMobileSidebar" aria-label="Open menu">
                                <i class="bi bi-list fs-5"></i>
                            </button>

                            <button class="btn btn-outline-secondary btn-sm d-none d-lg-inline-flex align-items-center justify-content-center" type="button" @click="sidebarCollapsed = !sidebarCollapsed" aria-label="Toggle sidebar">
                                <i class="bi bi-layout-sidebar-inset"></i>
                            </button>

                            <h1 class="h5 mb-0 fw-semibold text-truncate">@yield('page-title', $pageTitle ?? 'Dashboard')</h1>
                        </div>

                        <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">
                            @if($merchantTenant)
                                <a href="{{ Route::has('dashboard.wallet.index') ? route('dashboard.wallet.index') : '#' }}"
                                   class="btn btn-sm btn-outline-success d-none d-sm-inline-flex align-items-center gap-1 fw-semibold">
                                    <i class="bi bi-wallet2"></i>
                                    <span>&#2547;{{ number_format((float) $merchantTenant->wallet_balance, 2) }}</span>
                                </a>

                                <a href="http://{{ $merchantTenant->custom_domain ?: ($merchantTenant->subdomain . '.' . config('app.central_domain')) }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="btn btn-sm btn-outline-primary d-none d-md-inline-flex align-items-center gap-1">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                    <span>View Store</span>
                                </a>
                            @endif

                            <div class="dropdown">
                                <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle fs-6 text-primary"></i>
                                    <span class="d-none d-sm-inline">{{ auth()->user()?->name ?? 'Merchant' }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ Route::has('dashboard.settings.index') ? route('dashboard.settings.index') : '#' }}">
                                            <i class="bi bi-gear"></i>
                                            <span>Store Settings</span>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    @if(Route::has('logout'))
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                                    <i class="bi bi-box-arrow-right"></i>
                                                    <span>Logout</span>
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex-grow-1 py-4">
                    <div class="container-fluid px-3 px-lg-4">
                        @if(session('success'))
                            <div class="row">
                                <div class="col-12">
                                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>{{ session('success') }}</span>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="row">
                                <div class="col-12">
                                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        <span>{{ session('error') }}</span>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @yield('content')
                        {{ $slot ?? '' }}
                    </div>
                </main>

                <footer class="border-top bg-white py-3 mt-auto">
                    <div class="container-fluid px-3 px-lg-4">
                        <div class="row align-items-center gy-2 small text-muted">
                            <div class="col-12 col-sm-6">
                                <span>&copy; {{ date('Y') }} {{ config('app.name', 'FunnelSaaS') }}. Merchant Panel.</span>
                            </div>
                            <div class="col-12 col-sm-6 text-sm-end">
                                <span>Powered by Bootstrap 5 &amp; Laravel</span>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
