@extends('layouts.dashboard')

@section('title', 'Funnel Templates')
@section('page-title', '১৫টি বাংলা ফানেল টেমপ্লেট গ্যালারি')

@section('content')
    <div class="row g-3 align-items-center mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('dashboard.templates.index') }}"
                   class="btn btn-sm {{ $activeCategory === null ? 'btn-primary' : 'btn-outline-secondary' }}">
                    All ({{ $activeCategory === null ? $templates->count() : '15' }})
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('dashboard.templates.index', ['category' => $category]) }}"
                       class="btn btn-sm {{ $activeCategory === $category ? 'btn-primary' : 'btn-outline-secondary' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row g-4">
        @forelse($templates as $template)
            @php
                $colors = $template->theme_colors ?? [];
                $primary = $colors['primary'] ?? '#4f46e5';
                $accent = $colors['accent'] ?? '#f59e0b';
                $bg = $colors['bg'] ?? '#ffffff';
                $cardThumb = $template->thumbnail_url ?: $template->preview_image;
                $heroBadge = collect($template->default_blocks ?? [])->firstWhere('type', 'hero_split')['badge']
                    ?? collect($template->default_blocks ?? [])->firstWhere('type', 'hero_video')['badge']
                    ?? 'মোবাইল-ফার্স্ট কনভার্টিং টেমপ্লেট';
            @endphp
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    @if(!empty($cardThumb))
                        <div class="position-relative bg-light">
                            <img src="{{ asset($cardThumb) }}" alt="{{ $template->name }}" class="img-fluid w-100 object-fit-cover" style="height: 190px;">
                            <span class="badge bg-dark bg-opacity-75 rounded-pill position-absolute top-0 start-0 m-2">{{ $template->category }}</span>
                            @if($template->is_digital)
                                <span class="badge bg-primary rounded-pill position-absolute top-0 end-0 m-2">Digital Mode</span>
                            @else
                                <span class="badge bg-warning text-dark fw-bold rounded-pill position-absolute top-0 end-0 m-2">
                                    <i class="bi bi-fire me-1"></i>Popular
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="p-4 text-white d-flex flex-column justify-content-between"
                             style="background: linear-gradient(135deg, {{ $primary }}, {{ $accent }}); min-height: 160px;">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="badge bg-dark bg-opacity-50">{{ $template->category }}</span>
                                @if($template->is_digital)
                                    <span class="badge bg-light text-dark">Digital Mode</span>
                                @else
                                    <span class="badge bg-warning text-dark">Popular</span>
                                @endif
                            </div>

                            <div class="mt-3">
                                <h2 class="h5 fw-bold mb-1 text-white">{{ $template->name }}</h2>
                            </div>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column justify-content-between gap-3">
                        <div>
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                                <h2 class="h6 fw-bold mb-0">{{ $template->name }}</h2>
                                <span class="badge bg-success-subtle text-success rounded-pill flex-shrink-0">হাই-কনভার্টিং</span>
                            </div>
                            <p class="small text-secondary mb-2">{{ $heroBadge }}</p>
                            <div class="d-flex align-items-center justify-content-between small text-secondary">
                                <code>{{ $template->slug }}</code>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="rounded-circle border d-inline-block" style="width: 14px; height: 14px; background-color: {{ $primary }};"></span>
                                    <span class="rounded-circle border d-inline-block" style="width: 14px; height: 14px; background-color: {{ $accent }};"></span>
                                    <span class="rounded-circle border d-inline-block" style="width: 14px; height: 14px; background-color: {{ $bg }};"></span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 pt-2 border-top">
                            <a href="{{ route('dashboard.templates.preview', $template) }}"
                               target="_blank"
                               rel="noopener"
                               class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1 d-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-eye-fill"></i>
                                <span>লাইভ ডেমো</span>
                            </a>

                            <form method="POST" action="{{ route('dashboard.templates.use', $template) }}" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100 d-flex align-items-center justify-content-center gap-1">
                                    <i class="bi bi-check2-circle"></i>
                                    <span>সিলেক্ট করুন</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center mb-0">এই ক্যাটাগরিতে কোনো টেমপ্লেট পাওয়া যায়নি।</div>
            </div>
        @endforelse
    </div>
@endsection
