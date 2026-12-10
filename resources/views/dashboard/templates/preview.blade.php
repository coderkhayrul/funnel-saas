@extends('layouts.storefront')

@section('title', $template->name . ' — লাইভ প্রিভিউ')

@section('content')
    <div x-data="{ viewport: 'desktop' }">
        <div class="sticky-top bg-dark text-white border-bottom border-secondary shadow-sm py-2 px-3" style="z-index: 1040;">
            <div class="container-fluid">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <a href="{{ route('dashboard.templates.index') }}" class="btn btn-sm btn-outline-light rounded-pill d-inline-flex align-items-center gap-1 app-press">
                        <span>&larr; টেমপ্লেট গ্যালারিতে ফিরুন</span>
                    </a>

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

                    <form method="POST" action="{{ route('dashboard.templates.use', $template) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success fw-bold rounded-pill px-3 d-inline-flex align-items-center gap-2 app-press">
                            <i class="bi bi-magic"></i>
                            <span>Use This Template</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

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
