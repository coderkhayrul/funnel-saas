@props([
    'block' => [],
])

<section class="py-5 border-top border-bottom" style="background-color: var(--tpl-bg, #ffffff);">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12 col-lg-8">
                <h2 class="h3 fw-bold mb-2">{{ $block['title'] ?? 'ব্যবহারবিধি ও ফলাফল' }}</h2>
                @if(!empty($block['subtitle']))
                    <p class="text-secondary mb-0">{{ $block['subtitle'] }}</p>
                @endif
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach(($block['steps'] ?? []) as $index => $step)
                <div class="col-12 col-md-4">
                    <div class="card h-100 border-0 shadow-sm"
                         style="background-color: var(--tpl-surface, #ffffff); color: var(--tpl-text, #0f172a);">
                        <div class="card-body p-4 d-flex flex-column gap-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background-color: var(--tpl-primary, #4f46e5); color: #ffffff;">
                                    {{ $step['step'] ?? ('ধাপ ' . ($index + 1)) }}
                                </span>
                                <span class="fw-bold opacity-25 fs-4">0{{ $index + 1 }}</span>
                            </div>
                            <h3 class="h6 fw-bold mt-2 mb-0">{{ $step['title'] ?? '' }}</h3>
                            <p class="small opacity-75 mb-0">{{ $step['desc'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
