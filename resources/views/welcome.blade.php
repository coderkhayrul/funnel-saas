@extends('layouts.app')

@section('title', config('app.name', 'FunnelSaaS') . ' — বাংলাদেশের সেরা সিঙ্গেল-প্রোডাক্ট ফানেল বিল্ডার')

@section('content')
    {{-- Hero Section --}}
    <section class="py-5 bg-white border-bottom">
        <div class="container py-lg-5">
            <div class="row align-items-center gy-4">
                <div class="col-12 col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span>৩০ সেকেন্ডে আপনার অনলাইন স্টোর তৈরি করুন</span>
                    </div>
                    <h1 class="display-5 fw-bold lh-sm mb-3">
                        হাই-কনভার্টিং বাংলা <span class="text-primary">ল্যান্ডিং পেজ</span> ও ওয়ান-স্টেপ ক্যাশ-অন-ডেলিভারি চেকআউট
                    </h1>
                    <p class="lead text-secondary mb-4">
                        ফেসবুক ও টিকটক বিজ্ঞাপন থেকে সরাসরি অর্ডার কনফার্ম করুন। ইনকমপ্লিট লিড ক্যাপচার, ফ্রড চেকার, স্টেডফাস্ট/পাঠাও অটো-বুকিং এবং প্রফিট অ্যানালিটিক্স—সব এক প্ল্যাটফর্মে।
                    </p>
                    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-3 mb-4">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg d-flex align-items-center justify-content-center gap-2 px-4">
                            <i class="bi bi-rocket-takeoff-fill"></i>
                            <span>ফ্রি স্টোর খুলুন (&#2547;৫০ বোনাস)</span>
                        </a>
                        <a href="#pricing" class="btn btn-outline-secondary btn-lg d-flex align-items-center justify-content-center gap-2 px-4">
                            <i class="bi bi-calculator"></i>
                            <span>খরচ হিসাব করুন</span>
                        </a>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-4 text-secondary small">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>ক্রেডিট কার্ড প্রয়োজন নেই</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>১৫টি রেডি বাংলা টেমপ্লেট</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span>সাবডোমেইন ও কাস্টম ডোমেইন</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="card border-0 shadow-lg overflow-hidden">
                        <div class="card-header bg-dark text-white py-3 d-flex align-items-center justify-content-between">
                            <span class="fw-semibold d-flex align-items-center gap-2">
                                <i class="bi bi-speedometer2 text-primary"></i>
                                <span>লাইভ স্টোর প্রিভিউ</span>
                            </span>
                            <span class="badge bg-success">Instant Active</span>
                        </div>
                        <div class="card-body p-4 bg-light">
                            <div class="d-flex flex-column gap-3">
                                <div class="bg-white rounded p-3 border d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-primary-subtle text-primary p-2 fs-5"><i class="bi bi-gift-fill"></i></span>
                                        <div>
                                            <div class="fw-semibold">সাইনআপ ওয়ালেট বোনাস</div>
                                            <div class="small text-secondary">প্রথম ৫০টি অর্ডার সম্পূর্ণ ফ্রি</div>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-success fs-5">&#2547;৫০</span>
                                </div>
                                <div class="bg-white rounded p-3 border d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-warning-subtle text-warning p-2 fs-5"><i class="bi bi-telephone-inbound-fill"></i></span>
                                        <div>
                                            <div class="fw-semibold">ইনকমপ্লিট লিড ক্যাপচার</div>
                                            <div class="small text-secondary">ফোন নম্বর দিলেই অটো সেভ</div>
                                        </div>
                                    </div>
                                    <span class="badge bg-warning text-dark">Auto</span>
                                </div>
                                <div class="bg-white rounded p-3 border d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-info-subtle text-info p-2 fs-5"><i class="bi bi-truck"></i></span>
                                        <div>
                                            <div class="fw-semibold">কুরিয়ার ও ফ্রড গার্ড</div>
                                            <div class="small text-secondary">Steadfast, Pathao, RedX</div>
                                        </div>
                                    </div>
                                    <span class="badge bg-info text-dark">1-Click</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="py-5">
        <div class="container py-lg-4">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-primary-subtle text-primary mb-2">স্মার্ট ই-কমার্স অটোমেশন</span>
                    <h2 class="fw-bold mb-2">সেলস বাড়াতে প্রয়োজনীয় সব ফিচার</h2>
                    <p class="text-secondary mb-0">
                        বাংলাদেশের ক্যাশ-অন-ডেলিভারি ব্যবসার বাস্তব সমস্যার সমাধান করতে তৈরি।
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 d-flex flex-column gap-3">
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 p-3 align-self-start">
                                <i class="bi bi-lightning-fill fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-0">১-স্টেপ বাংলা চেকআউট</h3>
                            <p class="text-secondary mb-0">
                                কার্ট বা লগইন ছাড়াই কাস্টমার এক পেজে নাম, ফোন, ঠিকানা ও ডেলিভারি জোন নির্বাচন করে অর্ডার কনফার্ম করবে।
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 d-flex flex-column gap-3">
                            <div class="d-inline-flex align-items-center justify-content-center bg-warning-subtle text-warning rounded-3 p-3 align-self-start">
                                <i class="bi bi-person-lines-fill fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-0">ইনকমপ্লিট অর্ডার রিকভারি</h3>
                            <p class="text-secondary mb-0">
                                ফর্ম পূরণ না করেই কাস্টমার বেরিয়ে গেলে ১১ ডিজিটের মোবাইল নম্বর সাথে সাথে লিড হিসেবে ড্যাশবোর্ডে সেভ হবে।
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 d-flex flex-column gap-3">
                            <div class="d-inline-flex align-items-center justify-content-center bg-success-subtle text-success rounded-3 p-3 align-self-start">
                                <i class="bi bi-shield-lock-fill fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-0">সার্ভার-সাইড ট্র্যাকিং ও ফ্রড চেক</h3>
                            <p class="text-secondary mb-0">
                                Meta CAPI, TikTok Events API এবং কুরিয়ার ডেলিভারি রেশিও চেক করে ফেক অর্ডার থেকে আপনার ব্যবসা সুরক্ষিত রাখুন।
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive Pricing Calculator Section --}}
    <section id="pricing" class="py-5 bg-white border-top border-bottom"
             x-data="{
                 monthlyOrders: 300,
                 baseFee: 99,
                 perOrderFee: 1,
                 get orderFeeTotal() { return this.monthlyOrders * this.perOrderFee; },
                 get totalMonthly() { return this.baseFee + this.orderFeeTotal; },
                 get effectivePerOrder() { return this.monthlyOrders > 0 ? (this.totalMonthly / this.monthlyOrders).toFixed(2) : '0.00'; }
             }">
        <div class="container py-lg-4">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-success-subtle text-success mb-2">স্বচ্ছ পে-অ্যাজ-ইউ-গো প্রাইসিং</span>
                    <h2 class="fw-bold mb-2">মাত্র &#2547;৯৯/মাস + &#2547;১/অর্ডার</h2>
                    <p class="text-secondary mb-0">
                        বড় অংকের মাসিক সাবস্ক্রিপশন নয়—অর্ডার আসলেই মাত্র &#2547;১ চার্জ হবে। সাইনআপে পাচ্ছেন &#2547;৫০ ফ্রি বোনাস!
                    </p>
                </div>
            </div>

            <div class="row justify-content-center g-4 align-items-stretch">
                <div class="col-12 col-lg-7">
                    <div class="card h-100 border-primary shadow-sm">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column justify-content-between gap-4">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <label for="orderSlider" class="form-label fw-bold mb-0 fs-5">
                                        মাসিক আনুমানিক অর্ডার সংখ্যা
                                    </label>
                                    <span class="badge bg-primary fs-6 px-3 py-2" x-text="monthlyOrders + ' অর্ডার'"></span>
                                </div>

                                <input id="orderSlider"
                                       type="range"
                                       class="form-range"
                                       min="10"
                                       max="5000"
                                       step="10"
                                       x-model.number="monthlyOrders">

                                <div class="d-flex justify-content-between small text-secondary mt-1">
                                    <span>১০ অর্ডার</span>
                                    <span>১,০০০ অর্ডার</span>
                                    <span>২,৫০০ অর্ডার</span>
                                    <span>৫,০০০ অর্ডার</span>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-sm-4">
                                    <div class="border rounded p-3 bg-light h-100">
                                        <div class="small text-secondary mb-1">প্ল্যাটফর্ম ফি</div>
                                        <div class="h4 fw-bold mb-0">&#2547;৯৯</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="border rounded p-3 bg-light h-100">
                                        <div class="small text-secondary mb-1">অর্ডার ফি (&#2547;১/অর্ডার)</div>
                                        <div class="h4 fw-bold mb-0" x-text="'&#2547;' + orderFeeTotal"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="border border-primary rounded p-3 bg-primary-subtle h-100">
                                        <div class="small text-primary fw-semibold mb-1">প্রতি অর্ডার গড় খরচ</div>
                                        <div class="h4 fw-bold text-primary mb-0" x-text="'&#2547;' + effectivePerOrder"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="card h-100 bg-dark text-white border-0 shadow-sm">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column justify-content-between gap-4">
                            <div>
                                <span class="badge bg-warning text-dark mb-3">Total Estimated Monthly Cost</span>
                                <div class="display-4 fw-bold mb-2" x-text="'&#2547;' + totalMonthly"></div>
                                <p class="text-white-50 mb-4">
                                    bKash, Nagad অথবা UddoktaPay দিয়ে যেকোনো সময় ওয়ালেট রিচার্জ করুন। নতুন একাউন্টে &#2547;৫০ ওয়েলকাম বোনাস ফ্রি!
                                </p>
                                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                                    <li class="d-flex align-items-center gap-2">
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                        <span>আনলিমিটেড প্রোডাক্ট ও ল্যান্ডিং পেজ</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2">
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                        <span>ফ্রি সাবডোমেইন ও কাস্টম ডোমেইন সাপোর্ট</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2">
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                        <span>হাই-স্পিড Redis পেজ ক্যাশিং</span>
                                    </li>
                                </ul>
                            </div>

                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center gap-2">
                                <span>এখনই শুরু করুন (&#2547;৫০ বোনাসসহ)</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 15 Bangla Templates Preview Grid --}}
    <section id="templates" class="py-5">
        <div class="container py-lg-4">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-info-subtle text-info mb-2">১৫টি ইউনিক ইন্ডাস্ট্রি টেমপ্লেট</span>
                    <h2 class="fw-bold mb-2">১-ক্লিকে ইম্পোর্টযোগ্য বাংলা ল্যান্ডিং টেমপ্লেট</h2>
                    <p class="text-secondary mb-0">
                        ফ্যাশন, হেলথ, গ্যাজেট, কিচেন ও ডিজিটাল প্রোডাক্টের জন্য আলাদা কালার থিম ও কনভার্শন সেকশন।
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($templates as $index => $template)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm overflow-hidden">
                            <div class="card-header {{ $template['palette'] }} py-3 d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2 fw-semibold">
                                    <i class="bi {{ $template['icon'] }} fs-5"></i>
                                    <span>{{ $template['category'] }}</span>
                                </span>
                                <span class="badge bg-white text-dark">#{{ $index + 1 }}</span>
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between gap-3">
                                <div>
                                    <h3 class="h5 fw-bold mb-1">{{ $template['name'] }}</h3>
                                    <p class="text-secondary small mb-0">{{ $template['desc'] }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top small">
                                    <code class="text-primary">{{ $template['slug'] }}</code>
                                    <span class="text-success fw-medium d-flex align-items-center gap-1">
                                        <i class="bi bi-phone"></i>
                                        <span>Mobile-First</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ Accordion Section --}}
    <section id="faq" class="py-5 bg-white border-top">
        <div class="container py-lg-4">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-12 col-lg-8">
                    <span class="badge bg-secondary-subtle text-secondary mb-2">সচরাচর জিজ্ঞাসা</span>
                    <h2 class="fw-bold mb-2">সাধারণ প্রশ্ন ও উত্তর (FAQ)</h2>
                    <p class="text-secondary mb-0">প্ল্যাটফর্ম ব্যবহার, বিলিং এবং ডেলিভারি ইন্টিগ্রেশন সম্পর্কে জানুন।</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <div class="accordion shadow-sm" id="faqAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHeadingOne">
                                <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne" aria-expanded="true" aria-controls="faqCollapseOne">
                                    স্টোর তৈরি করতে কত সময় লাগে?
                                </button>
                            </h3>
                            <div id="faqCollapseOne" class="accordion-collapse collapse show" aria-labelledby="faqHeadingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary">
                                    মাত্র ৩০ সেকেন্ড! রেজিস্ট্রেশন করার সাথে সাথেই আপনার সাবডোমেইন, &#2547;৫০ ওয়ালেট বোনাস এবং একটি স্টার্টার প্রোডাক্ট ও ফানেল পেজ অটোমেটিক তৈরি হয়ে যায়।
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHeadingTwo">
                                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                                    ওয়ালেট ব্যালেন্স কীভাবে কাজ করে?
                                </button>
                            </h3>
                            <div id="faqCollapseTwo" class="accordion-collapse collapse" aria-labelledby="faqHeadingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary">
                                    প্রতিটি নতুন অর্ডারের জন্য আপনার প্রিপেইড ওয়ালেট থেকে মাত্র &#2547;১.০০ (অথবা কাস্টম রেট) অটোমেটিক কাটা হয়। bKash, Nagad বা UddoktaPay দিয়ে যেকোনো সময় রিচার্জ করতে পারবেন।
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHeadingThree">
                                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree" aria-expanded="false" aria-controls="faqCollapseThree">
                                    নিজের কাস্টম ডোমেইন যুক্ত করা যাবে কি?
                                </button>
                            </h3>
                            <div id="faqCollapseThree" class="accordion-collapse collapse" aria-labelledby="faqHeadingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary">
                                    হ্যাঁ, আপনি ফ্রি সাবডোমেইনের পাশাপাশি আপনার নিজের <code>.com</code> বা <code>.com.bd</code> কাস্টম ডোমেইন কানেক্ট করতে পারবেন।
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHeadingFour">
                                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFour" aria-expanded="false" aria-controls="faqCollapseFour">
                                    কুরিয়ার ও পিক্সেল ট্র্যাকিং সুবিধা কি আছে?
                                </button>
                            </h3>
                            <div id="faqCollapseFour" class="accordion-collapse collapse" aria-labelledby="faqHeadingFour" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary">
                                    হ্যাঁ, Steadfast, Pathao ও RedX কুরিয়ার API ইন্টিগ্রেশন এবং Meta CAPI, TikTok Events API ও GA4 সার্ভার-সাইড ট্র্যাকিং বিল্ট-ইন রয়েছে।
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
