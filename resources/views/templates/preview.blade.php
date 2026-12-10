@extends('layouts.storefront')

@section('title', $template->name . ' — লাইভ টেমপ্লেট প্রিভিউ')

@section('content')
    <div x-data="{ viewport: 'desktop' }">
        {{-- Sleek Sticky Top Live Preview Toolbar --}}
        <div class="sticky-top bg-dark text-white border-bottom border-secondary shadow-sm py-2 px-3" style="z-index: 1040;">
            <div class="container-fluid">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ url('/') }}" class="btn btn-sm btn-outline-light rounded-pill d-inline-flex align-items-center gap-1 app-press">
                            <span>&larr; হোমপেজে ফিরুন</span>
                        </a>

                        {{-- Template Switcher Dropdown --}}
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

                    {{-- Viewport Toggle (Desktop Full vs Mobile App Frame 390px) --}}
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
                            <span>Mobile Frame (390px)</span>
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

        {{-- Rendered Funnel Content (Full Desktop or Centered 390px Mobile Device Frame) --}}
        <div :class="viewport === 'mobile' ? 'bg-secondary-subtle py-4 px-2 min-vh-100' : ''">
            <div :class="viewport === 'mobile' ? 'mx-auto phone-frame bg-white overflow-hidden shadow-lg' : 'w-100'"
                 :style="viewport === 'mobile' ? 'max-width: 390px;' : ''">
                <x-funnel-renderer
                    :blocks="$template->default_blocks ?? []"
                    :theme-colors="$template->theme_colors ?? []"
                    :bundles="$template->default_bundles ?? []"
                    :is-digital="(bool) $template->is_digital"
                    :preview="true"
                />
            </div>
        </div>
    </div>
@endsection
