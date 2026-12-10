@props([
    'block' => [],
    'funnel' => null,
    'product' => null,
    'bundles' => [],
    'isDigital' => false,
    'preview' => false,
    'isPreview' => false,
])

@php
    $previewMode = (bool) ($preview || $isPreview);
    $normalizedBundles = !empty($bundles)
        ? array_values($bundles)
        : [[
            'qty' => 1,
            'label' => ($product?->name ?? 'স্ট্যান্ডার্ড প্যাক') . ' (১ পিস)',
            'price' => (float) ($product?->selling_price ?? 990),
            'free_delivery' => (bool) $isDigital,
            'badge' => 'Standard',
        ]];

    $insideFee = (float) ($block['inside_dhaka_fee'] ?? 60);
    $outsideFee = (float) ($block['outside_dhaka_fee'] ?? 120);
@endphp

<section id="checkout-section" class="py-5"
         style="background-color: var(--tpl-bg, #f8fafc);"
         x-data="{
             isDigital: @js((bool) $isDigital),
             preview: @js($previewMode),
             bundles: @js($normalizedBundles),
             selectedIndex: 0,
             deliveryZone: 'inside_dhaka',
             insideFee: @js($insideFee),
             outsideFee: @js($outsideFee),
             customerName: '',
             customerPhone: '',
             customerAddress: '',
             selectedSize: '',
             selectedColor: '',
             leadSentFor: '',
             submitting: false,
             orderMessage: '',
             get activeBundle() {
                 return this.bundles[this.selectedIndex] || this.bundles[0];
             },
             get subtotal() {
                 return Number(this.activeBundle?.price || 0);
             },
             get deliveryCharge() {
                 if (this.isDigital || this.activeBundle?.free_delivery) {
                     return 0;
                 }
                 return this.deliveryZone === 'inside_dhaka' ? this.insideFee : this.outsideFee;
             },
             get totalAmount() {
                 return this.subtotal + this.deliveryCharge;
             },
             maybeCaptureLead() {
                 const phone = this.customerPhone.trim();
                 if (this.preview || this.leadSentFor === phone) {
                     return;
                 }
                 if (!/^(?:\+?88)?01[3-9]\d{8}$/.test(phone)) {
                     return;
                 }
                 this.leadSentFor = phone;
                 const token = window.getXsrfToken ? window.getXsrfToken() : '';
                 const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                 fetch('/capture-lead', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'Accept': 'application/json',
                         'X-XSRF-TOKEN': token,
                         ...(metaToken && metaToken !== '__CSRF_TOKEN__' ? { 'X-CSRF-TOKEN': metaToken } : {})
                     },
                     body: JSON.stringify({
                         funnel_page_id: @js($funnel?->id),
                         name: this.customerName,
                         phone: phone,
                         address: this.customerAddress,
                         cart: {
                             bundle_index: this.selectedIndex,
                             bundle: this.activeBundle,
                             delivery_zone: this.deliveryZone,
                             size: this.selectedSize,
                             color: this.selectedColor,
                             total: this.totalAmount
                         }
                     })
                 }).catch(() => {});
             }
         }"
         @variant-selected.window="selectedSize = $event.detail.size || ''; selectedColor = $event.detail.color || '';">
    <div class="container">
        <div class="row justify-content-center mb-4 text-center">
            <div class="col-12 col-lg-8">
                <h2 class="h3 fw-bold mb-2">{{ $block['title'] ?? 'অর্ডার কনফার্ম করতে নিচের ফর্মটি পূরণ করুন' }}</h2>
                @if(!empty($block['subtitle']))
                    <p class="text-secondary mb-0">{{ $block['subtitle'] }}</p>
                @endif
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card border-0 shadow-lg overflow-hidden">
                    <div class="card-body p-4 p-lg-5">
                        <form method="POST"
                              action="{{ $previewMode ? '#' : (Route::has('storefront.checkout') ? route('storefront.checkout') : url('/checkout')) }}"
                              @submit="if (preview) { $event.preventDefault(); orderMessage = 'ডেমো অর্ডার প্রিভিউ: ' + (activeBundle?.label || 'প্যাক') + ([selectedSize, selectedColor].filter(Boolean).length ? ' (' + [selectedSize, selectedColor].filter(Boolean).join(' / ') + ')' : '') + ' — মোট ৳' + totalAmount.toLocaleString() + ' (লাইভ স্টোরে এখান থেকেই অর্ডার সেভ হবে!)'; } else { window.syncCsrfTokenInputs && window.syncCsrfTokenInputs(); }">
                            <input type="hidden" name="_token" value="{{ $previewMode ? '' : '__CSRF_TOKEN__' }}" data-csrf-sync>
                            <input type="hidden" name="funnel_page_id" value="{{ $funnel?->id }}">
                            <input type="hidden" name="product_id" value="{{ $product?->id }}">
                            <input type="hidden" name="bundle_index" :value="selectedIndex">
                            <input type="hidden" name="selected_size" :value="selectedSize">
                            <input type="hidden" name="selected_color" :value="selectedColor">

                            <div class="row g-4">
                                {{-- Left Column: Bundle + Customer Details --}}
                                <div class="col-12 col-lg-7 d-flex flex-column gap-4">
                                    <div>
                                        <div class="fw-bold mb-2 d-flex align-items-center gap-2">
                                            <span class="badge rounded-circle" style="background-color: var(--tpl-primary, #4f46e5);">১</span>
                                            <span>প্যাকেজ / পরিমাণ নির্বাচন করুন</span>
                                        </div>

                                        <div class="d-flex flex-column gap-2">
                                            <template x-for="(bundle, idx) in bundles" :key="idx">
                                                <label class="bundle-card border rounded-3 p-3 d-flex align-items-center justify-content-between gap-2 cursor-pointer"
                                                       :class="selectedIndex === idx ? 'border-primary bg-primary-subtle shadow-sm' : 'bg-white'">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <input type="radio" class="form-check-input mt-0" name="bundle_choice" :value="idx" x-model.number="selectedIndex">
                                                        <div>
                                                            <div class="fw-semibold" x-text="bundle.label"></div>
                                                            <div class="d-flex flex-wrap gap-1 mt-1">
                                                                <span class="badge bg-dark-subtle text-dark small" x-show="bundle.badge" x-text="bundle.badge"></span>
                                                                <span class="badge bg-success-subtle text-success small" x-show="bundle.free_delivery">ফ্রি ডেলিভারি</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="fw-bold fs-5 text-nowrap" x-text="'৳' + Number(bundle.price).toLocaleString()"></div>
                                                </label>
                                            </template>
                                        </div>
                                    </div>

                                    <div x-show="selectedSize || selectedColor" x-cloak class="alert alert-light border py-2 px-3 small mb-0 d-flex align-items-center gap-3">
                                        <i class="bi bi-check2-square text-primary"></i>
                                        <span>নির্বাচিত ভ্যারিয়েন্ট: <strong x-text="[selectedSize, selectedColor].filter(Boolean).join(' / ')"></strong></span>
                                    </div>

                                    <div class="d-flex flex-column gap-3">
                                        <div class="fw-bold d-flex align-items-center gap-2">
                                            <span class="badge rounded-circle" style="background-color: var(--tpl-primary, #4f46e5);">২</span>
                                            <span>আপনার তথ্য দিন</span>
                                        </div>

                                        <div>
                                            <label class="form-label fw-medium">আপনার নাম <span class="text-danger">*</span></label>
                                            <input type="text"
                                                   name="customer_name"
                                                   x-model="customerName"
                                                   class="form-control form-control-lg"
                                                   placeholder="আপনার সম্পূর্ণ নাম লিখুন"
                                                   required>
                                        </div>

                                        <div>
                                            <label class="form-label fw-medium">মোবাইল নম্বর (১১ ডিজিট) <span class="text-danger">*</span></label>
                                            <input type="tel"
                                                   name="customer_phone"
                                                   x-model="customerPhone"
                                                   @input.debounce.800ms="maybeCaptureLead()"
                                                   class="form-control form-control-lg"
                                                   placeholder="017XXXXXXXX"
                                                   required>
                                        </div>

                                        <template x-if="isDigital">
                                            <div class="alert alert-info small mb-0 d-flex align-items-start gap-2">
                                                <i class="bi bi-cloud-arrow-down-fill fs-5"></i>
                                                <div>
                                                    <div class="fw-bold">ইনস্ট্যান্ট ডিজিটাল ডেলিভারি মোড</div>
                                                    <div>অর্ডার কনফার্ম হলেই আপনার মোবাইল নম্বর/হোয়াটসঅ্যাপে ডাউনলোড লিংক পাঠানো হবে। কোনো শিপিং ঠিকানা বা ডেলিভারি চার্জ লাগবে না।</div>
                                                </div>
                                            </div>
                                        </template>

                                        <template x-if="!isDigital">
                                            <div class="d-flex flex-column gap-3">
                                                <div>
                                                    <label class="form-label fw-medium">সম্পূর্ণ ডেলিভারি ঠিকানা <span class="text-danger">*</span></label>
                                                    <textarea name="customer_address"
                                                              x-model="customerAddress"
                                                              rows="2"
                                                              class="form-control"
                                                              placeholder="বাসা নং, রোড, এলাকা ও জেলার নাম লিখুন"
                                                              required></textarea>
                                                </div>

                                                <div>
                                                    <label class="form-label fw-medium">ডেলিভারি জোন নির্বাচন করুন</label>
                                                    <div class="row g-2">
                                                        <div class="col-12 col-sm-6">
                                                            <label class="border rounded-3 p-2 px-3 d-flex align-items-center justify-content-between"
                                                                   :class="deliveryZone === 'inside_dhaka' ? 'border-primary bg-primary-subtle' : 'bg-white'">
                                                                <span class="d-flex align-items-center gap-2 small fw-medium">
                                                                    <input type="radio" class="form-check-input mt-0" name="delivery_zone" value="inside_dhaka" x-model="deliveryZone">
                                                                    <span>ঢাকার ভেতরে</span>
                                                                </span>
                                                                <span class="small fw-bold" x-text="activeBundle?.free_delivery ? 'ফ্রি' : ('৳' + insideFee)"></span>
                                                            </label>
                                                        </div>
                                                        <div class="col-12 col-sm-6">
                                                            <label class="border rounded-3 p-2 px-3 d-flex align-items-center justify-content-between"
                                                                   :class="deliveryZone === 'outside_dhaka' ? 'border-primary bg-primary-subtle' : 'bg-white'">
                                                                <span class="d-flex align-items-center gap-2 small fw-medium">
                                                                    <input type="radio" class="form-check-input mt-0" name="delivery_zone" value="outside_dhaka" x-model="deliveryZone">
                                                                    <span>ঢাকার বাইরে</span>
                                                                </span>
                                                                <span class="small fw-bold" x-text="activeBundle?.free_delivery ? 'ফ্রি' : ('৳' + outsideFee)"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                {{-- Right Column: Order Summary --}}
                                <div class="col-12 col-lg-5">
                                    <div class="bg-light border rounded-4 p-4 h-100 d-flex flex-column justify-content-between gap-3">
                                        <div>
                                            <h3 class="h6 fw-bold mb-3 pb-2 border-bottom">অর্ডার সামারি</h3>

                                            <div class="d-flex flex-column gap-2 small">
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-secondary">নির্বাচিত প্যাক:</span>
                                                    <span class="fw-semibold text-end" x-text="activeBundle?.label"></span>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-secondary">সাবটোটাল:</span>
                                                    <span class="fw-semibold" x-text="'৳' + subtotal.toLocaleString()"></span>
                                                </div>
                                                <div class="d-flex justify-content-between" x-show="!isDigital">
                                                    <span class="text-secondary">ডেলিভারি চার্জ:</span>
                                                    <span class="fw-semibold text-success" x-text="deliveryCharge === 0 ? 'ফ্রি (৳0)' : ('৳' + deliveryCharge)"></span>
                                                </div>
                                                <hr class="my-2">
                                                <div class="d-flex justify-content-between align-items-center fs-5 fw-bold">
                                                    <span>সর্বমোট মূল্য:</span>
                                                    <span style="color: var(--tpl-primary, #4f46e5);" x-text="'৳' + totalAmount.toLocaleString()"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-column gap-2">
                                            <div x-show="orderMessage"
                                                 x-cloak
                                                 class="alert alert-success border-success-subtle shadow-sm small py-2 px-3 mb-1 d-flex align-items-start gap-2"
                                                 role="status">
                                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                                <span x-text="orderMessage"></span>
                                            </div>

                                            <button type="submit"
                                                    class="btn btn-lg w-100 fw-bold py-3 border-0 shadow-sm btn-cta-pulse d-flex align-items-center justify-content-center gap-2"
                                                    style="background-color: var(--tpl-primary, #4f46e5); color: #ffffff;">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <span x-text="(@js($block['cta_text'] ?? 'অর্ডার কনফার্ম করুন')) + ' — ৳' + totalAmount.toLocaleString()"></span>
                                            </button>

                                            @if(!empty($block['whatsapp_number']))
                                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $block['whatsapp_number']) }}"
                                                   target="_blank"
                                                   rel="noopener"
                                                   class="btn btn-outline-success w-100 d-flex align-items-center justify-content-center gap-2">
                                                    <i class="bi bi-whatsapp"></i>
                                                    <span>WhatsApp-এ সরাসরি পরামর্শ নিন</span>
                                                </a>
                                            @endif

                                            <div class="text-center small text-secondary mt-1">
                                                <i class="bi bi-shield-lock-fill text-success me-1"></i>
                                                {{ $isDigital ? 'নিরাপদ ও তাৎক্ষণিক ডেলিভারি' : '১০০% নিরাপদ ক্যাশ-অন-ডেলিভারি' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
