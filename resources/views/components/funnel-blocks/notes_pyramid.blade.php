@props([
    'block' => [],
])

<section class="py-5" style="background-color: var(--tpl-bg, #0f0e0c); color: var(--tpl-text, #f5f2eb);">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12 col-lg-8">
                <h2 class="h3 fw-bold mb-2" style="color: var(--tpl-accent, #f5e1a4);">
                    {{ $block['title'] ?? 'ফ্র্যাগ্রেন্স নোটস পিরামিড' }}
                </h2>
                @if(!empty($block['subtitle']))
                    <p class="opacity-75 mb-0">{{ $block['subtitle'] }}</p>
                @endif
            </div>
        </div>

        <div class="row g-3 justify-content-center">
            @foreach(($block['tiers'] ?? []) as $index => $tier)
                <div class="col-12 col-md-4">
                    <div class="card h-100 border-warning-subtle shadow-sm"
                         style="background-color: var(--tpl-surface, #1c1915); color: var(--tpl-text, #f5f2eb);">
                        <div class="card-body p-4 d-flex flex-column justify-content-between gap-3">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge rounded-pill" style="background-color: var(--tpl-primary, #c9a227); color: #111827;">
                                        {{ $tier['level'] ?? ('Tier ' . ($index + 1)) }}
                                    </span>
                                    @if(!empty($tier['duration']))
                                        <span class="small opacity-75">{{ $tier['duration'] }}</span>
                                    @endif
                                </div>
                                <h3 class="h5 fw-bold mb-2">{{ $tier['title'] ?? '' }}</h3>
                                <p class="small opacity-75 mb-0">{{ $tier['notes'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
