@extends('layouts.app')

@php
    $cmsBrand = app(\App\Domains\Admin\Services\LandingPageCmsService::class)->getAll()['brand_hero'] ?? [];
    $siteName = $cmsBrand['site_name'] ?? config('app.name', 'FunnelSaaS');
    $logoUrl = ! empty($cmsBrand['logo_path']) ? asset($cmsBrand['logo_path']) : null;
@endphp

@section('title', 'মার্চেন্ট লগইন — ' . $siteName)

@section('content')
    <section class="py-4 py-lg-5">
        <div class="container py-lg-4">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4" x-data="{ showPassword: false }">
                        <div class="card-body p-4 p-lg-5">
                            <div class="text-center mb-4">
                                @if($logoUrl)
                                    <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="mb-3 rounded" style="max-height: 44px;">
                                @else
                                    <div class="bg-primary text-white rounded-4 d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 52px; height: 52px;">
                                        <i class="bi bi-lightning-charge-fill fs-4"></i>
                                    </div>
                                @endif
                                <div>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">
                                        Merchant & Admin Portal
                                    </span>
                                </div>
                                <h1 class="h3 fw-bold mb-1">স্টোর ড্যাশবোর্ডে লগইন</h1>
                                <p class="text-secondary small mb-0">আপনার {{ $siteName }} একাউন্টে প্রবেশ করুন</p>
                            </div>

                            <form method="POST" action="{{ route('login.attempt') }}" class="d-flex flex-column gap-3">
                                @csrf

                                <div>
                                    <label for="email" class="form-label fw-semibold small">ইমেইল ঠিকানা</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                                        <input id="email"
                                               type="email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               class="form-control @error('email') is-invalid @enderror"
                                               placeholder="merchant@example.com"
                                               required
                                               autofocus>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="password" class="form-label fw-semibold small">পাসওয়ার্ড</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                                        <input id="password"
                                               :type="showPassword ? 'text' : 'password'"
                                               name="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               placeholder="••••••••"
                                               required>
                                        <button type="button"
                                                class="btn btn-outline-secondary"
                                                @click="showPassword = !showPassword"
                                                aria-label="Toggle password visibility">
                                            <i class="bi" :class="showPassword ? 'bi-eye-slash' : 'bi-eye'"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="remember">
                                            লগইন মনে রাখুন
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100 d-flex align-items-center justify-content-center gap-2 mt-2 shadow-sm app-press">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <span>ড্যাশবোর্ডে প্রবেশ করুন</span>
                                </button>
                            </form>

                            <hr class="my-4">

                            <div class="text-center small text-secondary">
                                নতুন উদ্যোক্তা?
                                <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">
                                    ৩০ সেকেন্ডে ফ্রি স্টোর খুলুন (&#2547;৫০ বোনাস)
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
