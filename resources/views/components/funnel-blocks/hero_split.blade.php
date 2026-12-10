@props([
    'block' => [],
    'product' => null,
    'preview' => false,
])

@php
    $variant = $block['variant'] ?? 'light';
    $isDark = $variant === 'dark';
    $isGradient = $variant === 'gradient';
@endphp

<section class="py-5"
         @if($isGradient)
             style="background: linear-gradient(135deg, var(--tpl-primary, #4f46e5) 0%, #111827 100%); color: #ffffff;"
         @elseif($isDark)
             style="background-color: var(--tpl-bg, #0f172a); color: var(--tpl-text, #f8fafc);"
         @else
             style="background-color: var(--tpl-bg, #ffffff); color: var(--tpl-text, #0f172a);"
         @endif>
    <div class="container py-lg-3">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-7">
                @if(!empty($block['badge']))
                    <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold"
                          style="background-color: var(--tpl-accent, #f59e0b); color: #111827;">
                        <i class="bi bi-lightning-charge-fill me-1"></i>
                        {{ $block['badge'] }}
                    </span>
                @endif

                <h1 class="display-6 fw-bold lh-sm mb-3">
                    {{ $block['heading'] ?? 'স্পেশাল অফার ল্যান্ডিং পেজ' }}
                </h1>

                @if(!empty($block['subheading']))
                    <p class="lead opacity-75 mb-4">
                        {{ $block['subheading'] }}
                    </p>
                @endif

                <div class="d-flex flex-wrap align-items-baseline gap-3 mb-4">
                    @if(!empty($block['price_text']) || $product)
                        <span class="display-6 fw-bold"
                              style="color: {{ $isGradient || $isDark ? 'var(--tpl-accent, #facc15)' : 'var(--tpl-primary, #4f46e5)' }};">
                            {{ $block['price_text'] ?? ('৳' . number_format((float) $product?->selling_price, 0)) }}
                        </span>
                    @endif
                    @if(!empty($block['compare_price']))
                        <span class="fs-5 text-decoration-line-through opacity-50">
                            {{ $block['compare_price'] }}
                        </span>
                    @endif
                </div>

                @if(!empty($block['highlights']) && is_array($block['highlights']))
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-4">
                        @foreach($block['highlights'] as $item)
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill"
                                   style="color: {{ $isGradient || $isDark ? 'var(--tpl-accent, #34d399)' : 'var(--tpl-primary, #10b981)' }};"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <a href="#checkout-section"
                   class="btn btn-lg px-4 py-3 fw-bold shadow btn-cta-pulse d-inline-flex align-items-center gap-2 border-0"
                   style="background-color: {{ $isGradient ? 'var(--tpl-accent, #facc15)' : 'var(--tpl-primary, #4f46e5)' }}; color: {{ $isGradient ? '#111827' : '#ffffff' }};">
                    <i class="bi bi-cart-check-fill"></i>
                    <span>{{ $block['cta_text'] ?? 'অর্ডার করতে ক্লিক করুন' }}</span>
                </a>
            </div>

            <div class="col-12 col-lg-5">
                <x-funnel-blocks.artwork
                    :illustration="$block['illustration'] ?? 'default'"
                    :demo-image="$block['demo_image'] ?? null"
                    :product="$product"
                    :title="$product?->name ?? ($block['heading'] ?? 'Featured Product')"
                />
            </div>
        </div>
    </div>
</section>
