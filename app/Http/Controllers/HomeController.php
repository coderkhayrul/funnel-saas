<?php

namespace App\Http\Controllers;

use App\Domains\Admin\Services\LandingPageCmsService;
use App\Models\FunnelTemplate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function __construct(
        protected StorefrontController $storefrontController,
        protected LandingPageCmsService $cmsService
    ) {}

    /**
     * Render either the central SaaS homepage or the active tenant's storefront entry.
     */
    public function index(): Response|View
    {
        if (app()->bound('current_tenant')) {
            return $this->storefrontController->home();
        }

        $templates = $this->templateShowcase();
        $categories = collect($templates)->pluck('category')->unique()->values()->all();

        return view('welcome', [
            'cms' => $this->cmsService->getAll(),
            'templates' => $templates,
            'categories' => $categories,
        ]);
    }

    /**
     * Load live seeded templates with local demo image paths and clean fallbacks.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function templateShowcase(): array
    {
        $fallbacks = $this->fallbackTemplates();

        if (! Schema::hasTable('funnel_templates')) {
            return $fallbacks;
        }

        $dbTemplates = FunnelTemplate::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        if ($dbTemplates->isEmpty()) {
            return $fallbacks;
        }

        $fallbackBySlug = collect($fallbacks)->keyBy('slug');

        return $dbTemplates->map(function (FunnelTemplate $tpl) use ($fallbackBySlug): array {
            $fallback = $fallbackBySlug->get($tpl->slug, []);
            $heroBlock = collect($tpl->default_blocks ?? [])->first(fn (array $b): bool => in_array($b['type'] ?? '', ['hero_split', 'hero_video'], true))
                ?? collect($tpl->default_blocks ?? [])->first();

            return [
                'slug' => $tpl->slug,
                'name' => $tpl->name,
                'category' => $tpl->category,
                'thumbnail_url' => $tpl->thumbnail_url ?: ($tpl->preview_image ?: ($fallback['thumbnail_url'] ?? "images/demo/thumbnails/{$tpl->slug}.png")),
                'preview_image' => $tpl->preview_image_url ?: ($tpl->preview_image ?: ($fallback['preview_image'] ?? "images/demo/templates/{$tpl->slug}.png")),
                'primary' => $tpl->theme_colors['primary'] ?? ($fallback['primary'] ?? '#4f46e5'),
                'accent' => $tpl->theme_colors['accent'] ?? ($fallback['accent'] ?? '#f59e0b'),
                'icon' => $fallback['icon'] ?? 'bi-layout-text-window-reverse',
                'desc' => $heroBlock['badge'] ?? ($fallback['desc'] ?? 'মোবাইল-ফার্স্ট ওয়ান-স্টেপ চেকআউট টেমপ্লেট'),
                'badge_tag' => $tpl->is_digital ? 'Digital' : ($fallback['badge_tag'] ?? 'Popular'),
                'sections_count' => count($tpl->default_blocks ?? []),
                'is_digital' => (bool) $tpl->is_digital,
                'preview_url' => route('templates.preview', $tpl->slug, false),
            ];
        })->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function fallbackTemplates(): array
    {
        return [
            ['slug' => 'panjabi-royal', 'name' => 'পাঞ্জাবি ল্যান্ডিং পেজ', 'category' => 'Fashion & Apparel', 'badge_tag' => 'Best Seller', 'thumbnail_url' => 'images/demo/thumbnails/panjabi-royal.png', 'preview_image' => 'images/demo/templates/panjabi-royal.png', 'primary' => '#6b0f1a', 'accent' => '#d4af37', 'icon' => 'bi-gem', 'desc' => 'লুকবুক গ্যালারি, ফ্যাব্রিক জুম ও সাইজ চার্ট', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'intelligence-book-combo', 'name' => 'ইন্টেলিজেন্স বুক কম্বো', 'category' => 'Books & Education', 'badge_tag' => 'Hot', 'thumbnail_url' => 'images/demo/thumbnails/intelligence-book-combo.png', 'preview_image' => 'images/demo/templates/intelligence-book-combo.png', 'primary' => '#1e3a8a', 'accent' => '#facc15', 'icon' => 'bi-book-half', 'desc' => 'বইয়ের ভেতরের পাতা প্রিভিউ ও প্যারেন্ট রিভিউ', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'portable-speaker-pro', 'name' => 'পোর্টেবল ব্লুটুথ স্পিকার', 'category' => 'Gadgets & Tech', 'badge_tag' => 'Popular', 'thumbnail_url' => 'images/demo/thumbnails/portable-speaker-pro.png', 'preview_image' => 'images/demo/templates/portable-speaker-pro.png', 'primary' => '#0ea5e9', 'accent' => '#38bdf8', 'icon' => 'bi-speaker-fill', 'desc' => 'ব্যাটারি/ওয়াটারপ্রুফ ব্যাজ ও আনবক্সিং ভিডিও', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'royal-attar-perfume', 'name' => 'আতর ও লাক্সারি পারফিউম', 'category' => 'Attar & Perfume', 'badge_tag' => 'Hot', 'thumbnail_url' => 'images/demo/thumbnails/royal-attar-perfume.png', 'preview_image' => 'images/demo/templates/royal-attar-perfume.png', 'primary' => '#b45309', 'accent' => '#eab308', 'icon' => 'bi-stars', 'desc' => 'ফ্র্যাগ্রেন্স নোটস পিরামিড ও গিফট বক্স অপশন', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'food-safety-cover', 'name' => '৫-লেয়ার ফুড সেফটি কভার', 'category' => 'Home & Kitchen', 'badge_tag' => 'Trending', 'thumbnail_url' => 'images/demo/thumbnails/food-safety-cover.png', 'preview_image' => 'images/demo/templates/food-safety-cover.png', 'primary' => '#047857', 'accent' => '#34d399', 'icon' => 'bi-shield-check', 'desc' => 'ধুলাবালি ও মাছি প্রতিরোধের বিফোর-আফটার', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'iron-dish-rack', 'name' => '৩-লেয়ার আয়রন ডিশ র‍্যাক', 'category' => 'Home & Kitchen', 'badge_tag' => 'Popular', 'thumbnail_url' => 'images/demo/thumbnails/iron-dish-rack.png', 'preview_image' => 'images/demo/templates/iron-dish-rack.png', 'primary' => '#334155', 'accent' => '#f97316', 'icon' => 'bi-layers-fill', 'desc' => 'রাস্ট-প্রুফ প্রমাণ ও কিচেন ডাইমেনশন গাইড', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'luxury-leather-belt', 'name' => 'লাক্সারি লেদার বেল্ট', 'category' => 'Fashion & Apparel', 'badge_tag' => 'Featured', 'thumbnail_url' => 'images/demo/thumbnails/luxury-leather-belt.png', 'preview_image' => 'images/demo/templates/luxury-leather-belt.png', 'primary' => '#431407', 'accent' => '#d97706', 'icon' => 'bi-award-fill', 'desc' => 'অটো-লক বকলস শোকেস ও অথেন্টিসিটি ব্যাজ', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'digital-bundle-pro', 'name' => 'ডিজিটাল প্রোডাক্ট বান্ডেল', 'category' => 'Digital Products', 'badge_tag' => 'Digital', 'thumbnail_url' => 'images/demo/thumbnails/digital-bundle-pro.png', 'preview_image' => 'images/demo/templates/digital-bundle-pro.png', 'primary' => '#4f46e5', 'accent' => '#a855f7', 'icon' => 'bi-cloud-arrow-down-fill', 'desc' => 'শিপিং ছাড়াই ইনস্ট্যান্ট ডিজিটাল ডাউনলোড মোড', 'sections_count' => 8, 'is_digital' => true, 'preview_url' => '#'],
            ['slug' => 'herbal-sugar-infusion', 'name' => 'হারবাল ব্লাড সুগার ইনফিউশন', 'category' => 'Health & Herbal', 'badge_tag' => 'Hot', 'thumbnail_url' => 'images/demo/thumbnails/herbal-sugar-infusion.png', 'preview_image' => 'images/demo/templates/herbal-sugar-infusion.png', 'primary' => '#14532d', 'accent' => '#84cc16', 'icon' => 'bi-flower1', 'desc' => 'প্রাকৃতিক উপাদান কার্ড ও ডেইলি ইউজ রুটিন', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'smart-scalp-massager', 'name' => 'স্মার্ট স্ক্যাল্প ম্যাসাজার', 'category' => 'Health & Herbal', 'badge_tag' => 'Popular', 'thumbnail_url' => 'images/demo/thumbnails/smart-scalp-massager.png', 'preview_image' => 'images/demo/templates/smart-scalp-massager.png', 'primary' => '#0d9488', 'accent' => '#67e8f9', 'icon' => 'bi-heart-pulse-fill', 'desc' => '৪-হেড রোটেশন হাইলাইট ও রিচার্জেবল ব্যাজ', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'stress-relief-oil', 'name' => 'স্ট্রেস রিলিফ অয়েল', 'category' => 'Health & Herbal', 'badge_tag' => 'Trending', 'thumbnail_url' => 'images/demo/thumbnails/stress-relief-oil.png', 'preview_image' => 'images/demo/templates/stress-relief-oil.png', 'primary' => '#581c87', 'accent' => '#c084fc', 'icon' => 'bi-droplet-fill', 'desc' => 'মাথাব্যথা ও ঘুমের প্রশান্তির সহজ ব্যবহারবিধি', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'organic-honey-combo', 'name' => 'অর্গানিক মধু ও কালোজিরা', 'category' => 'Organic Food', 'badge_tag' => 'Best Seller', 'thumbnail_url' => 'images/demo/thumbnails/organic-honey-combo.png', 'preview_image' => 'images/demo/templates/organic-honey-combo.png', 'primary' => '#92400e', 'accent' => '#fbbf24', 'icon' => 'bi-patch-check-fill', 'desc' => 'ল্যাব পিউরিটি সার্টিফিকেট ও জার কম্বো ডিল', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'posture-corrector-belt', 'name' => 'অর্থোপেডিক পশ্চার বেল্ট', 'category' => 'Health & Herbal', 'badge_tag' => 'Popular', 'thumbnail_url' => 'images/demo/thumbnails/posture-corrector-belt.png', 'preview_image' => 'images/demo/templates/posture-corrector-belt.png', 'primary' => '#0369a1', 'accent' => '#38bdf8', 'icon' => 'bi-person-standing', 'desc' => 'মেরুদণ্ডের সুরক্ষা ও ওয়েস্ট সাইজ সিলেক্টর', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'solar-motion-light', 'name' => 'সোলার মোশন সিকিউরিটি লাইট', 'category' => 'Gadgets & Tech', 'badge_tag' => 'Hot', 'thumbnail_url' => 'images/demo/thumbnails/solar-motion-light.png', 'preview_image' => 'images/demo/templates/solar-motion-light.png', 'primary' => '#111827', 'accent' => '#facc15', 'icon' => 'bi-sun-fill', 'desc' => 'দিন-রাত উজ্জ্বলতার তুলনা ও IP65 ওয়াটারপ্রুফ', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
            ['slug' => 'herbal-hair-serum', 'name' => 'হারবাল অ্যান্টি-হেয়ারফল সিরাম', 'category' => 'Health & Herbal', 'badge_tag' => 'Trending', 'thumbnail_url' => 'images/demo/thumbnails/herbal-hair-serum.png', 'preview_image' => 'images/demo/templates/herbal-hair-serum.png', 'primary' => '#166534', 'accent' => '#f59e0b', 'icon' => 'bi-flower3', 'desc' => '১৫ ও ৩০ দিনের ফলাফল টাইমলাইন ও পরামর্শ', 'sections_count' => 8, 'is_digital' => false, 'preview_url' => '#'],
        ];
    }
}
