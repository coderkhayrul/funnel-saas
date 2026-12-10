@props([
    'block' => [],
])

@php
    $modalId = 'sizeChartModal_' . preg_replace('/[^a-zA-Z0-9_]/', '', (string) ($block['id'] ?? uniqid()));
    $sizes = $block['sizes'] ?? ['M', 'L', 'XL', 'XXL'];
    $colors = $block['colors'] ?? [];
@endphp

<section class="py-5 border-top border-bottom"
         style="background-color: var(--tpl-surface, #ffffff); color: var(--tpl-text, #0f172a);"
         x-data="{
             selectedSize: @js($sizes[0] ?? ''),
             selectedColor: @js($colors[0] ?? ''),
             notifyCheckout() {
                 window.dispatchEvent(new CustomEvent('variant-selected', {
                     detail: { size: this.selectedSize, color: this.selectedColor }
                 }));
             }
         }"
         x-init="notifyCheckout()">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card border shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div>
                                <h2 class="h5 fw-bold mb-1">{{ $block['title'] ?? 'সাইজ ও কালার সিলেক্ট করুন' }}</h2>
                                @if(!empty($block['subtitle']))
                                    <p class="small text-secondary mb-0">{{ $block['subtitle'] }}</p>
                                @endif
                            </div>

                            @if(!empty($block['chart_rows']))
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#{{ $modalId }}">
                                    <i class="bi bi-rulers"></i>
                                    <span>Size Chart</span>
                                </button>
                            @endif
                        </div>

                        @if(!empty($sizes))
                            <div class="mb-3">
                                <div class="small fw-semibold mb-2">সাইজ নির্বাচন করুন:</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($sizes as $size)
                                        <button type="button"
                                                class="btn btn-sm py-2 px-3 app-press"
                                                :class="selectedSize === @js($size) ? 'btn-primary' : 'btn-outline-secondary'"
                                                @click="selectedSize = @js($size); notifyCheckout()">
                                            {{ $size }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(!empty($colors))
                            <div>
                                <div class="small fw-semibold mb-2">কালার নির্বাচন করুন:</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($colors as $color)
                                        <button type="button"
                                                class="btn btn-sm py-2 px-3 app-press"
                                                :class="selectedColor === @js($color) ? 'btn-dark' : 'btn-outline-secondary'"
                                                @click="selectedColor = @js($color); notifyCheckout()">
                                            {{ $color }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($block['chart_rows']))
        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h3 class="modal-title h6 fw-bold">
                            <i class="bi bi-rulers text-primary me-2"></i>বিস্তারিত সাইজ চার্ট
                        </h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>সাইজ</th>
                                        <th>বুক / কোমর</th>
                                        <th>দৈর্ঘ্য / ওজন</th>
                                        <th>ফিট</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($block['chart_rows'] as $row)
                                        <tr>
                                            <td class="fw-bold">{{ $row['size'] ?? '' }}</td>
                                            <td>{{ $row['chest'] ?? '' }}</td>
                                            <td>{{ $row['length'] ?? '' }}</td>
                                            <td>{{ $row['note'] ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>
