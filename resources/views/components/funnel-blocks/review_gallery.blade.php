@props([
    'block' => [],
])

<section class="py-5 border-top border-bottom" style="background-color: var(--tpl-bg, #ffffff);">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12 col-lg-8">
                <h2 class="h3 fw-bold mb-2">{{ $block['title'] ?? 'সম্মানিত ক্রেতাদের রিভিউ' }}</h2>
                @if(!empty($block['subtitle']))
                    <p class="text-secondary mb-0">{{ $block['subtitle'] }}</p>
                @endif
            </div>
        </div>

        <div class="row g-3 justify-content-center">
            @foreach(($block['reviews'] ?? []) as $review)
                <div class="col-12 col-md-4">
                    <div class="card h-100 border-0 shadow-sm"
                         style="background-color: var(--tpl-surface, #ffffff); color: var(--tpl-text, #0f172a);">
                        <div class="card-body p-4 d-flex flex-column justify-content-between gap-3">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="text-warning small">
                                        @for($star = 0; $star < ($review['rating'] ?? 5); $star++)
                                            <i class="bi bi-star-fill"></i>
                                        @endfor
                                    </div>
                                    <span class="badge bg-success-subtle text-success small">Verified Buyer</span>
                                </div>
                                <p class="small mb-0">"{{ $review['comment'] ?? '' }}"</p>
                            </div>

                            <div class="d-flex align-items-center gap-2 pt-2 border-top small">
                                @if(!empty($review['avatar']))
                                    <img src="{{ asset($review['avatar']) }}"
                                         alt="{{ $review['name'] ?? 'Customer' }}"
                                         class="rounded-circle border object-fit-cover flex-shrink-0"
                                         style="width: 36px; height: 36px;">
                                @else
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                          style="width: 36px; height: 36px; background-color: var(--tpl-primary, #4f46e5);">
                                        {{ mb_substr($review['name'] ?? 'U', 0, 1) }}
                                    </span>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $review['name'] ?? '' }}</div>
                                    <div class="opacity-75">{{ $review['city'] ?? '' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
