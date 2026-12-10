@props([
    'block' => [],
    'product' => null,
    'preview' => false,
])

@php
    $variant = $block['variant'] ?? 'dark';
    $isDark = $variant === 'dark';
@endphp

<section class="py-5"
         style="background-color: var(--tpl-bg, {{ $isDark ? '#0b1120' : '#fffbeb' }}); color: var(--tpl-text, {{ $isDark ? '#f8fafc' : '#1e293b' }});">
    <div class="container py-lg-3">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12 col-lg-9">
                @if(!empty($block['badge']))
                    <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold"
                          style="background-color: var(--tpl-primary, #0ea5e9); color: #ffffff;">
                        <i class="bi bi-play-circle-fill me-1"></i>
                        {{ $block['badge'] }}
                    </span>
                @endif

                <h1 class="display-6 fw-bold lh-sm mb-3">
                    {{ $block['heading'] ?? 'প্রোডাক্ট ভিডিও ও ফিচার হাইলাইট' }}
                </h1>

                @if(!empty($block['subheading']))
                    <p class="lead opacity-75 mb-4">
                        {{ $block['subheading'] }}
                    </p>
                @endif
            </div>
        </div>

        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-7">
                @if(!empty($block['demo_image']))
                    <div class="rounded-4 border overflow-hidden shadow-lg position-relative bg-dark">
                        <img src="{{ asset($block['demo_image']) }}"
                             alt="{{ $block['video_title'] ?? ($block['heading'] ?? 'Demo Video') }}"
                             class="img-fluid w-100 object-fit-cover opacity-75"
                             style="min-height: 290px; max-height: 360px;">
                        <div class="position-absolute top-50 start-50 translate-middle text-center w-100 px-3">
                            <div class="rounded-circle bg-white text-dark d-inline-flex align-items-center justify-content-center shadow mb-2" style="width: 68px; height: 68px;">
                                <i class="bi bi-play-fill fs-1 text-primary"></i>
                            </div>
                            <div class="text-white fw-bold fs-5 drop-shadow">{{ $block['video_title'] ?? 'লাইভ ডেমো ও আনবক্সিং ভিডিও' }}</div>
                            @if(!empty($block['video_duration']))
                                <span class="badge bg-dark bg-opacity-75 text-white px-3 py-2 mt-1">
                                    <i class="bi bi-clock me-1"></i> {{ $block['video_duration'] }}
                                </span>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="rounded-4 border overflow-hidden shadow-lg p-4 p-lg-5 text-center d-flex flex-column align-items-center justify-content-center gap-3"
                         style="background: linear-gradient(135deg, var(--tpl-surface, #1e293b), var(--tpl-primary, #0ea5e9)); min-height: 290px;">
                        <div class="rounded-circle bg-white text-dark d-inline-flex align-items-center justify-content-center shadow" style="width: 72px; height: 72px;">
                            <i class="bi bi-play-fill fs-1 text-primary"></i>
                        </div>
                        <div class="text-white fw-bold fs-5">{{ $block['video_title'] ?? 'লাইভ ডেমো ও আনবক্সিং ভিডিও' }}</div>
                        @if(!empty($block['video_duration']))
                            <span class="badge bg-dark bg-opacity-75 text-white px-3 py-2">
                                <i class="bi bi-clock me-1"></i> {{ $block['video_duration'] }}
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="col-12 col-lg-5 d-flex flex-column gap-3">
                @if(!empty($block['specs']) && is_array($block['specs']))
                    <div class="row g-2">
                        @foreach($block['specs'] as $spec)
                            <div class="col-6">
                                <div class="p-3 rounded-3 border h-100 d-flex align-items-center gap-2"
                                     style="background-color: var(--tpl-surface, #ffffff); color: var(--tpl-text, #0f172a);">
                                    <i class="bi {{ $spec['icon'] ?? 'bi-check-circle' }} fs-4" style="color: var(--tpl-primary, #0ea5e9);"></i>
                                    <span class="fw-semibold small">{{ $spec['label'] ?? '' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="p-4 rounded-4 border shadow-sm d-flex flex-column gap-3"
                     style="background-color: var(--tpl-surface, #ffffff); color: var(--tpl-text, #0f172a);">
                    <div class="d-flex align-items-baseline gap-3">
                        <span class="h2 fw-bold mb-0" style="color: var(--tpl-primary, #0ea5e9);">
                            {{ $block['price_text'] ?? ('৳' . number_format((float) ($product?->selling_price ?? 0), 0)) }}
                        </span>
                        @if(!empty($block['compare_price']))
                            <span class="text-decoration-line-through opacity-50">{{ $block['compare_price'] }}</span>
                        @endif
                    </div>

                    <a href="#checkout-section"
                       class="btn btn-lg w-100 fw-bold border-0 btn-cta-pulse d-flex align-items-center justify-content-center gap-2"
                       style="background-color: var(--tpl-primary, #0ea5e9); color: #ffffff;">
                        <i class="bi bi-bag-check-fill"></i>
                        <span>{{ $block['cta_text'] ?? 'অর্ডার করুন' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
