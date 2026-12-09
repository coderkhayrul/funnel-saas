<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'FunnelSaaS'))</title>
    @stack('meta')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <header class="sticky-top bg-white border-bottom shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light py-2">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary" href="{{ url('/') }}">
                    <i class="bi bi-lightning-charge-fill fs-4"></i>
                    <span>{{ config('app.name', 'FunnelSaaS') }}</span>
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#centralNavbar" aria-controls="centralNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="centralNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-flex flex-column flex-lg-row align-items-lg-center gap-lg-2 ms-lg-4">
                        <li class="nav-item">
                            <a class="nav-link fw-medium" href="{{ url('/#features') }}">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-medium" href="{{ url('/#templates') }}">Templates</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-medium" href="{{ url('/#pricing') }}">Pricing</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-medium" href="{{ url('/#faq') }}">FAQ</a>
                        </li>
                    </ul>

                    <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
                        @auth
                            <a href="{{ Route::has('dashboard.index') ? route('dashboard.index') : url('/dashboard') }}" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                        @else
                            <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="btn btn-outline-secondary">
                                Login
                            </a>
                            <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="btn btn-primary d-flex align-items-center justify-content-center gap-1">
                                <span>Start Free</span>
                                <i class="bi bi-arrow-right-short"></i>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    @if(session('success') || session('error') || (isset($errors) && $errors->any()))
        <div class="container pt-3">
            <div class="row">
                <div class="col-12">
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

                    @if(isset($errors) && $errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>Please check the following errors:</span>
                            </div>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-light py-4 mt-auto">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <div class="col-12 col-md-6 d-flex align-items-center gap-2">
                    <i class="bi bi-lightning-charge-fill text-primary fs-5"></i>
                    <span class="fw-semibold">{{ config('app.name', 'FunnelSaaS') }}</span>
                    <span class="text-secondary small">&copy; {{ date('Y') }} All rights reserved.</span>
                </div>
                <div class="col-12 col-md-6 d-flex justify-content-md-end gap-3 small">
                    <a href="{{ url('/#features') }}" class="text-decoration-none text-secondary">Features</a>
                    <a href="{{ url('/#pricing') }}" class="text-decoration-none text-secondary">Pricing</a>
                    <a href="{{ url('/#faq') }}" class="text-decoration-none text-secondary">Support</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
