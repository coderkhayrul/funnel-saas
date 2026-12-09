@extends('layouts.dashboard')

@section('title', 'Custom Domain Settings')
@section('page-title', 'কাস্টম ডোমেইন সেটআপ')

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 d-flex flex-column gap-3">
                    <h2 class="h6 fw-bold mb-0">আপনার নিজস্ব ডোমেইন যুক্ত করুন</h2>
                    <p class="small text-secondary mb-0">
                        আপনার <code>.com</code> বা <code>.com.bd</code> ডোমেইন যুক্ত করে ফানেল পেজগুলো ব্র্যান্ডেড ডোমেইনে দেখান।
                    </p>

                    <form method="POST" action="{{ route('dashboard.domain.update') }}" class="d-flex flex-column gap-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="custom_domain" class="form-label fw-medium">Custom Domain</label>
                            <input id="custom_domain"
                                   type="text"
                                   name="custom_domain"
                                   value="{{ old('custom_domain', $tenant->custom_domain) }}"
                                   class="form-control @error('custom_domain') is-invalid @enderror"
                                   placeholder="shop.yourdomain.com">
                            @error('custom_domain')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($tenant->custom_domain)
                            <div class="d-flex align-items-center gap-2 small">
                                <span>Status:</span>
                                @if($tenant->custom_domain_status === 'active')
                                    <span class="badge bg-success-subtle text-success">Active &amp; Verified</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning">Pending DNS Verification</span>
                                @endif
                            </div>
                        @endif

                        <div>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <i class="bi bi-globe2"></i>
                                <span>Save Custom Domain</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm bg-dark text-white h-100">
                <div class="card-body p-4 d-flex flex-column gap-2 small">
                    <h2 class="h6 fw-bold text-info mb-1">DNS Configuration Guide</h2>
                    <p class="text-white-50 mb-2">আপনার ডোমেইন প্রোভাইডার (Cloudflare / Namecheap) এ নিচের যেকোনো একটি রেকর্ড যোগ করুন:</p>
                    <div class="bg-secondary bg-opacity-25 rounded p-2">
                        <div><strong>Type:</strong> CNAME</div>
                        <div><strong>Host / Name:</strong> shop (অথবা @)</div>
                        <div><strong>Target:</strong> <code>{{ config('app.central_domain') }}</code></div>
                    </div>
                    <div class="bg-secondary bg-opacity-25 rounded p-2">
                        <div><strong>OR Type:</strong> A Record</div>
                        <div><strong>Value:</strong> আপনার SaaS সার্ভার IP</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
