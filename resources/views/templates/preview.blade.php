@extends('layouts.storefront')

@section('title', $template->name . ' — লাইভ টেমপ্লেট প্রিভিউ')

@section('content')
    @php
        $embedUrl = route('templates.preview', ['funnelTemplate' => $template->slug, 'embed' => 1]);
    @endphp

    <div x-data="{ viewport: 'desktop' }">
        {{-- Sleek Sticky Top Live Preview Toolbar --}}
        <div class="sticky-top bg-dark text-white border-bottom border-secondary shadow-sm py-2 px-3" style="z-index: 1040;">
            <div class="container-fluid">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="{{ url('/') }}" class="btn btn-sm btn-outline-light rounded-pill d-inline-flex align-items-center gap-1 app-press">
                            <span>&larr; হোমপেজে ফিরুন</span>
                        </a>

                        {{-- 15-Template Switcher Dropdown --}}
                        <div class="dropdown">
                            <button class="btn btn-sm btn-secondary dropdown-toggle d-inline-flex align-items-center gap-2"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="bi bi-palette2"></i>
                                <span class="text-truncate" style="max-width: 190px;">{{ $template->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark shadow-lg" style="max-height: 360px; overflow-y: auto;">
                                @foreach($allTemplates as $idx => $item)
                                    <li>
                                        <a href="{{ route('templates.preview', $item->slug) }}"
                                           class="dropdown-item d-flex align-items-center justify-content-between gap-2 {{ $item->slug === $template->slug ? 'active' : '' }}">
                                            <span class="small">{{ $idx + 1 }}. {{ $item->name }}</span>
                                            <span class="badge bg-light text-dark small">{{ $item->category }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Viewport Toggle (Desktop Full View vs Real 390px Smartphone Frame Iframe) --}}
                    <div class="btn-group btn-group-sm d-none d-md-inline-flex" role="group" aria-label="Viewport Switcher">
                        <button type="button"
                                class="btn d-inline-flex align-items-center gap-1"
                                :class="viewport === 'desktop' ? 'btn-primary' : 'btn-outline-light'"
                                @click="viewport = 'desktop'">
                            <i class="bi bi-laptop"></i>
                            <span>Desktop Full View</span>
                        </button>
                        <button type="button"
                                class="btn d-inline-flex align-items-center gap-1"
                                :class="viewport === 'mobile' ? 'btn-primary' : 'btn-outline-light'"
                                @click="viewport = 'mobile'">
                            <i class="bi bi-phone"></i>
                            <span>Mobile (390px Frame)</span>
                        </button>
                    </div>

                    <a href="{{ route('register', ['template' => $template->slug]) }}"
                       class="btn btn-sm btn-success fw-bold rounded-pill px-3 d-inline-flex align-items-center gap-2 shadow-sm app-press">
                        <i class="bi bi-rocket-takeoff-fill"></i>
                        <span>এই টেমপ্লেট দিয়ে ফ্রি স্টোর খুলুন</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Desktop Full Responsive View --}}
        <div x-show="viewport === 'desktop'" class="w-100">
            <x-funnel-renderer
                :blocks="$template->default_blocks ?? []"
                :theme-colors="$template->theme_colors ?? []"
                :bundles="$template->default_bundles ?? []"
                :is-digital="(bool) $template->is_digital"
                :preview="true"
            />
        </div>

        {{-- True 390px Smartphone Frame View via ?embed=1 Iframe --}}
        <div x-show="viewport === 'mobile'"
             x-cloak
             class="bg-secondary-subtle py-4 px-2 d-flex justify-content-center align-items-start min-vh-100">
            <div class="bg-white shadow-lg mx-auto position-relative"
                 style="width: 390px; height: 812px; border-radius: 36px; border: 12px solid #1e293b; overflow: hidden;">
                <iframe :src="viewport === 'mobile' ? @js($embedUrl) : 'about:blank'"
                        class="w-100 h-100 border-0"
                        title="{{ $template->name }} Mobile Frame Preview"></iframe>
            </div>
        </div>
    </div>
@endsection
