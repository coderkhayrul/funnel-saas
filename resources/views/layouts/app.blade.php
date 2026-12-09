@php
    $cmsService = app(\App\Domains\Admin\Services\LandingPageCmsService::class);
    $cmsData = $cms ?? (! app()->bound('current_tenant') ? $cmsService->getAll() : $cmsService->defaults());
    $brandHero = $cmsData['brand_hero'] ?? [];
    $contact = $cmsData['contact'] ?? [];
    $siteName = $brandHero['site_name'] ?? config('app.name', 'FunnelSaaS');
    $logoUrl = ! empty($brandHero['logo_path']) ? asset($brandHero['logo_path']) : null;
    $waNumber = preg_replace('/\D+/', '', (string) ($contact['whatsapp_number'] ?? '8801700000000')) ?: '8801700000000';
    $waGreeting = urlencode((string) ($contact['whatsapp_greeting'] ?? 'আসসালামু আলাইকুম! আমি FunnelSaaS সম্পর্কে জানতে চাই।'));
    $waLink = "https://wa.me/{$waNumber}?text={$waGreeting}";
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#4f46e5">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $siteName)</title>
    @stack('meta')

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/demo/icon-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100 pb-5 mb-4 pb-lg-0 mb-lg-0">
    {{-- Dynamic Top Announcement Banner --}}
    @if(!empty($brandHero['announcement_enabled']) && !empty($brandHero['announcement_text']))
        <div class="bg-primary text-white py-2 px-3 small">
            <div class="container d-flex align-items-center justify-content-center gap-2 text-center">
                <i class="bi bi-megaphone-fill text-warning flex-shrink-0"></i>
                <span class="fw-medium">{{ $brandHero['announcement_text'] }}</span>
            </div>
        </div>
    @endif

    {{-- Sticky Glassmorphic App Header --}}
    <header class="sticky-top glass-navbar border-bottom shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light py-2">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary app-press" href="{{ url('/') }}">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="rounded" style="max-height: 34px; width: auto;">
                    @else
                        <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </span>
                    @endif
                    <span class="text-dark">{{ $siteName }}</span>
                </a>

                <div class="d-flex align-items-center gap-2 d-lg-none">
                    @auth
                        <a href="{{ auth()->user()->is_super_admin ? route('admin.dashboard') : url('/dashboard') }}"
                           class="btn btn-primary btn-sm rounded-pill px-3 app-press">
                            প্যানেল
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm rounded-pill px-3 app-press">
                            ফ্রি শুরু
                        </a>
                    @endauth
                    <button class="btn btn-light border rounded-3 d-inline-flex align-items-center justify-content-center app-press"
                            type="button"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#mobileNavDrawer"
                            aria-controls="mobileNavDrawer"
                            aria-label="Open menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                </div>

                <div class="collapse navbar-collapse" id="centralNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-flex flex-column flex-lg-row align-items-lg-center gap-lg-3 ms-lg-4">
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="{{ url('/#how-it-works') }}">কীভাবে চলে</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="{{ url('/#features') }}">ফিচারসমূহ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="{{ url('/#templates') }}">১৫টি টেমপ্লেট</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="{{ url('/#pricing') }}">প্রাইসিং</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="{{ url('/#faq') }}">FAQ</a>
                        </li>
                    </ul>

                    <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
                        @auth
                            @if(auth()->user()->is_super_admin)
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark rounded-pill px-4 d-flex align-items-center justify-content-center gap-2 app-press">
                                    <i class="bi bi-shield-lock-fill"></i>
                                    <span>Super Admin</span>
                                </a>
                            @else
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary rounded-pill px-4 d-flex align-items-center justify-content-center gap-2 app-press">
                                    <i class="bi bi-speedometer2"></i>
                                    <span>ড্যাশবোর্ড</span>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill px-3 app-press">
                                লগইন
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-primary rounded-pill px-4 d-flex align-items-center justify-content-center gap-1 shadow-sm app-press">
                                <span>ফ্রি স্টোর খুলুন</span>
                                <i class="bi bi-arrow-right-short"></i>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    {{-- Sleek Mobile Offcanvas Navigation Drawer --}}
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileNavDrawer" aria-labelledby="mobileNavDrawerLabel">
        <div class="offcanvas-header border-bottom bg-light">
            <div class="d-flex align-items-center gap-2" id="mobileNavDrawerLabel">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }}" style="max-height: 28px;">
                @else
                    <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </span>
                @endif
                <span class="fw-bold fs-5">{{ $siteName }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
            <nav class="nav flex-column gap-2">
                <a class="nav-link rounded-3 bg-light text-dark fw-semibold d-flex align-items-center gap-3 py-2 px-3 app-press" href="{{ url('/') }}" data-bs-dismiss="offcanvas">
                    <i class="bi bi-house-door-fill text-primary"></i>
                    <span>হোমপেজ</span>
                </a>
                <a class="nav-link rounded-3 bg-light text-dark fw-semibold d-flex align-items-center gap-3 py-2 px-3 app-press" href="{{ url('/#how-it-works') }}">
                    <i class="bi bi-123 text-primary"></i>
                    <span>৩ ধাপে স্টোর চালু</span>
                </a>
                <a class="nav-link rounded-3 bg-light text-dark fw-semibold d-flex align-items-center gap-3 py-2 px-3 app-press" href="{{ url('/#features') }}">
                    <i class="bi bi-grid-1x2-fill text-primary"></i>
                    <span>স্মার্ট ফিচারসমূহ</span>
                </a>
                <a class="nav-link rounded-3 bg-light text-dark fw-semibold d-flex align-items-center gap-3 py-2 px-3 app-press" href="{{ url('/#templates') }}">
                    <i class="bi bi-palette2 text-primary"></i>
                    <span>১৫টি লাইভ টেমপ্লেট</span>
                </a>
                <a class="nav-link rounded-3 bg-light text-dark fw-semibold d-flex align-items-center gap-3 py-2 px-3 app-press" href="{{ url('/#pricing') }}">
                    <i class="bi bi-calculator-fill text-primary"></i>
                    <span>প্রাইসিং ক্যালকুলেটর</span>
                </a>
                <a class="nav-link rounded-3 bg-light text-dark fw-semibold d-flex align-items-center gap-3 py-2 px-3 app-press" href="{{ url('/#faq') }}">
                    <i class="bi bi-question-circle-fill text-primary"></i>
                    <span>সচরাচর জিজ্ঞাসা (FAQ)</span>
                </a>
            </nav>

            <div class="d-flex flex-column gap-2 pt-3 border-top">
                @auth
                    <a href="{{ auth()->user()->is_super_admin ? route('admin.dashboard') : url('/dashboard') }}" class="btn btn-primary btn-lg rounded-pill w-100 app-press">
                        ড্যাশবোর্ডে যান
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg rounded-pill w-100 fw-semibold app-press">
                        ৩০ সেকেন্ডে ফ্রি স্টোর খুলুন
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill w-100 app-press">
                        মার্চেন্ট লগইন
                    </a>
                @endauth
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-success rounded-pill w-100 d-flex align-items-center justify-content-center gap-2 app-press">
                    <i class="bi bi-whatsapp"></i>
                    <span>হোয়াটসঅ্যাপ সাপোর্ট</span>
                </a>
            </div>
        </div>
    </div>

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
                                <span>অনুগ্রহ করে নিচের তথ্যগুলো যাচাই করুন:</span>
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

    {{-- Clean Multi-Column Footer --}}
    <footer class="bg-dark text-light pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary-subtle">
                <div class="col-12 col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="rounded bg-white p-1" style="max-height: 34px;">
                        @else
                            <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </span>
                        @endif
                        <span class="fw-bold fs-5">{{ $siteName }}</span>
                    </div>
                    <p class="text-white-50 small mb-3">
                        {{ $contact['footer_about'] ?? 'বাংলাদেশের ই-কমার্স ও এফ-কমার্স উদ্যোক্তাদের জন্য তৈরি দ্রুতগতির বাংলা সিঙ্গেল-প্রোডাক্ট ফানেল প্ল্যাটফর্ম।' }}
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        @if(!empty($contact['facebook_url']))
                            <a href="{{ $contact['facebook_url'] }}" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm rounded-circle" aria-label="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                        @endif
                        @if(!empty($contact['youtube_url']))
                            <a href="{{ $contact['youtube_url'] }}" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm rounded-circle" aria-label="YouTube">
                                <i class="bi bi-youtube"></i>
                            </a>
                        @endif
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-success btn-sm rounded-pill d-inline-flex align-items-center gap-1 px-3">
                            <i class="bi bi-whatsapp"></i>
                            <span>লাইভ চ্যাট</span>
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <h3 class="h6 fw-bold text-white mb-3">প্ল্যাটফর্ম</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                        <li><a href="{{ url('/#how-it-works') }}" class="text-decoration-none text-white-50">কীভাবে কাজ করে</a></li>
                        <li><a href="{{ url('/#features') }}" class="text-decoration-none text-white-50">স্মার্ট ফিচার</a></li>
                        <li><a href="{{ url('/#templates') }}" class="text-decoration-none text-white-50">১৫টি টেমপ্লেট</a></li>
                        <li><a href="{{ url('/#pricing') }}" class="text-decoration-none text-white-50">প্রাইসিং ও ক্যালকুলেটর</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <h3 class="h6 fw-bold text-white mb-3">মার্চেন্ট</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                        <li><a href="{{ route('register') }}" class="text-decoration-none text-white-50">ফ্রি স্টোর খুলুন</a></li>
                        <li><a href="{{ route('login') }}" class="text-decoration-none text-white-50">মার্চেন্ট লগইন</a></li>
                        <li><a href="{{ url('/#reviews') }}" class="text-decoration-none text-white-50">সফল উদ্যোক্তা রিভিউ</a></li>
                        <li><a href="{{ url('/#faq') }}" class="text-decoration-none text-white-50">সচরাচর জিজ্ঞাসা</a></li>
                    </ul>
                </div>

                <div class="col-12 col-md-4 col-lg-4">
                    <h3 class="h6 fw-bold text-white mb-3">যোগাযোগ ও সাপোর্ট</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 small text-white-50 mb-0">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-telephone-fill text-success"></i>
                            <span>{{ $contact['support_phone'] ?? '+880 1700-000000' }}</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-envelope-fill text-info"></i>
                            <span>{{ $contact['support_email'] ?? 'support@funnel-saas.test' }}</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt-fill text-warning mt-1"></i>
                            <span>{{ $contact['office_address'] ?? 'ঢাকা, বাংলাদেশ' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="row pt-3 pb-4 pb-lg-0">
                <div class="col-12 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 small text-white-50">
                    <span>&copy; {{ date('Y') }} {{ $siteName }} — {{ $contact['footer_copyright'] ?? 'সর্বস্বত্ব সংরক্ষিত।' }}</span>
                    <span class="d-flex align-items-center gap-1">
                        <i class="bi bi-shield-check text-success"></i>
                        <span>Redis High-Speed Cloud Storefronts</span>
                    </span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp Live Chat Button --}}
    <a href="{{ $waLink }}"
       target="_blank"
       rel="noopener"
       class="whatsapp-fab btn btn-success rounded-circle d-inline-flex align-items-center justify-content-center"
       title="WhatsApp-এ কথা বলুন"
       aria-label="WhatsApp Live Support">
        <i class="bi bi-whatsapp fs-3"></i>
    </a>

    {{-- Fixed Mobile Bottom App Navigation Bar (5 Tabs) --}}
    <nav class="d-flex d-lg-none fixed-bottom bg-white border-top shadow-lg mobile-app-bar px-2 pt-2 justify-content-around align-items-center" aria-label="Mobile App Navigation">
        <a href="{{ url('/') }}" class="mobile-app-tab text-decoration-none text-dark d-flex flex-column align-items-center gap-1 px-2">
            <i class="bi bi-house-door-fill fs-5 text-primary"></i>
            <span class="fw-semibold">হোম</span>
        </a>
        <a href="{{ url('/#features') }}" class="mobile-app-tab text-decoration-none text-secondary d-flex flex-column align-items-center gap-1 px-2">
            <i class="bi bi-grid-fill fs-5"></i>
            <span>ফিচার</span>
        </a>

        @auth
            <a href="{{ auth()->user()->is_super_admin ? route('admin.dashboard') : url('/dashboard') }}"
               class="mobile-app-tab text-decoration-none d-flex flex-column align-items-center gap-1">
                <span class="mobile-center-fab bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-speedometer2 fs-5"></i>
                </span>
                <span class="fw-bold text-primary">ড্যাশবোর্ড</span>
            </a>
        @else
            <a href="{{ route('register') }}"
               class="mobile-app-tab text-decoration-none d-flex flex-column align-items-center gap-1">
                <span class="mobile-center-fab bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-rocket-takeoff-fill fs-5"></i>
                </span>
                <span class="fw-bold text-primary">ফ্রি স্টোর</span>
            </a>
        @endauth

        <a href="{{ url('/#templates') }}" class="mobile-app-tab text-decoration-none text-secondary d-flex flex-column align-items-center gap-1 px-2">
            <i class="bi bi-palette-fill fs-5"></i>
            <span>টেমপ্লেট</span>
        </a>
        <a href="{{ url('/#pricing') }}" class="mobile-app-tab text-decoration-none text-secondary d-flex flex-column align-items-center gap-1 px-2">
            <i class="bi bi-calculator-fill fs-5"></i>
            <span>প্রাইসিং</span>
        </a>
    </nav>

    @stack('scripts')
</body>
</html>
