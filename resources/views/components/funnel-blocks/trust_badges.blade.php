@props([
    'block' => [],
])

@php
    $badges = !empty($block['items']) && is_array($block['items']) ? $block['items'] : [
        ['icon' => 'bi-cash-coin', 'title' => '১০০% ক্যাশ-অন-ডেলিভারি', 'desc' => 'পণ্য হাতে পেয়ে টাকা পরিশোধ'],
        ['icon' => 'bi-truck', 'title' => 'দ্রুত হোম ডেলিভারি', 'desc' => 'সারা দেশে ২৪-৭২ ঘন্টায়'],
        ['icon' => 'bi-patch-check-fill', 'title' => 'অরিজিনাল গ্যারান্টি', 'desc' => 'চেক করে নেওয়ার সুযোগ'],
        ['icon' => 'bi-arrow-repeat', 'title' => 'সহজ রিটার্ন সুবিধা', 'desc' => '৭ দিনের রিপ্লেসমেন্ট পলিসি'],
    ];
@endphp

<section class="py-4 border-bottom" style="background-color: var(--tpl-surface, #ffffff);">
    <div class="container">
        <div class="row g-3 justify-content-center">
            @foreach($badges as $badge)
                <div class="col-6 col-md-3">
                    <div class="border rounded-3 p-3 h-100 d-flex flex-column flex-sm-row align-items-center text-center text-sm-start gap-2 bg-light">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 text-white"
                              style="width: 38px; height: 38px; background-color: var(--tpl-primary, #4f46e5);">
                            <i class="bi {{ $badge['icon'] ?? 'bi-check-circle-fill' }}"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="fw-bold small text-dark">{{ $badge['title'] ?? '' }}</div>
                            @if(!empty($badge['desc']))
                                <div class="text-secondary" style="font-size: 0.75rem;">{{ $badge['desc'] }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
