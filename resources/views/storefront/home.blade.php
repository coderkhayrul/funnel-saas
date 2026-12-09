@extends('layouts.storefront')

@section('title', $tenant->store_name)

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-12 col-lg-8 text-center">
                    <span class="badge bg-primary-subtle text-primary mb-2">{{ $tenant->subdomain }}.{{ config('app.central_domain') }}</span>
                    <h1 class="h2 fw-bold mb-2">{{ $tenant->store_name }}</h1>
                    <p class="text-secondary mb-0">আমাদের সক্রিয় প্রোডাক্ট ও অফার পেজসমূহ</p>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                @forelse($funnels as $funnel)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body d-flex flex-column justify-content-between gap-3">
                                <div>
                                    <span class="badge bg-success-subtle text-success mb-2">Active Offer</span>
                                    <h2 class="h5 fw-bold mb-1">{{ $funnel->title }}</h2>
                                    @if($funnel->product)
                                        <p class="text-secondary small mb-0">
                                            {{ $funnel->product->name }} — &#2547;{{ number_format((float) $funnel->product->selling_price, 2) }}
                                        </p>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top small text-muted">
                                    <span>/{{ $funnel->slug }}</span>
                                    <span class="text-primary fw-semibold">Ready</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 col-md-8">
                        <div class="alert alert-info text-center mb-0">
                            এই স্টোরে এখনো কোনো পাবলিশড ফানেল পেজ নেই।
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
