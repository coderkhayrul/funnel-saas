@extends('layouts.storefront')

@section('title', $template->name . ' — Embed Preview')

@section('content')
    <x-funnel-renderer
        :blocks="$template->default_blocks ?? []"
        :theme-colors="$template->theme_colors ?? []"
        :bundles="$template->default_bundles ?? []"
        :is-digital="(bool) $template->is_digital"
        :preview="true"
    />
@endsection
