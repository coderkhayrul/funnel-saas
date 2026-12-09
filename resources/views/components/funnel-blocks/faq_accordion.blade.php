@props([
    'block' => [],
])

@php
    $accordionId = 'faqBlock_' . preg_replace('/[^a-zA-Z0-9_]/', '', (string) ($block['id'] ?? uniqid()));
@endphp

<section class="py-5" style="background-color: var(--tpl-bg, #ffffff);">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12 col-lg-8">
                <h2 class="h3 fw-bold mb-0">{{ $block['title'] ?? 'সাধারণ প্রশ্ন ও উত্তর' }}</h2>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="accordion shadow-sm" id="{{ $accordionId }}">
                    @foreach(($block['items'] ?? []) as $index => $item)
                        @php $collapseId = "{$accordionId}_item_{$index}"; @endphp
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }} fw-semibold"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#{{ $collapseId }}"
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                    {{ $item['q'] ?? '' }}
                                </button>
                            </h3>
                            <div id="{{ $collapseId }}"
                                 class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                 data-bs-parent="#{{ $accordionId }}">
                                <div class="accordion-body text-secondary">
                                    {{ $item['a'] ?? '' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
