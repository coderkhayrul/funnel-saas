<?php

namespace Tests\Feature;

use App\Domains\Admin\Services\LandingPageCmsService;
use App\Domains\Tenant\Services\StoreOnboardingService;
use App\Models\FunnelTemplate;
use App\Models\User;
use Database\Seeders\FunnelTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CentralCmsAndMobileAppTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->forgetInstance('current_tenant');
        parent::tearDown();
    }

    public function test_central_homepage_renders_mobile_app_ui_and_seeded_template_previews(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);
        $this->seed(FunnelTemplateSeeder::class);

        $response = $this->get('http://funnel-saas.test/');

        $response->assertOk();
        $response->assertSee('manifest.json');
        $response->assertSee('mobile-app-bar');
        $response->assertSee('whatsapp-fab');
        $response->assertSee('images/demo/thumbnails/panjabi-royal.png');
        $response->assertSee('/templates/panjabi-royal/preview');

        $preview = $this->get('http://funnel-saas.test/templates/panjabi-royal/preview');
        $preview->assertOk();
        $preview->assertDontSee('data-livewire');
        $preview->assertSee('হোমপেজে ফিরুন');
        $preview->assertSee('Mobile (390px Frame)');
        $preview->assertSee('/register?template=panjabi-royal');
        $preview->assertSee('images/demo/templates/panjabi-royal.png');
        $preview->assertSee('images/demo/avatars/customer-');
        $preview->assertSee('oneStepCheckout(');
        $preview->assertDontSee('@variant-selected.window="selectedSize');

        // Verify Royal Attar preview renders without leaked x-data strings and ?embed=1 omits toolbar
        $attar = $this->get('http://funnel-saas.test/templates/royal-attar-perfume/preview');
        $attar->assertOk();
        $attar->assertSee('oneStepCheckout(');
        $attar->assertSee('সর্বমোট মূল্য');
        $attar->assertDontSee('@variant-selected.window="selectedSize');

        $embed = $this->get('http://funnel-saas.test/templates/royal-attar-perfume/preview?embed=1');
        $embed->assertOk();
        $embed->assertDontSee('হোমপেজে ফিরুন');
        $embed->assertSee('oneStepCheckout(');
    }

    public function test_super_admin_can_upload_template_thumbnail_and_preview_image(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);
        Storage::fake('public');
        $this->seed(FunnelTemplateSeeder::class);

        $admin = User::factory()->create(['is_super_admin' => true]);
        $template = FunnelTemplate::where('slug', 'royal-attar-perfume')->firstOrFail();

        $this->actingAs($admin)
            ->put("http://funnel-saas.test/admin/templates/{$template->id}", [
                'name' => $template->name,
                'category' => $template->category,
                'is_digital' => $template->is_digital ? '1' : '0',
                'is_active' => '1',
                'theme_colors_json' => json_encode($template->theme_colors),
                'default_blocks_json' => json_encode($template->default_blocks),
                'thumbnail' => UploadedFile::fake()->image('custom-thumb.png', 760, 480),
                'preview_image' => UploadedFile::fake()->image('custom-hero.png', 800, 600),
            ])
            ->assertRedirect('http://funnel-saas.test/admin/templates');

        $fresh = $template->fresh();
        $this->assertStringStartsWith('storage/templates/thumbnails/', (string) $fresh->thumbnail_url);
        $this->assertStringStartsWith('storage/templates/previews/', (string) $fresh->preview_image_url);

        Storage::disk('public')->assertExists(str_replace('storage/', '', (string) $fresh->thumbnail_url));
        Storage::disk('public')->assertExists(str_replace('storage/', '', (string) $fresh->preview_image_url));

        // Verify central homepage & live preview immediately display uploaded assets
        $this->get('http://funnel-saas.test/')
            ->assertOk()
            ->assertSee($fresh->thumbnail_url);

        $this->get('http://funnel-saas.test/templates/royal-attar-perfume/preview')
            ->assertOk()
            ->assertSee($fresh->preview_image_url);
    }

    public function test_registering_with_template_parameter_clones_chosen_template_as_starter_funnel(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);
        $this->seed(FunnelTemplateSeeder::class);

        $this->post('http://funnel-saas.test/register', [
            'name' => 'Attar Merchant',
            'email' => 'attar-owner@example.com',
            'phone' => '01788776655',
            'store_name' => 'Royal Oud Shop',
            'template' => 'royal-attar-perfume',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect();

        $tenant = \App\Models\Tenant::where('subdomain', 'royal-oud-shop')->firstOrFail();
        $funnel = \App\Models\FunnelPage::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->firstOrFail();

        $this->assertTrue((bool) $funnel->is_published);
        $this->assertSame('royal-attar-perfume', $funnel->template?->slug);
        $this->assertNotNull($funnel->funnel_template_id);
    }

    public function test_super_admin_cms_updates_reflect_immediately_on_central_homepage(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);
        Storage::fake('public');

        $admin = User::factory()->create([
            'is_super_admin' => true,
        ]);

        // Warm CMS cache first
        $this->get('http://funnel-saas.test/')
            ->assertOk()
            ->assertDontSee('সুপার সেলস হেডলাইন ২০২৬');

        // 1. Update Brand & Hero with image upload
        $this->actingAs($admin)
            ->put('http://funnel-saas.test/admin/cms/hero', [
                'site_name' => 'BanglaFunnel Pro',
                'logo_file' => UploadedFile::fake()->image('logo.png', 160, 48),
                'hero_image_file' => UploadedFile::fake()->image('hero.png', 800, 600),
                'announcement_enabled' => '1',
                'announcement_text' => 'স্পেশাল ঈদ অ্যানাউন্সমেন্ট বার',
                'hero_badge' => 'নতুন আপডেট ব্যাজ',
                'hero_headline' => 'সুপার সেলস হেডলাইন ২০২৬',
                'hero_subtitle' => 'ডায়নামিক সাবটাইটেল কন্টেন্ট',
                'primary_cta_text' => 'এখনই শুরু করুন প্রো',
                'trust_stores_value' => '৫,০০০+',
                'trust_stores_label' => 'ভেরিফায়েড স্টোর',
                'trust_orders_value' => '২৫ লক্ষ+',
                'trust_orders_label' => 'মোট অর্ডার',
                'trust_success_value' => '৯৮%',
                'trust_success_label' => 'ডেলিভারি সাকসেস',
            ])
            ->assertRedirect('http://funnel-saas.test/admin/cms?tab=hero');

        // 2. Update Pricing
        $this->actingAs($admin)
            ->put('http://funnel-saas.test/admin/cms/pricing', [
                'plan_title' => 'ডায়নামিক প্রাইসিং প্ল্যান',
                'monthly_fee' => 149,
                'per_order_fee' => 1.5,
                'trial_bonus' => 75,
                'features_lines' => "আনলিমিটেড ফানেল\nবাল্ক ইনভয়েস প্রিন্ট",
            ])
            ->assertRedirect('http://funnel-saas.test/admin/cms?tab=pricing');

        // 3. Update Testimonials & FAQs
        $this->actingAs($admin)
            ->put('http://funnel-saas.test/admin/cms/social', [
                'testimonials' => [
                    [
                        'name' => 'আরিফ চৌধুরী',
                        'store_name' => 'Chittagong Mart',
                        'existing_avatar' => 'images/demo/avatar-1.png',
                        'rating' => 5,
                        'quote' => 'সিএমএস থেকে যোগ করা নতুন রিভিউ।',
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'কাস্টম FAQ প্রশ্ন?',
                        'answer' => 'হ্যাঁ, এটি সিএমএস থেকে ডায়নামিকভাবে এসেছে।',
                    ],
                ],
            ])
            ->assertRedirect('http://funnel-saas.test/admin/cms?tab=social');

        // 4. Update Contact & WhatsApp
        $this->actingAs($admin)
            ->put('http://funnel-saas.test/admin/cms/contact', [
                'support_phone' => '+880 1999-888777',
                'whatsapp_number' => '8801999888777',
                'whatsapp_greeting' => 'Hello',
                'support_email' => 'care@banglafunnel.com',
                'office_address' => 'Banani, Dhaka',
                'facebook_url' => 'https://facebook.com/banglafunnel',
                'youtube_url' => 'https://youtube.com/@banglafunnel',
                'footer_about' => 'কাস্টম ফুটার বর্ণনা।',
                'footer_copyright' => 'কপিরাইট ২০২৬।',
            ])
            ->assertRedirect('http://funnel-saas.test/admin/cms?tab=contact');

        $home = $this->get('http://funnel-saas.test/');
        $home->assertOk();
        $home->assertSee('BanglaFunnel Pro');
        $home->assertSee('সুপার সেলস হেডলাইন ২০২৬');
        $home->assertSee('স্পেশাল ঈদ অ্যানাউন্সমেন্ট বার');
        $home->assertSee('ডায়নামিক প্রাইসিং প্ল্যান');
        $home->assertSee('আরিফ চৌধুরী');
        $home->assertSee('কাস্টম FAQ প্রশ্ন?');
        $home->assertSee('https://wa.me/8801999888777');
        $home->assertSee('care@banglafunnel.com');

        $this->assertTrue(Cache::has(LandingPageCmsService::CACHE_KEY));
    }

    public function test_admin_cms_is_blocked_on_tenant_subdomain(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Tenant Owner',
            'email' => 'tenant-cms@example.com',
            'phone' => '01733445566',
            'store_name' => 'CMS Guard Store',
            'password' => 'password123',
        ]);

        $admin = User::factory()->create(['is_super_admin' => true]);

        $this->actingAs($admin)
            ->get("http://{$result['tenant']->subdomain}.funnel-saas.test/admin/cms")
            ->assertNotFound();
    }
}
