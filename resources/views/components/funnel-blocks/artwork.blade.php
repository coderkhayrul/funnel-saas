@props([
    'illustration' => 'default',
    'demoImage' => null,
    'product' => null,
    'title' => 'Product Preview',
])

@if($product && $product->image_url)
    <div class="rounded-4 overflow-hidden shadow-sm border bg-white p-2 text-center animate-float">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height: 380px;">
    </div>
@elseif(!empty($demoImage))
    <div class="rounded-4 overflow-hidden shadow-lg border bg-white p-2 text-center animate-float">
        <img src="{{ asset($demoImage) }}" alt="{{ $title }}" class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height: 380px;">
    </div>
@else
    @php
        $icon = match($illustration) {
            'panjabi' => 'bi-gem',
            'books' => 'bi-book-half',
            'speaker' => 'bi-speaker-fill',
            'attar' => 'bi-stars',
            'cover' => 'bi-shield-check',
            'rack' => 'bi-layers-fill',
            'belt' => 'bi-award-fill',
            'digital' => 'bi-cloud-arrow-down-fill',
            'herbal' => 'bi-flower1',
            'massager' => 'bi-heart-pulse-fill',
            'oil' => 'bi-droplet-fill',
            'honey' => 'bi-patch-check-fill',
            'posture' => 'bi-person-standing',
            'solar' => 'bi-sun-fill',
            'serum' => 'bi-flower3',
            default => 'bi-box-seam-fill',
        };
    @endphp
    <div class="rounded-4 shadow-sm border overflow-hidden p-4 p-lg-5 text-center d-flex flex-column align-items-center justify-content-center gap-3"
         style="background: linear-gradient(135deg, var(--tpl-primary, #4f46e5), var(--tpl-accent, #0ea5e9)); min-height: 300px;">
        <div class="rounded-circle bg-white bg-opacity-25 d-inline-flex align-items-center justify-content-center p-4 shadow-sm">
            <i class="bi {{ $icon }} text-white display-2"></i>
        </div>
        <div class="text-white fw-bold fs-5">{{ $title }}</div>
        <span class="badge bg-white text-dark rounded-pill px-3 py-2">
            <i class="bi bi-check-circle-fill text-success me-1"></i>
            ১০০% অরিজিনাল কোয়ালিটি
        </span>
    </div>
@endif
