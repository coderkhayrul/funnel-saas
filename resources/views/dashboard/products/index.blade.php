@extends('layouts.dashboard')

@section('title', 'Products & Inventory')
@section('page-title', 'প্রোডাক্ট ও ইনভেন্টরি')

@section('content')
    <div class="row g-3 align-items-center mb-4">
        <div class="col-12 col-md-6">
            <form method="GET" action="{{ route('dashboard.products.index') }}" class="d-flex gap-2">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="প্রোডাক্টের নাম বা SKU খুঁজুন...">
                </div>
                <button type="submit" class="btn btn-outline-secondary">Search</button>
            </form>
        </div>

        <div class="col-12 col-md-6 d-flex justify-content-md-end">
            <a href="{{ route('dashboard.products.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Add New Product</span>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Product Catalog</h2>
                    <span class="badge bg-primary-subtle text-primary">{{ $products->total() }} Products</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th>Purchase / Selling</th>
                                    <th>Stock</th>
                                    <th>Weight</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($products as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($product->image_url)
                                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded border object-fit-cover" style="width: 48px; height: 48px;">
                                                @else
                                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center text-secondary" style="width: 48px; height: 48px;">
                                                        <i class="bi bi-box-seam fs-5"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold text-dark">{{ $product->name }}</div>
                                                    @if(!empty($product->variants['sizes']) || !empty($product->variants['colors']))
                                                        <div class="text-muted">
                                                            @if(!empty($product->variants['sizes']))
                                                                <span>Sizes: {{ implode(', ', $product->variants['sizes']) }}</span>
                                                            @endif
                                                            @if(!empty($product->variants['colors']))
                                                                <span class="ms-2">Colors: {{ implode(', ', $product->variants['colors']) }}</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td><code>{{ $product->sku ?: '—' }}</code></td>
                                        <td>
                                            <div class="text-muted">Buy: &#2547;{{ number_format((float) $product->purchase_price, 2) }}</div>
                                            <div class="fw-bold text-success">Sell: &#2547;{{ number_format((float) $product->selling_price, 2) }}</div>
                                        </td>
                                        <td>
                                            @if($product->stock_quantity <= 5)
                                                <span class="badge bg-danger-subtle text-danger">{{ $product->stock_quantity }} Low</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success">{{ $product->stock_quantity }} in stock</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->weight_grams }}g</td>
                                        <td class="text-end">
                                            <div class="d-inline-flex align-items-center gap-2">
                                                <a href="{{ route('dashboard.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form method="POST" action="{{ route('dashboard.products.destroy', $product) }}" onsubmit="return confirm('আপনি কি এই প্রোডাক্টটি ডিলিট করতে চান?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-secondary py-5">
                                            কোনো প্রোডাক্ট পাওয়া যায়নি। নতুন প্রোডাক্ট যোগ করুন।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($products->hasPages())
                    <div class="card-footer bg-white py-3 d-flex justify-content-end">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
