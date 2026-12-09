@extends('layouts.storefront')

@section('title', $funnel->title . ' — ' . $tenant->store_name)

@section('content')
    @if(session('error'))
        <div class="container pt-3">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-0" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="container pt-3">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="alert alert-danger mb-0" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <x-funnel-renderer
        :blocks="$funnel->blocks ?? []"
        :theme-colors="$funnel->theme_colors ?? []"
        :bundles="$funnel->bundle_offers ?? []"
        :funnel="$funnel"
        :product="$funnel->product"
        :is-digital="(bool) $funnel->is_digital"
        :preview="false"
    />
@endsection
