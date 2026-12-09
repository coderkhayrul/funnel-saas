@extends('layouts.admin')

@section('title', 'Central Site CMS')
@section('page-title', 'Central SaaS Landing Page CMS')

@section('content')
    @php
        $hero = $cms['brand_hero'];
        $steps = $cms['steps'];
        $features = $cms['features'];
        $pricing = $cms['pricing'];
        $testimonials = $cms['testimonials'];
        $faqs = $cms['faqs'];
        $contact = $cms['contact'];
    @endphp

    <div class="row g-4" x-data="{ tab: @js($activeTab) }">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">হোমপেজ ও ব্র্যান্ড কন্টেন্ট ম্যানেজমেন্ট (Dynamic CMS)</h2>
                        <p class="text-secondary small mb-0">
                            এখান থেকে পরিবর্তন করলেই Redis ক্যাশ রিসেট হয়ে সেন্ট্রাল হোমপেজে (<code>{{ url('/') }}</code>) সাথে সাথে আপডেট হবে।
                        </p>
                    </div>
                    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-outline-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>লাইভ সাইট দেখুন</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12">
            <ul class="nav nav-pills gap-2 bg-white p-2 rounded-3 shadow-sm border flex-nowrap overflow-x-auto">
                <li class="nav-item">
                    <button type="button" class="nav-link d-flex align-items-center gap-2 text-nowrap" :class="tab === 'hero' ? 'active' : 'text-dark'" @click="tab = 'hero'">
                        <i class="bi bi-stars"></i>
                        <span>১. ব্র্যান্ড ও হিরো</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link d-flex align-items-center gap-2 text-nowrap" :class="tab === 'features' ? 'active' : 'text-dark'" @click="tab = 'features'">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>২. স্টেপ ও ফিচার</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link d-flex align-items-center gap-2 text-nowrap" :class="tab === 'pricing' ? 'active' : 'text-dark'" @click="tab = 'pricing'">
                        <i class="bi bi-calculator"></i>
                        <span>৩. প্রাইসিং ও ক্যালকুলেটর</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link d-flex align-items-center gap-2 text-nowrap" :class="tab === 'social' ? 'active' : 'text-dark'" @click="tab = 'social'">
                        <i class="bi bi-chat-quote-fill"></i>
                        <span>৪. টেস্টিমোনিয়াল ও FAQ</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link d-flex align-items-center gap-2 text-nowrap" :class="tab === 'contact' ? 'active' : 'text-dark'" @click="tab = 'contact'">
                        <i class="bi bi-whatsapp"></i>
                        <span>৫. যোগাযোগ ও ফুটার</span>
                    </button>
                </li>
            </ul>
        </div>

        {{-- Tab 1: Brand & Hero --}}
        <div class="col-12" x-show="tab === 'hero'" x-cloak>
            <form method="POST" action="{{ route('admin.cms.hero.update', [], false) }}" enctype="multipart/form-data" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-header bg-white py-3">
                    <h3 class="h6 fw-bold mb-0">Tab 1 — Brand, Announcement Bar & Hero Mockup</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Site Brand Name</label>
                            <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $hero['site_name']) }}" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Site Logo (PNG/SVG/WEBP)</label>
                            <input type="file" name="logo_file" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                            @if(!empty($hero['logo_path']))
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <img src="{{ asset($hero['logo_path']) }}" alt="Site Logo" class="border rounded p-1 bg-white" style="height: 36px;">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="removeLogo" name="remove_logo" value="1">
                                        <label class="form-check-label small text-danger" for="removeLogo">রিমুভ করুন</label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Hero Mockup Image</label>
                            <input type="file" name="hero_image_file" class="form-control" accept=".png,.jpg,.jpeg,.webp">
                            @if(!empty($hero['hero_image_path']))
                                <div class="mt-2 small text-secondary d-flex align-items-center gap-2">
                                    <img src="{{ asset($hero['hero_image_path']) }}" alt="Hero Preview" class="rounded border" style="height: 40px; width: 64px; object-fit: cover;">
                                    <code class="text-truncate">{{ $hero['hero_image_path'] }}</code>
                                </div>
                            @endif
                        </div>

                        <div class="col-12">
                            <div class="p-3 bg-light border rounded d-flex flex-column flex-md-row align-items-md-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="announcementEnabled" name="announcement_enabled" value="1" @checked(!empty($hero['announcement_enabled']))>
                                    <label class="form-check-label fw-semibold" for="announcementEnabled">Top Announcement Bar Active</label>
                                </div>
                                <input type="text" name="announcement_text" class="form-control" value="{{ old('announcement_text', $hero['announcement_text']) }}" placeholder="Announcement banner text...">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Hero Top Badge</label>
                            <input type="text" name="hero_badge" class="form-control" value="{{ old('hero_badge', $hero['hero_badge']) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Primary CTA Button Text</label>
                            <input type="text" name="primary_cta_text" class="form-control" value="{{ old('primary_cta_text', $hero['primary_cta_text']) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Hero Main Headline</label>
                            <input type="text" name="hero_headline" class="form-control" value="{{ old('hero_headline', $hero['hero_headline']) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Hero Subtitle</label>
                            <textarea name="hero_subtitle" rows="3" class="form-control" required>{{ old('hero_subtitle', $hero['hero_subtitle']) }}</textarea>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <h4 class="h6 fw-bold mb-2">3 Trust Counters</h4>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold">Counter 1 Value & Label</label>
                            <div class="input-group">
                                <input type="text" name="trust_stores_value" class="form-control" value="{{ old('trust_stores_value', $hero['trust_stores_value']) }}" required>
                                <input type="text" name="trust_stores_label" class="form-control" value="{{ old('trust_stores_label', $hero['trust_stores_label']) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold">Counter 2 Value & Label</label>
                            <div class="input-group">
                                <input type="text" name="trust_orders_value" class="form-control" value="{{ old('trust_orders_value', $hero['trust_orders_value']) }}" required>
                                <input type="text" name="trust_orders_label" class="form-control" value="{{ old('trust_orders_label', $hero['trust_orders_label']) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold">Counter 3 Value & Label</label>
                            <div class="input-group">
                                <input type="text" name="trust_success_value" class="form-control" value="{{ old('trust_success_value', $hero['trust_success_value']) }}" required>
                                <input type="text" name="trust_success_label" class="form-control" value="{{ old('trust_success_label', $hero['trust_success_label']) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Brand & Hero
                    </button>
                </div>
            </form>
        </div>

        {{-- Tab 2: Steps & Features --}}
        <div class="col-12" x-show="tab === 'features'" x-cloak>
            <form method="POST" action="{{ route('admin.cms.features.update', [], false) }}" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-header bg-white py-3">
                    <h3 class="h6 fw-bold mb-0">Tab 2 — 3-Step Onboarding & 6 Core Feature Cards</h3>
                </div>
                <div class="card-body">
                    <h4 class="h6 fw-bold text-primary mb-3">3 Onboarding Steps</h4>
                    <div class="row g-3 mb-4">
                        @foreach($steps as $i => $step)
                            <div class="col-12 col-lg-4">
                                <div class="p-3 bg-light border rounded h-100 d-flex flex-column gap-2">
                                    <div class="small fw-bold text-secondary">Step #{{ $i + 1 }}</div>
                                    <input type="text" name="steps[{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $step['icon'] ?? 'bi-check-circle-fill' }}" placeholder="Bootstrap Icon (e.g. bi-rocket-takeoff-fill)">
                                    <input type="text" name="steps[{{ $i }}][title]" class="form-control form-control-sm" value="{{ $step['title'] }}" placeholder="Step Title" required>
                                    <textarea name="steps[{{ $i }}][desc]" rows="2" class="form-control form-control-sm" placeholder="Step Description" required>{{ $step['desc'] }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <h4 class="h6 fw-bold text-primary mb-3">6 Core Feature Cards</h4>
                    <div class="row g-3">
                        @foreach($features as $i => $feature)
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="p-3 bg-light border rounded h-100 d-flex flex-column gap-2">
                                    <div class="small fw-bold text-secondary">Feature #{{ $i + 1 }}</div>
                                    <input type="text" name="features[{{ $i }}][icon]" class="form-control form-control-sm" value="{{ $feature['icon'] ?? 'bi-stars' }}" placeholder="bi-lightning-charge-fill">
                                    <input type="text" name="features[{{ $i }}][title]" class="form-control form-control-sm" value="{{ $feature['title'] }}" placeholder="Feature Title" required>
                                    <textarea name="features[{{ $i }}][desc]" rows="2" class="form-control form-control-sm" placeholder="Feature Description" required>{{ $feature['desc'] }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Steps & Features
                    </button>
                </div>
            </form>
        </div>

        {{-- Tab 3: Pricing & Calculator Defaults --}}
        <div class="col-12" x-show="tab === 'pricing'" x-cloak>
            <form method="POST" action="{{ route('admin.cms.pricing.update', [], false) }}" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-header bg-white py-3">
                    <h3 class="h6 fw-bold mb-0">Tab 3 — Pricing Plan & Interactive Calculator Defaults</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Plan Title</label>
                            <input type="text" name="plan_title" class="form-control" value="{{ old('plan_title', $pricing['plan_title']) }}" required>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label fw-semibold">Monthly Fee (&#2547;)</label>
                            <input type="number" step="0.01" min="0" name="monthly_fee" class="form-control" value="{{ old('monthly_fee', $pricing['monthly_fee']) }}" required>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label fw-semibold">Per-Order Fee (&#2547;)</label>
                            <input type="number" step="0.01" min="0" name="per_order_fee" class="form-control" value="{{ old('per_order_fee', $pricing['per_order_fee']) }}" required>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label fw-semibold">Trial Bonus (&#2547;)</label>
                            <input type="number" step="0.01" min="0" name="trial_bonus" class="form-control" value="{{ old('trial_bonus', $pricing['trial_bonus']) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Bulleted Plan Features (One feature per line)</label>
                            <textarea name="features_lines" rows="6" class="form-control" required>{{ old('features_lines', implode("\n", $pricing['features_list'] ?? [])) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Pricing Settings
                    </button>
                </div>
            </form>
        </div>

        {{-- Tab 4: Dynamic Testimonials & FAQ --}}
        <div class="col-12" x-show="tab === 'social'" x-cloak
             x-data="{
                 testimonials: @js($testimonials),
                 faqs: @js($faqs),
                 addTestimonial() {
                     this.testimonials.push({ name: '', store_name: '', avatar: 'images/demo/avatar-1.png', rating: 5, quote: '' });
                 },
                 removeTestimonial(index) {
                     this.testimonials.splice(index, 1);
                 },
                 addFaq() {
                     this.faqs.push({ question: '', answer: '' });
                 },
                 removeFaq(index) {
                     this.faqs.splice(index, 1);
                 }
             }">
            <form method="POST" action="{{ route('admin.cms.social.update', [], false) }}" enctype="multipart/form-data" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h3 class="h6 fw-bold mb-0">Tab 4 — Merchant Testimonials & FAQ Repeater</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="h6 fw-bold text-primary mb-0">Merchant Testimonials</h4>
                        <button type="button" class="btn btn-sm btn-outline-primary" @click="addTestimonial()">
                            <i class="bi bi-plus-circle me-1"></i> Add Testimonial
                        </button>
                    </div>

                    <div class="row g-3 mb-4">
                        <template x-for="(item, idx) in testimonials" :key="'t-' + idx">
                            <div class="col-12 col-lg-4">
                                <div class="p-3 bg-light border rounded h-100 d-flex flex-column gap-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="badge bg-secondary" x-text="'Review #' + (idx + 1)"></span>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" @click="removeTestimonial(idx)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <input type="hidden" :name="`testimonials[${idx}][existing_avatar]`" :value="item.avatar">
                                    <input type="text" :name="`testimonials[${idx}][name]`" x-model="item.name" class="form-control form-control-sm" placeholder="Merchant Name" required>
                                    <input type="text" :name="`testimonials[${idx}][store_name]`" x-model="item.store_name" class="form-control form-control-sm" placeholder="Store Name">
                                    <div class="row g-2">
                                        <div class="col-5">
                                            <select :name="`testimonials[${idx}][rating]`" x-model="item.rating" class="form-select form-select-sm">
                                                <option value="5">5 Stars</option>
                                                <option value="4">4 Stars</option>
                                                <option value="3">3 Stars</option>
                                            </select>
                                        </div>
                                        <div class="col-7">
                                            <input type="file" :name="`testimonial_avatars[${idx}]`" class="form-control form-control-sm" accept=".png,.jpg,.jpeg,.webp">
                                        </div>
                                    </div>
                                    <textarea :name="`testimonials[${idx}][quote]`" x-model="item.quote" rows="3" class="form-control form-control-sm" placeholder="Merchant Quote..." required></textarea>
                                </div>
                            </div>
                        </template>
                    </div>

                    <hr>

                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="h6 fw-bold text-primary mb-0">FAQ Items</h4>
                        <button type="button" class="btn btn-sm btn-outline-primary" @click="addFaq()">
                            <i class="bi bi-plus-circle me-1"></i> Add FAQ
                        </button>
                    </div>

                    <div class="row g-3">
                        <template x-for="(faq, idx) in faqs" :key="'f-' + idx">
                            <div class="col-12 col-md-6">
                                <div class="p-3 bg-light border rounded h-100 d-flex flex-column gap-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="badge bg-dark" x-text="'FAQ #' + (idx + 1)"></span>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" @click="removeFaq(idx)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <input type="text" :name="`faqs[${idx}][question]`" x-model="faq.question" class="form-control form-control-sm" placeholder="Question" required>
                                    <textarea :name="`faqs[${idx}][answer]`" x-model="faq.answer" rows="3" class="form-control form-control-sm" placeholder="Answer" required></textarea>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Testimonials & FAQs
                    </button>
                </div>
            </form>
        </div>

        {{-- Tab 5: Contact, WhatsApp & Footer --}}
        <div class="col-12" x-show="tab === 'contact'" x-cloak>
            <form method="POST" action="{{ route('admin.cms.contact.update', [], false) }}" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-header bg-white py-3">
                    <h3 class="h6 fw-bold mb-0">Tab 5 — Support Contact, WhatsApp Floating Button & Footer</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Support Phone</label>
                            <input type="text" name="support_phone" class="form-control" value="{{ old('support_phone', $contact['support_phone']) }}" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">WhatsApp Number (With Country Code)</label>
                            <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $contact['whatsapp_number']) }}" placeholder="8801700000000" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Support Email</label>
                            <input type="email" name="support_email" class="form-control" value="{{ old('support_email', $contact['support_email']) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">WhatsApp Pre-Filled Chat Greeting</label>
                            <input type="text" name="whatsapp_greeting" class="form-control" value="{{ old('whatsapp_greeting', $contact['whatsapp_greeting'] ?? '') }}">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Office Address</label>
                            <input type="text" name="office_address" class="form-control" value="{{ old('office_address', $contact['office_address']) }}" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold">Facebook Page URL</label>
                            <input type="text" name="facebook_url" class="form-control" value="{{ old('facebook_url', $contact['facebook_url']) }}">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold">YouTube Channel URL</label>
                            <input type="text" name="youtube_url" class="form-control" value="{{ old('youtube_url', $contact['youtube_url']) }}">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Footer About Description</label>
                            <textarea name="footer_about" rows="2" class="form-control" required>{{ old('footer_about', $contact['footer_about']) }}</textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Footer Copyright Text</label>
                            <textarea name="footer_copyright" rows="2" class="form-control" required>{{ old('footer_copyright', $contact['footer_copyright']) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end py-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Save Contact & Footer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
