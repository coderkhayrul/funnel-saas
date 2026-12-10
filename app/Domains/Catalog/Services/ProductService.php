<?php

namespace App\Domains\Catalog\Services;

use App\Models\FunnelPage;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    /**
     * Paginate products belonging to the given tenant with optional search filtering.
     */
    public function paginateForTenant(Tenant $tenant, ?string $search = null, int $perPage = 15): LengthAwarePaginator
    {
        return Product::query()
            ->where('tenant_id', $tenant->id)
            ->when($search, function ($query, string $term): void {
                $query->where(function ($sub) use ($term): void {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Return all tenant products for dropdown selectors.
     *
     * @return Collection<int, Product>
     */
    public function listForSelect(Tenant $tenant): Collection
    {
        return Product::query()
            ->where('tenant_id', $tenant->id)
            ->orderBy('name')
            ->get(['id', 'name', 'selling_price', 'stock_quantity']);
    }

    /**
     * Create a new product and store its uploaded image on the public disk.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(Tenant $tenant, array $data, ?UploadedFile $image = null): Product
    {
        return DB::transaction(function () use ($tenant, $data, $image): Product {
            $imagePath = $image ? $this->storeImage($image) : null;

            return Product::forceCreate([
                'tenant_id' => $tenant->id,
                'name' => $data['name'],
                'sku' => $data['sku'] ?? null,
                'purchase_price' => $data['purchase_price'] ?? 0,
                'selling_price' => $data['selling_price'],
                'stock_quantity' => $data['stock_quantity'] ?? 0,
                'weight_grams' => $data['weight_grams'] ?? 0,
                'variants' => $this->normalizeVariants($data),
                'image' => $imagePath,
            ]);
        });
    }

    /**
     * Update an existing product and purge cached storefront HTML for the tenant.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Product $product, array $data, ?UploadedFile $image = null): Product
    {
        $updated = DB::transaction(function () use ($product, $data, $image): Product {
            $imagePath = $product->image;

            if ($image) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $imagePath = $this->storeImage($image);
            } elseif (! empty($data['remove_image']) && $product->image) {
                Storage::disk('public')->delete($product->image);
                $imagePath = null;
            }

            $product->update([
                'name' => $data['name'],
                'sku' => $data['sku'] ?? null,
                'purchase_price' => $data['purchase_price'] ?? 0,
                'selling_price' => $data['selling_price'],
                'stock_quantity' => $data['stock_quantity'] ?? 0,
                'weight_grams' => $data['weight_grams'] ?? 0,
                'variants' => $this->normalizeVariants($data),
                'image' => $imagePath,
            ]);

            return $product->fresh();
        });

        $this->purgeTenantFunnelCaches((int) $updated->tenant_id);

        return $updated;
    }

    /**
     * Delete a product, clean up its image, and purge cached storefront HTML.
     */
    public function delete(Product $product): void
    {
        $tenantId = (int) $product->tenant_id;

        DB::transaction(function () use ($product): void {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();
        });

        $this->purgeTenantFunnelCaches($tenantId);
    }

    /**
     * Invalidate all rendered storefront HTML cache entries for a tenant.
     */
    public function purgeTenantFunnelCaches(int $tenantId): void
    {
        $slugs = FunnelPage::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenantId)
            ->pluck('slug');

        foreach ($slugs as $slug) {
            Cache::forget("rendered_funnel_{$tenantId}_{$slug}");
        }
    }

    /**
     * Normalize size/color variant inputs into a clean associative JSON structure.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, array<int, string>>|null
     */
    protected function normalizeVariants(array $data): ?array
    {
        $sizesRaw = $data['variant_sizes'] ?? ($data['variants']['sizes'] ?? null);
        $colorsRaw = $data['variant_colors'] ?? ($data['variants']['colors'] ?? null);

        $sizes = $this->parseVariantList($sizesRaw);
        $colors = $this->parseVariantList($colorsRaw);

        if ($sizes === [] && $colors === []) {
            return null;
        }

        return [
            'sizes' => $sizes,
            'colors' => $colors,
        ];
    }

    /**
     * @param  array<int, string>|string|null  $raw
     * @return array<int, string>
     */
    protected function parseVariantList(array|string|null $raw): array
    {
        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw), fn (string $v): bool => $v !== ''));
        }

        if (! is_string($raw) || trim($raw) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $raw)), fn (string $v): bool => $v !== ''));
    }

    /**
     * Store an uploaded product image using a randomized UUID filename.
     */
    protected function storeImage(UploadedFile $image): string
    {
        $extension = strtolower($image->getClientOriginalExtension() ?: $image->extension() ?: 'png');

        return (string) $image->storeAs('products', Str::uuid() . '.' . $extension, 'public');
    }
}
