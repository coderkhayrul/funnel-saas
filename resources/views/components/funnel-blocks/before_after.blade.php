@props([
    'block' => [],
])

<section class="py-5 border-top border-bottom" style="background-color: var(--tpl-bg, #ffffff);">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12 col-lg-8">
                <h2 class="h3 fw-bold mb-2">{{ $block['title'] ?? 'পার্থক্য নিজেই দেখুন' }}</h2>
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
                             alt="{{ $block['title'] ?? 'Product Comparison Showcase' }}"
                             class="img-fluid rounded-3 w-100 object-fit-cover"
                             style="max-height: 360px;">
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="card h-100 border-danger-subtle shadow-sm">
                    <div class="card-header bg-danger-subtle text-danger fw-bold py-3 d-flex align-items-center gap-2">
                        <i class="bi bi-x-octagon-fill fs-5"></i>
                        <span>{{ $block['before_title'] ?? 'আগের সমস্যা' }}</span>
                    </div>
                    <div class="card-body p-4">
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                            @foreach(($block['before_items'] ?? []) as $item)
                                <li class="d-flex align-items-start gap-2">
                                    <i class="bi bi-dash-circle-fill text-danger mt-1"></i>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card h-100 border-success-subtle shadow-sm">
                    <div class="card-header bg-success-subtle text-success fw-bold py-3 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <span>{{ $block['after_title'] ?? 'ব্যবহারের পর সমাধান' }}</span>
                    </div>
                    <div class="card-body p-4">
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                            @foreach(($block['after_items'] ?? []) as $item)
                                <li class="d-flex align-items-start gap-2">
                                    <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                    <span class="fw-medium">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
