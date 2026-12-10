@props([
    'block' => [],
])

<section class="py-5" style="background-color: var(--tpl-bg, #ffffff);">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12 col-lg-8">
                <h2 class="h3 fw-bold mb-2">{{ $block['title'] ?? 'কেন আমাদের পণ্য সেরা?' }}</h2>
                @if(!empty($block['subtitle']))
                    <p class="text-secondary mb-0">{{ $block['subtitle'] }}</p>
                @endif
            </div>
        </div>

        @if(!empty($block['showcase_image']))
            <div class="row justify-content-center mb-4">
                <div class="col-12 col-lg-10">
                    <div class="rounded-4 overflow-hidden shadow-sm border bg-white p-2">
                        <img src="{{ asset($block['showcase_image']) }}"
                             alt="{{ $block['title'] ?? 'Product Benefits Showcase' }}"
                             class="img-fluid rounded-3 w-100 object-fit-cover"
                             style="max-height: 360px;">
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-3 justify-content-center">
            @foreach(($block['items'] ?? []) as $item)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm"
                         style="background-color: var(--tpl-surface, #ffffff); color: var(--tpl-text, #0f172a);">
                        <div class="card-body p-4 d-flex align-items-start gap-3">
                            <div class="rounded-3 p-2 flex-shrink-0"
                                 style="background-color: var(--tpl-primary, #4f46e5); color: #ffffff;">
                                <i class="bi {{ $item['icon'] ?? 'bi-check-circle-fill' }} fs-4"></i>
                            </div>
                            <div>
                                <h3 class="h6 fw-bold mb-1">{{ $item['title'] ?? '' }}</h3>
                                <p class="small opacity-75 mb-0">{{ $item['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
