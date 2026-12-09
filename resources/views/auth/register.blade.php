@extends('layouts.app')

@section('title', '৩০ সেকেন্ডে ফ্রি স্টোর খুলুন — ' . config('app.name', 'FunnelSaaS'))

@section('content')
    <section class="py-5">
        <div class="container py-lg-3">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-6">
                    <div class="card border-0 shadow-sm"
                         x-data="{
                             storeName: @js(old('store_name', '')),
                             centralDomain: @js(config('app.central_domain', 'funnel-saas.localhost')),
                             get slugPreview() {
                                 const slug = this.storeName
                                     .toLowerCase()
                                     .trim()
                                     .replace(/[^a-z0-9\s-]/g, '')
                                     .replace(/\s+/g, '-')
                                     .replace(/-+/g, '-')
                                     .replace(/^-|-$/g, '');
                                 return slug || 'yourstore';
                             }
                         }">
                        <div class="card-body p-4 p-lg-5">
                            <div class="text-center mb-4">
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 mb-2">
                                    <i class="bi bi-gift-fill me-1"></i> &#2547;৫০.০০ সাইনআপ বোনাস ফ্রি
                                </span>
                                <h1 class="h3 fw-bold mb-1">৩০ সেকেন্ডে স্টোর তৈরি করুন</h1>
                                <p class="text-secondary small mb-0">একাউন্ট খোলার সাথে সাথেই আপনার ফানেল স্টোর চালু হবে</p>
                            </div>

                            <form method="POST" action="{{ route('register.store') }}" class="d-flex flex-column gap-3">
                                @csrf

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="name" class="form-label fw-medium">আপনার নাম</label>
                                        <input id="name"
                                               type="text"
                                               name="name"
                                               value="{{ old('name') }}"
                                               class="form-control @error('name') is-invalid @enderror"
                                               placeholder="যেমন: রাকিব হাসান"
                                               required
                                               autofocus>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="phone" class="form-label fw-medium">মোবাইল নম্বর</label>
                                        <input id="phone"
                                               type="tel"
                                               name="phone"
                                               value="{{ old('phone') }}"
                                               class="form-control @error('phone') is-invalid @enderror"
                                               placeholder="017XXXXXXXX"
                                               required>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="email" class="form-label fw-medium">ইমেইল ঠিকানা</label>
                                    <input id="email"
                                           type="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="you@example.com"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <label for="store_name" class="form-label fw-medium">স্টোরের নাম (ইংরেজি বা বাংলা)</label>
                                    <input id="store_name"
                                           type="text"
                                           name="store_name"
                                           x-model="storeName"
                                           value="{{ old('store_name') }}"
                                           class="form-control @error('store_name') is-invalid @enderror"
                                           placeholder="যেমন: Royal Panjabi BD"
                                           required>
                                    @error('store_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <div class="mt-2 p-2 bg-light border rounded d-flex align-items-center justify-content-between gap-2 small">
                                        <span class="text-secondary d-flex align-items-center gap-1">
                                            <i class="bi bi-globe text-primary"></i>
                                            <span>স্টোর URL:</span>
                                        </span>
                                        <code class="text-primary fw-semibold text-truncate" x-text="slugPreview + '.' + centralDomain"></code>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="password" class="form-label fw-medium">পাসওয়ার্ড</label>
                                        <input id="password"
                                               type="password"
                                               name="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               placeholder="কমপক্ষে ৮ অক্ষর"
                                               required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="password_confirmation" class="form-label fw-medium">পাসওয়ার্ড নিশ্চিত করুন</label>
                                        <input id="password_confirmation"
                                               type="password"
                                               name="password_confirmation"
                                               class="form-control"
                                               placeholder="পুনরায় পাসওয়ার্ড দিন"
                                               required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center gap-2 mt-2">
                                    <i class="bi bi-rocket-takeoff-fill"></i>
                                    <span>ফ্রি স্টোর তৈরি করুন</span>
                                </button>
                            </form>

                            <hr class="my-4">

                            <div class="text-center small text-secondary">
                                আগে থেকেই একাউন্ট আছে?
                                <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-none">
                                    লগইন করুন
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
