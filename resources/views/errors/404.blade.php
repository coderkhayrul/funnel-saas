@extends('layouts.app')

@section('title', '404 — Page Not Found')

@section('content')
    <section class="py-5">
        <div class="container py-lg-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-4 p-lg-5 d-flex flex-column align-items-center gap-3">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fs-6">404 Not Found</span>
                            <h1 class="h3 fw-bold mb-0">দুঃখিত, এই পেজটি খুঁজে পাওয়া যায়নি</h1>
                            <p class="text-secondary mb-0">
                                আপনি যে লিংকটি খুঁজছেন তা পরিবর্তন করা হয়েছে অথবা বর্তমানে উপলব্ধ নয়।
                            </p>
                            <a href="{{ url('/') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 mt-2">
                                <i class="bi bi-house-door-fill"></i>
                                <span>হোমপেজে ফিরে যান</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
