<div>
    {{-- Builder Top Action Bar --}}
    <div class="row g-3 align-items-center mb-3">
        <div class="col-12 col-lg-6 d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('dashboard.funnels.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i>
                <span>Back</span>
            </a>
            <span class="badge {{ $isPublished ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                {{ $isPublished ? 'Published' : 'Draft' }}
            </span>
            <code class="small text-primary">/{{ $slug }}</code>
        </div>

        <div class="col-12 col-lg-6 d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="{{ route('dashboard.funnels.preview', $funnelPage) }}" target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-eye"></i>
                <span>Preview</span>
            </a>
            <button type="button" wire:click="save(false)" wire:loading.attr="disabled" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-save"></i>
                <span>Save Draft</span>
            </button>
            <button type="button" wire:click="save(true)" wire:loading.attr="disabled" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-rocket-takeoff-fill"></i>
                <span>Save &amp; Publish</span>
            </button>
        </div>
    </div>

    @if($statusMessage)
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-0" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ $statusMessage }}</span>
                    <button type="button" class="btn-close" wire:click="$set('statusMessage', '')" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- 3-Column Bootstrap 5 Builder Workspace --}}
    <div class="row g-3 align-items-start">
        {{-- Left Column: Sortable Section List & Add Section --}}
        <div class="col-12 col-lg-3">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Page Sections</h2>
                    <span class="badge bg-primary-subtle text-primary">{{ count($blocks) }}</span>
                </div>
                <div class="card-body p-2">
                    <div class="list-group list-group-flush gap-1"
                         x-data
                         x-init="
                             if (window.Sortable) {
                                 window.Sortable.create($el, {
                                     handle: '.drag-handle',
                                     animation: 150,
                                     onEnd: () => {
                                         const ids = Array.from($el.querySelectorAll('[data-block-id]')).map(el => el.dataset.blockId);
                                         $wire.reorderBlocks(ids);
                                     }
                                 });
                             }
                         ">
                        @foreach($blocks as $index => $block)
                            @php
                                $blockId = $block['id'] ?? ('idx-' . $index);
                                $isSelected = $selectedBlockIndex === $index;
                            @endphp
                            <div data-block-id="{{ $blockId }}"
                                 wire:key="sortable-{{ $blockId }}"
                                 class="list-group-item border rounded p-2 d-flex align-items-center justify-content-between gap-2 {{ $isSelected ? 'border-primary bg-primary-subtle' : 'bg-white' }}">
                                <button type="button"
                                        wire:click="selectBlock({{ $index }})"
                                        class="btn btn-link text-start text-decoration-none p-0 flex-grow-1 text-truncate small fw-semibold {{ $isSelected ? 'text-primary' : 'text-dark' }}">
                                    <i class="bi bi-grip-vertical drag-handle text-secondary me-1" style="cursor: grab;"></i>
                                    <span>{{ $blockTypes[$block['type'] ?? ''] ?? ucfirst(str_replace('_', ' ', (string) ($block['type'] ?? 'Block'))) }}</span>
                                </button>
                                <button type="button"
                                        wire:click="removeBlock({{ $index }})"
                                        class="btn btn-sm btn-link text-danger p-0"
                                        title="Remove Section">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h3 class="h6 fw-bold mb-0">Add Section</h3>
                </div>
                <div class="card-body p-2 d-flex flex-column gap-1">
                    @foreach($blockTypes as $typeKey => $typeLabel)
                        <button type="button"
                                wire:click="addBlock('{{ $typeKey }}')"
                                class="btn btn-sm btn-outline-secondary text-start d-flex align-items-center justify-content-between">
                            <span>{{ $typeLabel }}</span>
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Center Column: Live Responsive Preview --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-dark text-white py-2 px-3 d-flex align-items-center justify-content-between small">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi bi-display text-info"></i>
                        <span>Live Storefront Preview</span>
                    </span>
                    <span class="text-white-50 text-truncate">{{ $title }}</span>
                </div>
                <div class="card-body p-0 bg-white">
                    <x-funnel-renderer
                        :blocks="$blocks"
                        :theme-colors="$themeColors"
                        :bundles="$bundleOffers"
                        :funnel="$funnelPage"
                        :product="$linkedProduct"
                        :is-digital="$isDigital"
                        :preview="true"
                    />
                </div>
            </div>
        </div>

        {{-- Right Column: Block / Bundle / Theme & Product Settings Editor --}}
        <div class="col-12 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white p-2">
                    <ul class="nav nav-pills nav-fill small gap-1">
                        <li class="nav-item">
                            <button type="button" wire:click="$set('rightTab', 'block')" class="nav-link py-1 {{ $rightTab === 'block' ? 'active' : '' }}">Section</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" wire:click="$set('rightTab', 'bundles')" class="nav-link py-1 {{ $rightTab === 'bundles' ? 'active' : '' }}">Bundles</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" wire:click="$set('rightTab', 'theme')" class="nav-link py-1 {{ $rightTab === 'theme' ? 'active' : '' }}">Settings</button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-3">
                    {{-- Tab 1: Selected Block Content Editor --}}
                    @if($rightTab === 'block')
                        @php $activeBlock = $blocks[$selectedBlockIndex] ?? null; @endphp
                        @if($activeBlock)
                            <div class="d-flex flex-column gap-3 small">
                                <div class="fw-bold text-primary border-bottom pb-2">
                                    Editing: {{ $blockTypes[$activeBlock['type'] ?? ''] ?? ($activeBlock['type'] ?? 'Section') }}
                                </div>

                                @if(array_key_exists('badge', $activeBlock))
                                    <div>
                                        <label class="form-label fw-medium">Badge Text</label>
                                        <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.badge" class="form-control form-control-sm">
                                    </div>
                                @endif

                                @if(array_key_exists('heading', $activeBlock))
                                    <div>
                                        <label class="form-label fw-medium">Headline</label>
                                        <textarea rows="2" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.heading" class="form-control form-control-sm"></textarea>
                                    </div>
                                @endif

                                @if(array_key_exists('title', $activeBlock))
                                    <div>
                                        <label class="form-label fw-medium">Section Title</label>
                                        <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.title" class="form-control form-control-sm">
                                    </div>
                                @endif

                                @if(array_key_exists('subheading', $activeBlock))
                                    <div>
                                        <label class="form-label fw-medium">Subheading</label>
                                        <textarea rows="2" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.subheading" class="form-control form-control-sm"></textarea>
                                    </div>
                                @endif

                                @if(array_key_exists('subtitle', $activeBlock))
                                    <div>
                                        <label class="form-label fw-medium">Subtitle</label>
                                        <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.subtitle" class="form-control form-control-sm">
                                    </div>
                                @endif

                                @if(array_key_exists('price_text', $activeBlock))
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label fw-medium">Offer Price</label>
                                            <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.price_text" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-medium">Old Price</label>
                                            <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.compare_price" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                @endif

                                @if(array_key_exists('cta_text', $activeBlock))
                                    <div>
                                        <label class="form-label fw-medium">CTA Button Text</label>
                                        <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.cta_text" class="form-control form-control-sm">
                                    </div>
                                @endif

                                @if(array_key_exists('highlights', $activeBlock))
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-medium">Highlights</span>
                                            <button type="button" wire:click="addHighlight" class="btn btn-xs btn-outline-primary py-0 px-2">+ Add</button>
                                        </div>
                                        <div class="d-flex flex-column gap-2">
                                            @foreach(($activeBlock['highlights'] ?? []) as $hIdx => $highlight)
                                                <div class="input-group input-group-sm">
                                                    <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.highlights.{{ $hIdx }}" class="form-control">
                                                    <button type="button" wire:click="removeHighlight({{ $hIdx }})" class="btn btn-outline-danger"><i class="bi bi-x"></i></button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if(($activeBlock['type'] ?? '') === 'one_step_checkout')
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label fw-medium">Inside Dhaka (&#2547;)</label>
                                            <input type="number" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.inside_dhaka_fee" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-medium">Outside Dhaka (&#2547;)</label>
                                            <input type="number" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.outside_dhaka_fee" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                @endif

                                @if(($activeBlock['type'] ?? '') === 'faq_accordion')
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-medium">FAQ Items</span>
                                            <button type="button" wire:click="addFaqItem" class="btn btn-xs btn-outline-primary py-0 px-2">+ Add</button>
                                        </div>
                                        <div class="d-flex flex-column gap-2">
                                            @foreach(($activeBlock['items'] ?? []) as $fIdx => $faq)
                                                <div class="border rounded p-2 bg-light d-flex flex-column gap-1">
                                                    <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.items.{{ $fIdx }}.q" class="form-control form-control-sm" placeholder="Question">
                                                    <textarea rows="2" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.items.{{ $fIdx }}.a" class="form-control form-control-sm" placeholder="Answer"></textarea>
                                                    <button type="button" wire:click="removeBlockListItem('items', {{ $fIdx }})" class="btn btn-link btn-sm text-danger p-0 align-self-end">Remove</button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if(in_array($activeBlock['type'] ?? '', ['benefits_grid', 'ingredients_grid'], true))
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-medium">Grid Items</span>
                                            <button type="button" wire:click="addBlockListItem('items')" class="btn btn-xs btn-outline-primary py-0 px-2">+ Add</button>
                                        </div>
                                        <div class="d-flex flex-column gap-2">
                                            @foreach(($activeBlock['items'] ?? []) as $iIdx => $item)
                                                @php $labelField = array_key_exists('name', $item) ? 'name' : 'title'; @endphp
                                                <div class="border rounded p-2 bg-light d-flex flex-column gap-1">
                                                    <input type="text" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.items.{{ $iIdx }}.{{ $labelField }}" class="form-control form-control-sm" placeholder="Title">
                                                    <textarea rows="2" wire:model.live.debounce.300ms="blocks.{{ $selectedBlockIndex }}.items.{{ $iIdx }}.desc" class="form-control form-control-sm" placeholder="Description"></textarea>
                                                    <button type="button" wire:click="removeBlockListItem('items', {{ $iIdx }})" class="btn btn-link btn-sm text-danger p-0 align-self-end">Remove</button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-secondary small text-center py-4">
                                এডিট করার জন্য বাম পাশ থেকে একটি সেকশন সিলেক্ট করুন।
                            </div>
                        @endif
                    @endif

                    {{-- Tab 2: Bundle Pricing Offers --}}
                    @if($rightTab === 'bundles')
                        <div class="d-flex flex-column gap-3 small">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fw-bold">Combo Bundle Offers</span>
                                <button type="button" wire:click="addBundleOffer" class="btn btn-sm btn-outline-primary py-0 px-2">+ Add Bundle</button>
                            </div>

                            @foreach($bundleOffers as $bIdx => $bundle)
                                <div class="border rounded p-2 bg-light d-flex flex-column gap-2" wire:key="bundle-{{ $bIdx }}">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="fw-semibold">Option #{{ $bIdx + 1 }}</span>
                                        @if(count($bundleOffers) > 1)
                                            <button type="button" wire:click="removeBundleOffer({{ $bIdx }})" class="btn btn-link btn-sm text-danger p-0">Remove</button>
                                        @endif
                                    </div>
                                    <input type="text" wire:model.live.debounce.300ms="bundleOffers.{{ $bIdx }}.label" class="form-control form-control-sm" placeholder="Label">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="number" wire:model.live.debounce.300ms="bundleOffers.{{ $bIdx }}.qty" class="form-control form-control-sm" placeholder="Qty">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" wire:model.live.debounce.300ms="bundleOffers.{{ $bIdx }}.price" class="form-control form-control-sm" placeholder="Price">
                                        </div>
                                    </div>
                                    <input type="text" wire:model.live.debounce.300ms="bundleOffers.{{ $bIdx }}.badge" class="form-control form-control-sm" placeholder="Badge (e.g. Best Seller)">
                                    <div class="form-check">
                                        <input type="checkbox" wire:model.live="bundleOffers.{{ $bIdx }}.free_delivery" class="form-check-input" id="freeDelivery_{{ $bIdx }}">
                                        <label class="form-check-label" for="freeDelivery_{{ $bIdx }}">Free Delivery</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Tab 3: Page Settings, Linked Product & Theme Colors --}}
                    @if($rightTab === 'theme')
                        <div class="d-flex flex-column gap-3 small">
                            <div>
                                <label class="form-label fw-medium">Funnel Title</label>
                                <input type="text" wire:model.live.debounce.300ms="title" class="form-control form-control-sm">
                            </div>

                            <div>
                                <label class="form-label fw-medium">URL Slug</label>
                                <input type="text" wire:model.live.debounce.300ms="slug" class="form-control form-control-sm">
                            </div>

                            <div>
                                <label class="form-label fw-medium">Linked Product</label>
                                <select wire:model.live="productId" class="form-select form-select-sm">
                                    <option value="">— No Product Linked —</option>
                                    @foreach($products as $prod)
                                        <option value="{{ $prod->id }}">{{ $prod->name }} (&#2547;{{ number_format((float) $prod->selling_price, 0) }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="builderDigitalMode" wire:model.live="isDigital">
                                <label class="form-check-label fw-medium" for="builderDigitalMode">Digital Product Mode (Hide Shipping)</label>
                            </div>

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="builderPublished" wire:model.live="isPublished">
                                <label class="form-check-label fw-medium" for="builderPublished">Published Live</label>
                            </div>

                            <hr class="my-1">

                            <div class="fw-bold">Theme Colors</div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label mb-1">Primary</label>
                                    <input type="color" wire:model.live="themeColors.primary" class="form-control form-control-color w-100">
                                </div>
                                <div class="col-6">
                                    <label class="form-label mb-1">Accent</label>
                                    <input type="color" wire:model.live="themeColors.accent" class="form-control form-control-color w-100">
                                </div>
                                <div class="col-6">
                                    <label class="form-label mb-1">Background</label>
                                    <input type="color" wire:model.live="themeColors.bg" class="form-control form-control-color w-100">
                                </div>
                                <div class="col-6">
                                    <label class="form-label mb-1">Text Color</label>
                                    <input type="color" wire:model.live="themeColors.text" class="form-control form-control-color w-100">
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
