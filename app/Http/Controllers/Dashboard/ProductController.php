<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Catalog\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreProductRequest;
use App\Http\Requests\Dashboard\UpdateProductRequest;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $search = $request->string('search')->trim()->toString();

        return view('dashboard.products.index', [
            'products' => $this->productService->paginateForTenant($tenant, $search ?: null),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('dashboard.products.create', [
            'product' => new Product(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $this->productService->create(
            $tenant,
            $request->validated(),
            $request->file('image')
        );

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', 'নতুন প্রোডাক্ট সফলভাবে যোগ করা হয়েছে।');
    }

    public function edit(Product $product): View
    {
        return view('dashboard.products.edit', [
            'product' => $product,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->productService->update(
            $product,
            $request->validated(),
            $request->file('image')
        );

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', 'প্রোডাক্ট আপডেট করা হয়েছে এবং ফানেল ক্যাশ রিফ্রেশ হয়েছে।');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->productService->delete($product);

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', 'প্রোডাক্ট ডিলিট করা হয়েছে।');
    }
}
