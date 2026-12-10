@props([
    'block' => [],
    'product' => null,
    'bundles' => [],
])

@php
    $firstBundle = is_array($bundles) && isset($bundles[0]) ? $bundles[0] : null;
    $priceLabel = $block['price_text']
        ?? ($firstBundle ? ('৳' . number_format((float) $firstBundle['price'], 0)) : ('৳' . number_format((float) ($product?->selling_price ?? 990), 0)));
@endphp

<div class="d-flex d-lg-none fixed-bottom bg-white border-top shadow-lg px-3 py-2 align-items-center justify-content-between gap-2"
     style="z-index: 1030;">
    <div class="d-flex flex-column">
        <span class="small text-secondary lh-1">{{ $block['label'] ?? 'স্পেশাল অফার মূল্য' }}</span>
        <span class="h5 fw-bold mb-0" style="color: var(--tpl-primary, #4f46e5);">{{ $priceLabel }}</span>
    </div>

    <a href="#checkout-section"
       class="btn fw-bold rounded-pill px-4 py-2 border-0 shadow-sm btn-cta-pulse d-inline-flex align-items-center gap-2"
       style="background-color: var(--tpl-primary, #4f46e5); color: #ffffff;">
        <i class="bi bi-cart-check-fill"></i>
        <span>{{ $block['cta_text'] ?? 'অর্ডার করুন' }}</span>
    </a>
</div>
