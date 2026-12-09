@php
    $sizesValue = old('variant_sizes', implode(', ', $product->variants['sizes'] ?? []));
    $colorsValue = old('variant_colors', implode(', ', $product->variants['colors'] ?? []));
@endphp

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <div class="fw-semibold mb-1">দয়া করে নিচের ত্রুটিগুলো ঠিক করুন:</div>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 d-flex flex-column gap-3">
                <div>
                    <label for="name" class="form-label fw-medium">প্রোডাক্টের নাম <span class="text-danger">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label for="sku" class="form-label fw-medium">SKU কোড</label>
                        <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control" placeholder="যেমন: PNJ-101">
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="purchase_price" class="form-label fw-medium">ক্রয় মূল্য (&#2547;) <span class="text-danger">*</span></label>
                        <input id="purchase_price" type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="selling_price" class="form-label fw-medium">বিক্রয় মূল্য (&#2547;) <span class="text-danger">*</span></label>
                        <input id="selling_price" type="number" step="0.01" min="0" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" class="form-control" required>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="stock_quantity" class="form-label fw-medium">স্টক পরিমাণ <span class="text-danger">*</span></label>
                        <input id="stock_quantity" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 50) }}" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="weight_grams" class="form-label fw-medium">ওজন (গ্রাম) <span class="text-danger">*</span></label>
                        <input id="weight_grams" type="number" min="0" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams ?? 300) }}" class="form-control" required>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="variant_sizes" class="form-label fw-medium">সাইজ অপশন (কমা দিয়ে আলাদা করুন)</label>
                        <input id="variant_sizes" type="text" name="variant_sizes" value="{{ $sizesValue }}" class="form-control" placeholder="যেমন: M, L, XL, XXL">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="variant_colors" class="form-label fw-medium">কালার অপশন (কমা দিয়ে আলাদা করুন)</label>
                        <input id="variant_colors" type="text" name="variant_colors" value="{{ $colorsValue }}" class="form-control" placeholder="যেমন: Maroon, Black, Navy">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 d-flex flex-column gap-3">
                <h2 class="h6 fw-bold mb-0">প্রোডাক্টের ছবি</h2>

                @if($product->image_url)
                    <div class="border rounded p-2 bg-light text-center">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-height: 180px;">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                        <label class="form-check-label small text-danger" for="remove_image">বর্তমান ছবি মুছে ফেলুন</label>
                    </div>
                @endif

                <div>
                    <label for="image" class="form-label small text-secondary">JPG, PNG বা WEBP (সর্বোচ্চ 2MB)</label>
                    <input id="image" type="file" name="image" accept="image/*" class="form-control">
                </div>

                <hr class="my-1">

                <div class="d-flex flex-column gap-2">
                    <button type="submit" class="btn btn-primary btn-lg d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ $submitLabel }}</span>
                    </button>
                    <a href="{{ route('dashboard.products.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
