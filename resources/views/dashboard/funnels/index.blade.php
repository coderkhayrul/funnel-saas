@extends('layouts.dashboard')

@section('title', 'Funnel Pages')
@section('page-title', 'আপনার ফানেল ল্যান্ডিং পেজসমূহ')

@section('content')
    <div class="row g-3 align-items-center mb-4">
        <div class="col-12 col-md-8">
            <p class="text-secondary small mb-0">
                প্রতিটি ল্যান্ডিং পেজ Redis-এ ক্যাশ হয় এবং বিল্ডার থেকে সেভ করলে অটোমেটিক আপডেট হয়।
            </p>
        </div>
        <div class="col-12 col-md-4 d-flex justify-content-md-end">
            <a href="{{ route('dashboard.templates.index') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>New from 15 Templates</span>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Funnel Pages</h2>
                    <span class="badge bg-primary-subtle text-primary">{{ $funnels->total() }} Pages</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Title &amp; Slug</th>
                                    <th>Linked Product</th>
                                    <th>Status</th>
                                    <th>Mode</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($funnels as $funnel)
                                    @php $funnelUrl = "{$baseStoreUrl}/{$funnel->slug}"; @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $funnel->title }}</div>
                                            <div class="d-flex align-items-center gap-2 mt-1" x-data="{ copied: false }">
                                                <code class="text-primary">/{{ $funnel->slug }}</code>
                                                <button type="button"
                                                        class="btn btn-xs btn-link p-0 text-secondary text-decoration-none"
                                                        @click="navigator.clipboard?.writeText(@js($funnelUrl)); copied = true; setTimeout(() => copied = false, 1500);">
                                                    <i class="bi" :class="copied ? 'bi-check2 text-success' : 'bi-clipboard'"></i>
                                                    <span x-text="copied ? 'Copied' : 'Copy URL'"></span>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            @if($funnel->product)
                                                <div class="fw-medium">{{ $funnel->product->name }}</div>
                                                <div class="text-muted">&#2547;{{ number_format((float) $funnel->product->selling_price, 2) }}</div>
                                            @else
                                                <span class="text-secondary">Not linked</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('dashboard.funnels.toggle-publish', $funnel) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $funnel->is_published ? 'btn-success-subtle text-success border-success-subtle' : 'btn-warning-subtle text-warning border-warning-subtle' }} border">
                                                    {{ $funnel->is_published ? 'Published' : 'Draft' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <span class="badge {{ $funnel->is_digital ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary' }}">
                                                {{ $funnel->is_digital ? 'Digital' : 'Physical COD' }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex align-items-center gap-2">
                                                <a href="{{ route('dashboard.funnels.preview', $funnel) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Preview">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('dashboard.funnels.builder', $funnel) }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1">
                                                    <i class="bi bi-sliders"></i>
                                                    <span>Builder</span>
                                                </a>
                                                <form method="POST" action="{{ route('dashboard.funnels.destroy', $funnel) }}" onsubmit="return confirm('আপনি কি এই ফানেল পেজটি ডিলিট করতে চান?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-5">
                                            কোনো ফানেল পেজ নেই। টেমপ্লেট গ্যালারি থেকে ১-ক্লিকে তৈরি করুন।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($funnels->hasPages())
                    <div class="card-footer bg-white py-3 d-flex justify-content-end">
                        {{ $funnels->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
