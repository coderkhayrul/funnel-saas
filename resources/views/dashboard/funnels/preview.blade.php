@extends('layouts.storefront')

@section('title', $funnel->title . ' — Preview')

@section('content')
    <x-funnel-renderer
        :blocks="$funnel->blocks ?? []"
        :theme-colors="$funnel->theme_colors ?? []"
        :bundles="$funnel->bundle_offers ?? []"
        :funnel="$funnel"
        :product="$funnel->product"
        :is-digital="(bool) $funnel->is_digital"
        :preview="true"
    />
@endsection
