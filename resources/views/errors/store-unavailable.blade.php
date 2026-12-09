@extends('layouts.storefront')

@section('title', 'Store Temporarily Unavailable')

@section('content')
    <section class="py-5">
        <div class="container py-lg-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column align-items-center gap-3">
                            <span class="badge bg-warning-subtle text-warning rounded-circle p-4">
                                <i class="bi bi-shop-window fs-1"></i>
                            </span>
                            <h1 class="h3 fw-bold mb-0">{{ $tenant->store_name ?? 'এই স্টোরটি' }} সাময়িকভাবে বন্ধ রয়েছে</h1>
                            <p class="text-secondary mb-0">
                                দুঃখিত, স্টোরটির মেইনটেন্যান্স বা সেটআপ আপডেট চলছে। কিছুক্ষণ পর আবার চেষ্টা করুন।
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
