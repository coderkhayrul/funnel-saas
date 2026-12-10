@props([
    'block' => [],
])

<div class="py-2 px-3 text-white small"
     style="background-color: var(--tpl-primary, #4f46e5);">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 text-center">
            @if(!empty($block['badge']))
                <span class="badge rounded-pill fw-bold text-dark"
                      style="background-color: var(--tpl-accent, #facc15);">
                    <i class="bi bi-fire me-1"></i>{{ $block['badge'] }}
                </span>
            @endif
            <span class="fw-semibold">{{ $block['text'] ?? 'সীমিত সময়ের স্পেশাল অফার! ২ পিস কম্বোতে সারা দেশে ফ্রি হোম ডেলিভারি।' }}</span>
        </div>
    </div>
</div>
