<?php

namespace App\Domains\Funnel\Services;

use App\Models\FunnelPage;
use App\Models\FunnelTemplate;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FunnelService
{
    /**
     * List active platform funnel templates with optional category filter.
     *
     * @return Collection<int, FunnelTemplate>
     */
    public function listTemplates(?string $category = null): Collection
    {
        return FunnelTemplate::query()
            ->where('is_active', true)
            ->when($category, fn ($q, string $cat) => $q->where('category', $cat))
            ->orderBy('id')
            ->get();
    }

    /**
     * Return distinct active template categories for filter tabs.
     *
     * @return array<int, string>
     */
    public function getTemplateCategories(): array
    {
        return FunnelTemplate::query()
            ->where('is_active', true)
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();
    }

    /**
     * Clone a central FunnelTemplate into a merchant's FunnelPage in 1 click.
     */
    public function cloneFromTemplate(Tenant $tenant, FunnelTemplate $template, ?Product $product = null): FunnelPage
    {
        return DB::transaction(function () use ($tenant, $template, $product): FunnelPage {
            $linkedProduct = $product ?: Product::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->first();

            $slug = $this->generateUniqueSlug($tenant, $template->slug);

            return FunnelPage::forceCreate([
                'tenant_id' => $tenant->id,
                'product_id' => $linkedProduct?->id,
                'funnel_template_id' => $template->id,
                'title' => $template->name,
                'slug' => $slug,
                'blocks' => $template->default_blocks,
                'bundle_offers' => $template->default_bundles,
                'theme_colors' => $template->theme_colors,
                'is_digital' => (bool) $template->is_digital,
                'is_published' => false,
            ]);
        });
    }

    /**
     * Paginate funnel pages owned by a tenant.
     */
    public function listFunnelsForTenant(Tenant $tenant, int $perPage = 15): LengthAwarePaginator
    {
        return FunnelPage::query()
            ->with(['product', 'template'])
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Toggle the published state of a funnel page and purge its Redis cache.
     */
    public function togglePublish(FunnelPage $funnelPage): FunnelPage
    {
        $funnelPage->is_published = ! $funnelPage->is_published;
        $funnelPage->save();

        $this->forgetFunnelCache((int) $funnelPage->tenant_id, $funnelPage->slug);

        return $funnelPage;
    }

    /**
     * Save builder blocks, theme colors, bundle offers, and metadata, then clear Redis HTML cache.
     *
     * @param  array<string, mixed>  $data
     */
    public function saveBuilderState(FunnelPage $funnelPage, array $data): FunnelPage
    {
        $oldSlug = $funnelPage->slug;
        $newSlug = $this->generateUniqueSlug(
            $funnelPage->tenant,
            (string) ($data['slug'] ?? $oldSlug),
            (int) $funnelPage->id
        );

        $updated = DB::transaction(function () use ($funnelPage, $data, $newSlug): FunnelPage {
            $funnelPage->update([
                'title' => trim((string) ($data['title'] ?? $funnelPage->title)),
                'slug' => $newSlug,
                'product_id' => ! empty($data['product_id']) ? (int) $data['product_id'] : null,
                'blocks' => array_values($data['blocks'] ?? []),
                'bundle_offers' => array_values($data['bundle_offers'] ?? []),
                'theme_colors' => $data['theme_colors'] ?? $funnelPage->theme_colors,
                'is_digital' => (bool) ($data['is_digital'] ?? $funnelPage->is_digital),
                'is_published' => (bool) ($data['is_published'] ?? $funnelPage->is_published),
            ]);

            return $funnelPage->fresh(['product']);
        });

        $this->forgetFunnelCache((int) $updated->tenant_id, $oldSlug);
        $this->forgetFunnelCache((int) $updated->tenant_id, $updated->slug);

        return $updated;
    }

    /**
     * Delete a funnel page and purge its cached HTML.
     */
    public function deleteFunnel(FunnelPage $funnelPage): void
    {
        $tenantId = (int) $funnelPage->tenant_id;
        $slug = $funnelPage->slug;

        DB::transaction(function () use ($funnelPage): void {
            $funnelPage->delete();
        });

        $this->forgetFunnelCache($tenantId, $slug);
    }

    /**
     * Find the latest published funnel page for a tenant storefront home.
     */
    public function findLatestPublishedForTenant(Tenant $tenant): ?FunnelPage
    {
        return FunnelPage::query()
            ->where('tenant_id', $tenant->id)
            ->where('is_published', true)
            ->latest()
            ->first();
    }

    /**
     * Find a published funnel page by slug for a tenant or fail with 404.
     */
    public function findPublishedBySlug(Tenant $tenant, string $slug): FunnelPage
    {
        return FunnelPage::query()
            ->where('tenant_id', $tenant->id)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
    }

    /**
     * Find a tenant-owned funnel page by ID.
     */
    public function findByIdForTenant(Tenant $tenant, int $funnelPageId): ?FunnelPage
    {
        return FunnelPage::query()
            ->where('tenant_id', $tenant->id)
            ->find($funnelPageId);
    }

    /**
     * Clear the cached rendered HTML for a specific tenant funnel page.
     */
    public function forgetFunnelCache(int $tenantId, string $slug): void
    {
        Cache::forget("rendered_funnel_{$tenantId}_{$slug}");
    }

    /**
     * Generate a unique slug scoped to the tenant.
     */
    protected function generateUniqueSlug(Tenant $tenant, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);

        if ($base === '') {
            $base = 'offer-' . Str::lower(Str::random(5));
        }

        $candidate = $base;
        $suffix = 1;

        while (
            FunnelPage::withoutGlobalScope('tenant')
                ->where('tenant_id', $tenant->id)
                ->where('slug', $candidate)
                ->when($ignoreId, fn ($q, int $id) => $q->where('id', '!=', $id))
                ->exists()
        ) {
            $candidate = "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }
}
