<?php

namespace Tests\Feature;

use App\Domains\Tenant\Services\StoreOnboardingService;
use App\Livewire\Dashboard\FunnelBuilder;
use App\Models\FunnelPage;
use App\Models\FunnelTemplate;
use App\Models\Product;
use Database\Seeders\FunnelTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class Phase3CatalogTemplatesAndBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->forgetInstance('current_tenant');
        parent::tearDown();
    }

    public function test_seeder_populates_all_15_unique_templates_with_digital_mode(): void
    {
        $this->seed(FunnelTemplateSeeder::class);

        $this->assertSame(15, FunnelTemplate::count());

        $expectedSlugs = [
            'panjabi-royal',
            'intelligence-book-combo',
            'portable-speaker-pro',
            'royal-attar-perfume',
            'food-safety-cover',
            'iron-dish-rack',
            'luxury-leather-belt',
            'digital-bundle-pro',
            'herbal-sugar-infusion',
            'smart-scalp-massager',
            'stress-relief-oil',
            'organic-honey-combo',
            'posture-corrector-belt',
            'solar-motion-light',
            'herbal-hair-serum',
        ];

        foreach ($expectedSlugs as $slug) {
            $this->assertDatabaseHas('funnel_templates', ['slug' => $slug, 'is_active' => true]);
        }

        $digitalTemplate = FunnelTemplate::where('slug', 'digital-bundle-pro')->firstOrFail();
        $this->assertTrue($digitalTemplate->is_digital);
    }

    public function test_product_crud_handles_image_variants_and_purges_funnel_cache(): void
    {
        Storage::fake('public');
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Catalog Merchant',
            'email' => 'catalog@example.com',
            'phone' => '01722334455',
            'store_name' => 'Catalog Store',
            'password' => 'password123',
        ]);

        $user = $result['user'];
        $tenant = $result['tenant'];
        $funnel = $result['funnel'];
        $host = "http://{$tenant->subdomain}.funnel-saas.test";

        // Create product
        $this->actingAs($user)
            ->post("{$host}/dashboard/products", [
                'name' => 'Royal Panjabi Gold',
                'sku' => 'PNJ-999',
                'purchase_price' => 800,
                'selling_price' => 1490,
                'stock_quantity' => 30,
                'weight_grams' => 350,
                'variant_sizes' => 'M, L, XL',
                'variant_colors' => 'Maroon, Black',
                'image' => UploadedFile::fake()->image('panjabi.jpg'),
            ])
            ->assertRedirect("{$host}/dashboard/products");

        $product = Product::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('sku', 'PNJ-999')
            ->firstOrFail();

        $this->assertSame(['M', 'L', 'XL'], $product->variants['sizes']);
        $this->assertSame(['Maroon', 'Black'], $product->variants['colors']);
        Storage::disk('public')->assertExists($product->image);

        // Seed fake rendered funnel cache entry
        $cacheKey = "rendered_funnel_{$tenant->id}_{$funnel->slug}";
        Cache::put($cacheKey, '<html>cached</html>', 3600);
        $this->assertNotNull(Cache::get($cacheKey));

        // Update product -> must purge funnel cache
        $this->actingAs($user)
            ->put("{$host}/dashboard/products/{$product->id}", [
                'name' => 'Royal Panjabi Gold v2',
                'sku' => 'PNJ-999',
                'purchase_price' => 850,
                'selling_price' => 1590,
                'stock_quantity' => 28,
                'weight_grams' => 350,
                'variant_sizes' => 'M, L',
                'variant_colors' => 'Maroon',
            ])
            ->assertRedirect("{$host}/dashboard/products");

        $this->assertNull(Cache::get($cacheKey));
        $this->assertSame('Royal Panjabi Gold v2', $product->fresh()->name);

        // Delete product -> cleans image
        $imagePath = $product->image;
        $this->actingAs($user)
            ->delete("{$host}/dashboard/products/{$product->id}")
            ->assertRedirect("{$host}/dashboard/products");

        Storage::disk('public')->assertMissing($imagePath);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_template_gallery_preview_clone_and_livewire_builder_work_end_to_end(): void
    {
        $this->seed(FunnelTemplateSeeder::class);
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Builder Merchant',
            'email' => 'builder@example.com',
            'phone' => '01822334455',
            'store_name' => 'Builder Store',
            'password' => 'password123',
        ]);

        $user = $result['user'];
        $tenant = $result['tenant'];
        $host = "http://{$tenant->subdomain}.funnel-saas.test";

        // Templates gallery displays 15 templates
        $this->actingAs($user)
            ->get("{$host}/dashboard/templates")
            ->assertOk()
            ->assertSee('panjabi-royal')
            ->assertSee('digital-bundle-pro');

        $digitalTemplate = FunnelTemplate::where('slug', 'digital-bundle-pro')->firstOrFail();

        // Template preview renders without Livewire scripts
        $previewResponse = $this->actingAs($user)
            ->get("{$host}/dashboard/templates/{$digitalTemplate->id}/preview")
            ->assertOk()
            ->assertSee('ইনস্ট্যান্ট ডিজিটাল ডেলিভারি মোড');
        $this->assertStringNotContainsString('livewire', strtolower($previewResponse->getContent()));

        // 1-click clone template
        $cloneResponse = $this->actingAs($user)
            ->post("{$host}/dashboard/templates/{$digitalTemplate->id}/use");

        $clonedFunnel = FunnelPage::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('funnel_template_id', $digitalTemplate->id)
            ->firstOrFail();

        $cloneResponse->assertRedirect("{$host}/dashboard/funnels/{$clonedFunnel->id}/builder");
        $this->assertTrue($clonedFunnel->is_digital);

        // Livewire Builder mounts, reorders, adds block, and publishes (purging Redis cache)
        app()->instance('current_tenant', $tenant);
        $cacheKey = "rendered_funnel_{$tenant->id}_{$clonedFunnel->slug}";
        Cache::put($cacheKey, '<html>stale</html>', 3600);

        $originalFirstId = $clonedFunnel->blocks[0]['id'];
        $originalSecondId = $clonedFunnel->blocks[1]['id'];
        $remainingIds = array_map(fn (array $b): string => $b['id'], array_slice($clonedFunnel->blocks, 2));

        Livewire::actingAs($user)
            ->test(FunnelBuilder::class, ['funnelPage' => $clonedFunnel])
            ->assertSet('title', $clonedFunnel->title)
            ->call('reorderBlocks', array_merge([$originalSecondId, $originalFirstId], $remainingIds))
            ->call('addBlock', 'review_gallery')
            ->set('title', 'Updated Digital Offer')
            ->call('save', true)
            ->assertSet('isPublished', true);

        $refreshed = $clonedFunnel->fresh();
        $refreshedBlocks = $refreshed->blocks;
        $lastBlock = end($refreshedBlocks);
        $this->assertTrue($refreshed->is_published);
        $this->assertSame('Updated Digital Offer', $refreshed->title);
        $this->assertSame($originalSecondId, $refreshedBlocks[0]['id']);
        $this->assertSame('review_gallery', $lastBlock['type']);
        $this->assertNull(Cache::get($cacheKey));

        // Funnels index & preview
        $this->actingAs($user)
            ->get("{$host}/dashboard/funnels")
            ->assertOk()
            ->assertSee('Updated Digital Offer');
    }
}
