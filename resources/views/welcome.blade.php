@extends('layouts.app')

@php
    $hero = $cms['brand_hero'] ?? [];
    $steps = $cms['steps'] ?? [];
    $features = $cms['features'] ?? [];
    $pricing = $cms['pricing'] ?? [];
    $testimonials = $cms['testimonials'] ?? [];
    $faqs = $cms['faqs'] ?? [];
    $siteName = $hero['site_name'] ?? config('app.name', 'FunnelSaaS');
    $heroImg = ! empty($hero['hero_image_path']) ? asset($hero['hero_image_path']) : asset('images/demo/hero-dashboard-mockup.png');
@endphp

@section('title', $siteName . ' — বাংলাদেশের সেরা সিঙ্গেল-প্রোডাক্ট ফানেল বিল্ডার')

@section('content')
    {{-- 1. Hero Section with Mobile App Mockup Frame --}}
    <section class="py-5 hero-gradient-surface border-bottom">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-12 col-lg-6">
                    <div class="d-inline-flex align-items-center gap-2 badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span>{{ $hero['hero_badge'] ?? 'বাংলাদেশের ১ নম্বর ফানেল বিল্ডার' }}</span>
                    </div>

                    <h1 class="display-5 fw-bold lh-sm mb-3 text-dark">
                        {{ $hero['hero_headline'] ?? 'হাই-কনভার্টিং বাংলা ল্যান্ডিং পেজ ও ১-স্টেপ চেকআউট' }}
                    </h1>

                    <p class="lead text-secondary mb-4">
                        {{ $hero['hero_subtitle'] ?? '' }}
                    </p>

                    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-3 mb-4">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm d-flex align-items-center justify-content-center gap-2 app-press">
                            <i class="bi bi-rocket-takeoff-fill"></i>
                            <span>{{ $hero['primary_cta_text'] ?? 'ফ্রি স্টোর খুলুন' }}</span>
                        </a>
                        <a href="#templates" class="btn btn-outline-dark btn-lg rounded-pill px-4 d-flex align-items-center justify-content-center gap-2 app-press">
                            <i class="bi bi-phone"></i>
                            <span>লাইভ টেমপ্লেট দেখুন</span>
                        </a>
                    </div>

                    {{-- 3 Dynamic Trust Counters --}}
                    <div class="row g-2 g-sm-3 pt-2">
                        <div class="col-4">
                            <div class="bg-white border rounded-3 p-2 p-sm-3 shadow-sm h-100">
                                <div class="h5 fw-bold text-primary mb-0">{{ $hero['trust_stores_value'] ?? '২,৪৫০+' }}</div>
                                <div class="small text-secondary">{{ $hero['trust_stores_label'] ?? 'সক্রিয় স্টোর' }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white border rounded-3 p-2 p-sm-3 shadow-sm h-100">
                                <div class="h5 fw-bold text-success mb-0">{{ $hero['trust_orders_value'] ?? '১৮.৫ লক্ষ+' }}</div>
                                <div class="small text-secondary">{{ $hero['trust_orders_label'] ?? 'সফল অর্ডার' }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white border rounded-3 p-2 p-sm-3 shadow-sm h-100">
                                <div class="h5 fw-bold text-dark mb-0">{{ $hero['trust_success_value'] ?? '৯৬.৪%' }}</div>
                                <div class="small text-secondary">{{ $hero['trust_success_label'] ?? 'কনভার্শন রেট' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="position-relative">
                        <div class="phone-frame bg-white overflow-hidden">
                            <div class="bg-dark text-white px-3 py-2 d-flex align-items-center justify-content-between small">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
                                    <span class="fw-semibold">Live Mobile & Dashboard App</span>
                                </span>
                                <span class="badge bg-primary">Redis 0.02s</span>
                            </div>
                            <img src="{{ $heroImg }}"
                                 alt="{{ $siteName }} Dashboard & Storefront Mockup"
                                 class="img-fluid w-100 d-block">
                        </div>

                        {{-- Floating Order Toast Overlay --}}
                        <div class="bg-white border rounded-4 shadow p-3 mt-3 mt-sm-0 d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                                    <i class="bi bi-check-circle-fill fs-5"></i>
                                </span>
                                <div>
                                    <div class="fw-bold small mb-0">নতুন COD অর্ডার কনফার্মড! (#INV-8492)</div>
                                    <div class="text-secondary small">ধানমন্ডি, ঢাকা &bull; &#2547;১,৪৯০ &bull; Steadfast বুকড</div>
                                </div>
                            </div>
                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">লাইভ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. 3-Step Onboarding Strip --}}
    <section id="how-it-works" class="py-5 bg-white border-bottom">
        <div class="container py-lg-2">
            <div class="row justify-content-center text-center mb-4">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">সহজ ৩ ধাপে শুরু করুন</span>
                    <h2 class="fw-bold mb-2">কোনো কোডিং ছাড়াই আপনার সেলস ফানেল রেডি</h2>
                    <p class="text-secondary mb-0">মোবাইল ফোন থেকেই পুরো স্টোর, অর্ডার এবং কুরিয়ার নিয়ন্ত্রণ করুন।</p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($steps as $index => $step)
                    <div class="col-12 col-lg-4">
                        <div class="card h-100 border-0 bg-light shadow-sm rounded-4 app-press">
                            <div class="card-body p-4 d-flex align-items-start gap-3">
                                <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                    <i class="bi {{ $step['icon'] ?? 'bi-check-circle-fill' }} fs-4"></i>
                                </div>
                                <div>
                                    <h3 class="h6 fw-bold mb-1">{{ $step['title'] }}</h3>
                                    <p class="text-secondary small mb-0">{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. 6 Core Feature Cards --}}
    <section id="features" class="py-5">
        <div class="container py-lg-3">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-info-subtle text-info rounded-pill px-3 py-2 mb-2">স্মার্ট ই-কমার্স অটোমেশন</span>
                    <h2 class="fw-bold mb-2">সেলস ও প্রফিট বাড়াতে প্রয়োজনীয় সব ফিচার</h2>
                    <p class="text-secondary mb-0">
                        বাংলাদেশের ক্যাশ-অন-ডেলিভারি ব্যবসার বাস্তব চ্যালেঞ্জ সমাধান করতে তৈরি।
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($features as $index => $feature)
                    @php
                        $accents = ['primary', 'warning', 'success', 'info', 'danger', 'dark'];
                        $tone = $accents[$index % count($accents)];
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 app-press">
                            <div class="card-body p-4 d-flex flex-column gap-3">
                                <div class="d-inline-flex align-items-center justify-content-center bg-{{ $tone }}-subtle text-{{ $tone }} rounded-3 align-self-start" style="width: 52px; height: 52px;">
                                    <i class="bi {{ $feature['icon'] ?? 'bi-stars' }} fs-4"></i>
                                </div>
                                <h3 class="h5 fw-bold mb-0">{{ $feature['title'] }}</h3>
                                <p class="text-secondary mb-0 small">{{ $feature['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. 15 Unique Bangla Templates Showcase with Live Mobile/Desktop Preview Modal --}}
    <section id="templates" class="py-5 bg-white border-top border-bottom"
             x-data="{
                 activeCategory: 'all',
                 previewOpen: false,
                 previewMode: 'mobile',
                 previewUrl: '',
                 previewTitle: '',
                 openPreview(url, title) {
                     this.previewUrl = url;
                     this.previewTitle = title;
                     this.previewMode = 'mobile';
                     this.previewOpen = true;
                 }
             }">
        <div class="container py-lg-3">
            <div class="row justify-content-center text-center mb-4">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 mb-2">১৫টি ইউনিক ইন্ডাস্ট্রি টেমপ্লেট</span>
                    <h2 class="fw-bold mb-2">১-ক্লিকে ইম্পোর্টযোগ্য বাংলা ল্যান্ডিং টেমপ্লেট</h2>
                    <p class="text-secondary mb-0">
                        প্রতিটি নিশের জন্য আলাদা কালার থিম, ডেমো ছবি, কম্বো অফার ও মোবাইল-ফার্স্ট চেকআউট ফর্ম।
                    </p>
                </div>
            </div>

            {{-- Horizontal Touch-Scrollable Category Pills --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex flex-nowrap overflow-x-auto pill-scroll gap-2 pb-2 justify-content-lg-center">
                        <button type="button"
                                class="btn btn-sm rounded-pill px-3 text-nowrap app-press"
                                :class="activeCategory === 'all' ? 'btn-primary shadow-sm' : 'btn-outline-secondary'"
                                @click="activeCategory = 'all'">
                            সব টেমপ্লেট ({{ count($templates) }})
                        </button>
                        @foreach($categories as $category)
                            <button type="button"
                                    class="btn btn-sm rounded-pill px-3 text-nowrap app-press"
                                    :class="activeCategory === @js($category) ? 'btn-primary shadow-sm' : 'btn-outline-secondary'"
                                    @click="activeCategory = @js($category)">
                                {{ $category }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row g-4">
                @foreach($templates as $index => $template)
                    <div class="col-12 col-sm-6 col-lg-4"
                         x-show="activeCategory === 'all' || activeCategory === @js($template['category'])">
                        <div class="card h-100 border shadow-sm rounded-4 overflow-hidden app-press">
                            <div class="position-relative bg-light">
                                <img src="{{ asset($template['preview_image']) }}"
                                     alt="{{ $template['name'] }}"
                                     class="img-fluid w-100 object-fit-cover"
                                     style="height: 205px;">
                                <span class="badge rounded-pill position-absolute top-0 start-0 m-3 shadow-sm"
                                      style="background-color: {{ $template['primary'] }}; color: #fff;">
                                    <i class="bi {{ $template['icon'] }} me-1"></i>
                                    {{ $template['category'] }}
                                </span>
                                @if(!empty($template['is_digital']))
                                    <span class="badge bg-primary rounded-pill position-absolute top-0 end-0 m-3 shadow-sm">
                                        Digital Mode
                                    </span>
                                @else
                                    <span class="badge bg-dark bg-opacity-75 rounded-pill position-absolute top-0 end-0 m-3">
                                        #{{ $index + 1 }}
                                    </span>
                                @endif
                            </div>

                            <div class="card-body d-flex flex-column justify-content-between gap-3">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <h3 class="h6 fw-bold mb-0">{{ $template['name'] }}</h3>
                                        <code class="small text-secondary">{{ $template['slug'] }}</code>
                                    </div>
                                    <p class="text-secondary small mb-0">{{ $template['desc'] }}</p>
                                </div>

                                <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1 d-flex align-items-center justify-content-center gap-1 app-press"
                                            data-bs-toggle="modal"
                                            data-bs-target="#centralTemplatePreviewModal"
                                            @click="openPreview(@js($template['preview_url']), @js($template['name']))">
                                        <i class="bi bi-eye-fill"></i>
                                        <span>লাইভ প্রিভিউ</span>
                                    </button>
                                    <a href="{{ route('register') }}"
                                       class="btn btn-primary btn-sm rounded-pill flex-grow-1 d-flex align-items-center justify-content-center gap-1 app-press">
                                        <i class="bi bi-magic"></i>
                                        <span>ব্যবহার করুন</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Live Mobile (375px) / Desktop Preview Modal --}}
        <div class="modal fade" id="centralTemplatePreviewModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-dark text-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-phone-fill text-primary"></i>
                            <h3 class="modal-title h6 fw-bold mb-0" x-text="previewTitle">Template Preview</h3>
                        </div>

                        <div class="btn-group btn-group-sm" role="group" aria-label="Viewport Toggle">
                            <button type="button"
                                    class="btn"
                                    :class="previewMode === 'mobile' ? 'btn-primary' : 'btn-outline-light'"
                                    @click="previewMode = 'mobile'">
                                <i class="bi bi-phone me-1"></i> Mobile (375px)
                            </button>
                            <button type="button"
                                    class="btn"
                                    :class="previewMode === 'desktop' ? 'btn-primary' : 'btn-outline-light'"
                                    @click="previewMode = 'desktop'">
                                <i class="bi bi-laptop me-1"></i> Desktop
                            </button>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('register') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                                এই টেমপ্লেট দিয়ে শুরু করুন
                            </a>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" @click="previewUrl = ''"></button>
                        </div>
                    </div>

                    <div class="modal-body bg-secondary-subtle p-3 d-flex justify-content-center">
                        <div class="bg-white rounded-4 shadow border overflow-hidden transition-all"
                             :style="previewMode === 'mobile' ? 'width: 375px; max-width: 100%; height: 74vh;' : 'width: 100%; height: 76vh;'">
                            <template x-if="previewUrl">
                                <iframe :src="previewUrl" class="w-100 h-100 border-0" title="Live Funnel Template Preview"></iframe>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Interactive Profit & Cost Savings Calculator --}}
    @php
        $monthlyFee = (float) ($pricing['monthly_fee'] ?? 99);
        $perOrderFee = (float) ($pricing['per_order_fee'] ?? 1);
        $trialBonus = (float) ($pricing['trial_bonus'] ?? 50);
    @endphp
    <section id="pricing" class="py-5"
             x-data="{
                 monthlyOrders: 300,
                 baseFee: {{ $monthlyFee }},
                 perOrderFee: {{ $perOrderFee }},
                 benchmarkMonthly: 2500,
                 get orderFeeTotal() { return this.monthlyOrders * this.perOrderFee; },
                 get totalMonthly() { return this.baseFee + this.orderFeeTotal; },
                 get effectivePerOrder() { return this.monthlyOrders > 0 ? (this.totalMonthly / this.monthlyOrders).toFixed(2) : '0.00'; },
                 get estimatedSavings() { return Math.max(0, this.benchmarkMonthly - this.totalMonthly); }
             }">
        <div class="container py-lg-3">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 mb-2">স্বচ্ছ পে-অ্যাজ-ইউ-গো প্রাইসিং</span>
                    <h2 class="fw-bold mb-2">{{ $pricing['plan_title'] ?? 'পে-অ্যাজ-ইউ-গো স্মার্ট প্ল্যান' }}</h2>
                    <p class="text-secondary mb-0">
                        মাসে মাত্র &#2547;{{ number_format($monthlyFee, 0) }} + প্রতি অর্ডার &#2547;{{ number_format($perOrderFee, 0) }}। সাইনআপ করলেই &#2547;{{ number_format($trialBonus, 0) }} ফ্রি ওয়ালেট বোনাস!
                    </p>
                </div>
            </div>

            <div class="row justify-content-center g-4 align-items-stretch">
                <div class="col-12 col-lg-7">
                    <div class="card h-100 border-primary shadow-sm rounded-4">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column justify-content-between gap-4">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <label for="orderSlider" class="form-label fw-bold mb-0 fs-5">
                                        মাসিক আনুমানিক অর্ডার সংখ্যা
                                    </label>
                                    <span class="badge bg-primary fs-6 rounded-pill px-3 py-2" x-text="monthlyOrders + ' অর্ডার'"></span>
                                </div>

                                <input id="orderSlider"
                                       type="range"
                                       class="form-range"
                                       min="10"
                                       max="5000"
                                       step="10"
                                       x-model.number="monthlyOrders">

                                <div class="d-flex justify-content-between small text-secondary mt-1">
                                    <span>১০ অর্ডার</span>
                                    <span>১,০০০ অর্ডার</span>
                                    <span>২,৫০০ অর্ডার</span>
                                    <span>৫,০০০ অর্ডার</span>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-6 col-sm-3">
                                    <div class="border rounded-3 p-3 bg-light h-100">
                                        <div class="small text-secondary mb-1">প্ল্যাটফর্ম ফি</div>
                                        <div class="h5 fw-bold mb-0">&#2547;{{ number_format($monthlyFee, 0) }}</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="border rounded-3 p-3 bg-light h-100">
                                        <div class="small text-secondary mb-1">অর্ডার ফি</div>
                                        <div class="h5 fw-bold mb-0" x-text="'৳' + orderFeeTotal"></div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="border border-primary rounded-3 p-3 bg-primary-subtle h-100">
                                        <div class="small text-primary fw-semibold mb-1">প্রতি অর্ডার</div>
                                        <div class="h5 fw-bold text-primary mb-0" x-text="'৳' + effectivePerOrder"></div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="border border-success rounded-3 p-3 bg-success-subtle h-100">
                                        <div class="small text-success fw-semibold mb-1">মাসিক সাশ্রয়</div>
                                        <div class="h5 fw-bold text-success mb-0" x-text="'৳' + estimatedSavings"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="card h-100 bg-dark text-white border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column justify-content-between gap-4">
                            <div>
                                <span class="badge bg-warning text-dark rounded-pill mb-3">আনুমানিক মাসিক খরচ</span>
                                <div class="display-4 fw-bold mb-2" x-text="'৳' + totalMonthly"></div>
                                <p class="text-white-50 small mb-4">
                                    bKash, Nagad বা UddoktaPay দিয়ে যেকোনো সময় রিচার্জ করুন। নতুন স্টোরে &#2547;{{ number_format($trialBonus, 0) }} বোনাস ফ্রি!
                                </p>
                                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                                    @foreach($pricing['features_list'] ?? [] as $item)
                                        <li class="d-flex align-items-start gap-2">
                                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg rounded-pill w-100 d-flex align-items-center justify-content-center gap-2 app-press">
                                <span>এখনই শুরু করুন (&#2547;{{ number_format($trialBonus, 0) }} বোনাস)</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Merchant Testimonials --}}
    @if(!empty($testimonials))
        <section id="reviews" class="py-5 bg-white border-top">
            <div class="container py-lg-3">
                <div class="row justify-content-center text-center mb-5">
                    <div class="col-12 col-lg-8">
                        <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2 mb-2">উদ্যোক্তাদের অভিজ্ঞতা</span>
                        <h2 class="fw-bold mb-2">সফল বাংলাদেশী মার্চেন্টরা যা বলছেন</h2>
                        <p class="text-secondary mb-0">হাজারো এফ-কমার্স ও ই-কমার্স ব্যবসায়ী প্রতিদিন আমাদের প্ল্যাটফর্মে অর্ডার পরিচালনা করছেন।</p>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach($testimonials as $review)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card h-100 border bg-light rounded-4 shadow-sm">
                                <div class="card-body p-4 d-flex flex-column justify-content-between gap-3">
                                    <div>
                                        <div class="text-warning mb-2">
                                            @for($s = 0; $s < (int) ($review['rating'] ?? 5); $s++)
                                                <i class="bi bi-star-fill"></i>
                                            @endfor
                                        </div>
                                        <p class="text-dark mb-0">“{{ $review['quote'] }}”</p>
                                    </div>

                                    <div class="d-flex align-items-center gap-3 pt-3 border-top">
                                        <img src="{{ asset($review['avatar'] ?? 'images/demo/avatar-1.png') }}"
                                             alt="{{ $review['name'] }}"
                                             class="rounded-circle border object-fit-cover"
                                             style="width: 48px; height: 48px;">
                                        <div>
                                            <div class="fw-bold small">{{ $review['name'] }}</div>
                                            <div class="text-secondary small">{{ $review['store_name'] ?? '' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 7. Dynamic FAQ Accordion --}}
    @if(!empty($faqs))
        <section id="faq" class="py-5 border-top">
            <div class="container py-lg-3">
                <div class="row justify-content-center text-center mb-5">
                    <div class="col-12 col-lg-8">
                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2 mb-2">সচরাচর জিজ্ঞাসা</span>
                        <h2 class="fw-bold mb-2">সাধারণ প্রশ্ন ও উত্তর (FAQ)</h2>
                        <p class="text-secondary mb-0">প্ল্যাটফর্ম ব্যবহার, বিলিং এবং ডেলিভারি ইন্টিগ্রেশন সম্পর্কে জানুন।</p>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-12 col-lg-8">
                        <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                            @foreach($faqs as $idx => $faq)
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="faqHeading{{ $idx }}">
                                        <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }} fw-semibold"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#faqCollapse{{ $idx }}"
                                                aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                                aria-controls="faqCollapse{{ $idx }}">
                                            {{ $faq['question'] }}
                                        </button>
                                    </h3>
                                    <div id="faqCollapse{{ $idx }}"
                                         class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                                         aria-labelledby="faqHeading{{ $idx }}"
                                         data-bs-parent="#faqAccordion">
                                        <div class="accordion-body text-secondary">
                                            {{ $faq['answer'] }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
