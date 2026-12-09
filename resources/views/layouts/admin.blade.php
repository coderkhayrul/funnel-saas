<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-livewire="true">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Super Admin') — {{ config('app.name', 'FunnelSaaS') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-light text-dark">
    @php
        $adminNav = [
            ['label' => 'Platform Overview', 'icon' => 'bi-speedometer2', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Merchants & Stores', 'icon' => 'bi-shop-window', 'route' => 'admin.tenants.index', 'active' => 'admin.tenants.*'],
            ['label' => 'Billing & Ledger', 'icon' => 'bi-wallet2', 'route' => 'admin.billing.index', 'active' => 'admin.billing.*'],
            ['label' => 'Custom Domains', 'icon' => 'bi-globe2', 'route' => 'admin.domains.index', 'active' => 'admin.domains.*'],
            ['label' => 'Templates CMS', 'icon' => 'bi-palette2', 'route' => 'admin.templates.index', 'active' => 'admin.templates.*'],
            ['label' => 'Central Site CMS', 'icon' => 'bi-window-sidebar', 'route' => 'admin.cms.index', 'active' => 'admin.cms.*'],
            ['label' => 'Global Settings', 'icon' => 'bi-sliders2-vertical', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*'],
        ];
    @endphp

    <div class="container-fluid px-0 min-vh-100 d-flex flex-column" x-data="{ sidebarCollapsed: false }">
        <div class="row g-0 flex-grow-1">
            {{-- Dark Slate Super Admin Sidebar --}}
            <aside class="d-none d-lg-flex flex-column bg-dark text-white p-3 border-end border-secondary-subtle"
                   :class="sidebarCollapsed ? 'col-auto align-items-center' : 'col-lg-3 col-xl-2'">
                <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom border-secondary-subtle w-100">
                    <span class="bg-danger text-white rounded d-inline-flex align-items-center justify-content-center p-2">
                        <i class="bi bi-shield-lock-fill"></i>
                    </span>
                    <div class="text-truncate" x-show="!sidebarCollapsed">
                        <div class="fw-bold small">{{ config('app.name') }}</div>
                        <div class="text-white-50" style="font-size: 0.72rem;">SUPER ADMIN</div>
                    </div>
                </div>

                <nav class="nav nav-pills flex-column gap-1 flex-grow-1 w-100" aria-label="Super Admin Sidebar">
                    @foreach($adminNav as $item)
                        @php $isActive = request()->routeIs($item['active']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="nav-link sidebar-nav-link d-flex align-items-center gap-2 text-white-50 {{ $isActive ? 'active text-white' : '' }}"
                           :class="sidebarCollapsed ? 'justify-content-center px-2' : 'px-3'"
                           title="{{ $item['label'] }}">
                            <i class="bi {{ $item['icon'] }} fs-6"></i>
                            <span class="text-truncate" x-show="!sidebarCollapsed">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="pt-3 mt-3 border-top border-secondary-subtle w-100" x-show="!sidebarCollapsed">
                    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-house"></i>
                        <span>Central Site</span>
                    </a>
                </div>
            </aside>

            {{-- Mobile Offcanvas Admin Sidebar --}}
            <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="adminMobileSidebar">
                <div class="offcanvas-header border-bottom border-secondary-subtle">
                    <h5 class="offcanvas-title d-flex align-items-center gap-2 fw-bold">
                        <i class="bi bi-shield-lock-fill text-danger"></i>
                        <span>Super Admin</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <nav class="nav nav-pills flex-column gap-1">
                        @foreach($adminNav as $item)
                            @php $isActive = request()->routeIs($item['active']); @endphp
                            <a href="{{ route($item['route']) }}" class="nav-link sidebar-nav-link d-flex align-items-center gap-2 text-white-50 {{ $isActive ? 'active text-white' : '' }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>

            {{-- Main Content Column --}}
            <div class="col d-flex flex-column min-w-0">
                <header class="navbar navbar-expand bg-white border-bottom sticky-top px-3 px-lg-4 py-2">
                    <div class="d-flex align-items-center justify-content-between w-100 gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar">
                                <i class="bi bi-list fs-5"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-sm d-none d-lg-inline-flex align-items-center justify-content-center" type="button" @click="sidebarCollapsed = !sidebarCollapsed">
                                <i class="bi bi-layout-sidebar-inset"></i>
                            </button>
                            <h1 class="h5 mb-0 fw-semibold text-truncate">@yield('page-title', 'Platform Administration')</h1>
                        </div>

                        <div class="d-flex align-items-center gap-3 ms-auto">
                            <span class="badge bg-danger-subtle text-danger d-none d-sm-inline-flex align-items-center gap-1 px-2 py-1">
                                <i class="bi bi-shield-check"></i>
                                <span>Central Admin</span>
                            </span>

                            <div class="dropdown">
                                <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-badge-fill text-danger"></i>
                                    <span class="d-none d-sm-inline">{{ auth()->user()?->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li>
                                        <form method="POST" action="{{ route('logout', [], false) }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                                <i class="bi bi-box-arrow-right"></i>
                                                <span>Logout</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex-grow-1 py-4">
                    <div class="container-fluid px-3 px-lg-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>{{ session('success') }}</span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <span>{{ session('error') }}</span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
