@extends('layouts.app')

@section('title', '500 — Server Error')

@section('content')
    <section class="py-5">
        <div class="container py-lg-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column align-items-center gap-3">
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fs-6">500 Server Error</span>
                            <h1 class="h3 fw-bold mb-0">সাময়িক কারিগরি ত্রুটি হয়েছে</h1>
                            <p class="text-secondary mb-0">
                                অনুগ্রহ করে কিছুক্ষণ পর আবার চেষ্টা করুন। আমাদের টেকনিক্যাল টিম বিষয়টি দেখছে।
                            </p>
                            <a href="{{ url('/') }}" class="btn btn-outline-primary d-inline-flex align-items-center gap-2 mt-2">
                                <i class="bi bi-arrow-clockwise"></i>
                                <span>আবার চেষ্টা করুন</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
