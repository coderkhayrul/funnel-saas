@extends('layouts.app')

@php
    $cmsBrand = app(\App\Domains\Admin\Services\LandingPageCmsService::class)->getAll()['brand_hero'] ?? [];
    $siteName = $cmsBrand['site_name'] ?? config('app.name', 'FunnelSaaS');
    $logoUrl = ! empty($cmsBrand['logo_path']) ? asset($cmsBrand['logo_path']) : null;
@endphp

@section('title', '৩০ সেকেন্ডে ফ্রি স্টোর খুলুন — ' . $siteName)

@section('content')
    <section class="py-4 py-lg-5">
        <div class="container py-lg-3">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4"
                         x-data="{
                             storeName: @js(old('store_name', '')),
                             centralDomain: @js(config('app.central_domain', 'funnel-saas.test')),
                             showPass: false,
                             showConfirm: false,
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
                                @if($logoUrl)
                                    <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="mb-3 rounded" style="max-height: 44px;">
                                @else
                                    <div class="bg-primary text-white rounded-4 d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 52px; height: 52px;">
                                        <i class="bi bi-rocket-takeoff-fill fs-4"></i>
                                    </div>
                                @endif
                                <div>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 mb-2">
                                        <i class="bi bi-gift-fill me-1"></i> &#2547;৫০.০০ সাইনআপ বোনাস ফ্রি
                                    </span>
                                </div>
                                <h1 class="h3 fw-bold mb-1">৩০ সেকেন্ডে স্টোর তৈরি করুন</h1>
                                <p class="text-secondary small mb-0">একাউন্ট খোলার সাথে সাথেই আপনার ফানেল স্টোর চালু হবে</p>
                            </div>

                            <form method="POST" action="{{ route('register.store') }}" class="d-flex flex-column gap-3">
                                @csrf
                                <input type="hidden" name="template" value="{{ old('template', request('template')) }}">

                                @if(old('template', request('template')))
                                    <div class="alert alert-primary py-2 px-3 small mb-0 d-flex align-items-center justify-content-between gap-2">
                                        <span class="d-flex align-items-center gap-2">
                                            <i class="bi bi-palette2"></i>
                                            <span>নির্বাচিত টেমপ্লেট: <strong>{{ old('template', request('template')) }}</strong></span>
                                        </span>
                                        <span class="badge bg-primary">অটো-ইম্পোর্ট হবে</span>
                                    </div>
                                @endif

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="name" class="form-label fw-semibold small">আপনার নাম</label>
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
                                        <label for="phone" class="form-label fw-semibold small">মোবাইল নম্বর</label>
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
                                    <label for="email" class="form-label fw-semibold small">ইমেইল ঠিকানা</label>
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
                                    <label for="store_name" class="form-label fw-semibold small">স্টোরের নাম (ইংরেজি বা বাংলা)</label>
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

                                    <div class="mt-2 p-2 px-3 bg-light border rounded-3 d-flex align-items-center justify-content-between gap-2 small">
                                        <span class="text-secondary d-flex align-items-center gap-1 flex-shrink-0">
                                            <i class="bi bi-globe text-primary"></i>
                                            <span>স্টোর URL:</span>
                                        </span>
                                        <code class="text-primary fw-bold text-truncate" x-text="slugPreview + '.' + centralDomain"></code>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="password" class="form-label fw-semibold small">পাসওয়ার্ড</label>
                                        <div class="input-group">
                                            <input id="password"
                                                   :type="showPass ? 'text' : 'password'"
                                                   name="password"
                                                   class="form-control @error('password') is-invalid @enderror"
                                                   placeholder="কমপক্ষে ৮ অক্ষর"
                                                   required>
                                            <button type="button" class="btn btn-outline-secondary" @click="showPass = !showPass" aria-label="Toggle password">
                                                <i class="bi" :class="showPass ? 'bi-eye-slash' : 'bi-eye'"></i>
                                            </button>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="password_confirmation" class="form-label fw-semibold small">পাসওয়ার্ড নিশ্চিত করুন</label>
                                        <div class="input-group">
                                            <input id="password_confirmation"
                                                   :type="showConfirm ? 'text' : 'password'"
                                                   name="password_confirmation"
                                                   class="form-control"
                                                   placeholder="পুনরায় পাসওয়ার্ড দিন"
                                                   required>
                                            <button type="button" class="btn btn-outline-secondary" @click="showConfirm = !showConfirm" aria-label="Toggle confirmation">
                                                <i class="bi" :class="showConfirm ? 'bi-eye-slash' : 'bi-eye'"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100 d-flex align-items-center justify-content-center gap-2 mt-2 shadow-sm app-press">
                                    <i class="bi bi-rocket-takeoff-fill"></i>
                                    <span>ফ্রি স্টোর তৈরি করুন</span>
                                </button>
                            </form>

                            <hr class="my-4">

                            <div class="text-center small text-secondary">
                                আগে থেকেই একাউন্ট আছে?
                                <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">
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
