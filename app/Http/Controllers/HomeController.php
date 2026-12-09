<?php

namespace App\Http\Controllers;

use App\Models\FunnelPage;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Render either the central SaaS homepage or the active tenant's storefront entry.
     */
    public function index(): View
    {
        if (app()->bound('current_tenant')) {
            /** @var Tenant $tenant */
            $tenant = app('current_tenant');

            $funnels = FunnelPage::query()
                ->with('product')
                ->where('is_published', true)
                ->latest()
                ->get();

            return view('storefront.home', [
                'tenant' => $tenant,
                'funnels' => $funnels,
            ]);
        }

        return view('welcome', [
            'templates' => $this->templateShowcase(),
        ]);
    }

    /**
     * Preview metadata for the 15 Bangla landing page templates.
     *
     * @return array<int, array<string, string>>
     */
    protected function templateShowcase(): array
    {
        return [
            ['slug' => 'panjabi-royal', 'name' => 'পাঞ্জাবি ল্যান্ডিং পেজ', 'category' => 'Fashion', 'palette' => 'bg-danger text-white', 'icon' => 'bi-gem', 'desc' => 'লুকবুক গ্যালারি, ফ্যাব্রিক জুম ও সাইজ চার্ট'],
            ['slug' => 'intelligence-book-combo', 'name' => 'ইন্টেলিজেন্স বুক কম্বো', 'category' => 'Kids & Books', 'palette' => 'bg-warning text-dark', 'icon' => 'bi-book-half', 'desc' => 'বইয়ের ভেতরের পাতা প্রিভিউ ও প্যারেন্ট রিভিউ'],
            ['slug' => 'portable-speaker-pro', 'name' => 'পোর্টেবল ব্লুটুথ স্পিকার', 'category' => 'Gadgets', 'palette' => 'bg-dark text-info', 'icon' => 'bi-speaker-fill', 'desc' => 'ব্যাটারি/ওয়াটারপ্রুফ ব্যাজ ও আনবক্সিং ভিডিও'],
            ['slug' => 'royal-attar-perfume', 'name' => 'আতর ও লাক্সারি পারফিউম', 'category' => 'Fragrance', 'palette' => 'bg-dark text-warning', 'icon' => 'bi-stars', 'desc' => 'ফ্র্যাগ্রেন্স নোটস পিরামিড ও গিফট বক্স অপশন'],
            ['slug' => 'food-safety-cover', 'name' => '৫-লেয়ার ফুড সেফটি কভার', 'category' => 'Kitchen', 'palette' => 'bg-success text-white', 'icon' => 'bi-shield-check', 'desc' => 'ধুলাবালি ও মাছি প্রতিরোধের বিফোর-আফটার'],
            ['slug' => 'iron-dish-rack', 'name' => '৩-লেয়ার আয়রন ডিশ র‍্যাক', 'category' => 'Home', 'palette' => 'bg-secondary text-white', 'icon' => 'bi-layers-fill', 'desc' => 'রাস্ট-প্রুফ প্রমাণ ও কিচেন ডাইমেনশন গাইড'],
            ['slug' => 'luxury-leather-belt', 'name' => 'লাক্সারি লেদার বেল্ট', 'category' => 'Accessories', 'palette' => 'bg-dark text-light', 'icon' => 'bi-award-fill', 'desc' => 'অটো-লক বকলস শোকেস ও অথেন্টিসিটি ব্যাজ'],
            ['slug' => 'digital-bundle-pro', 'name' => 'ডিজিটাল প্রোডাক্ট বান্ডেল', 'category' => 'Digital', 'palette' => 'bg-primary text-white', 'icon' => 'bi-cloud-arrow-down-fill', 'desc' => 'শিপিং ছাড়াই ইনস্ট্যান্ট ডিজিটাল ডাউনলোড মোড'],
            ['slug' => 'herbal-sugar-infusion', 'name' => 'হারবাল ব্লাড সুগার ইনফিউশন', 'category' => 'Herbal', 'palette' => 'bg-success text-white', 'icon' => 'bi-flower1', 'desc' => 'প্রাকৃতিক উপাদান কার্ড ও ডেইলি ইউজ রুটিন'],
            ['slug' => 'smart-scalp-massager', 'name' => 'স্মার্ট স্ক্যাল্প ম্যাসাজার', 'category' => 'Wellness', 'palette' => 'bg-info text-dark', 'icon' => 'bi-heart-pulse-fill', 'desc' => '৪-হেড রোটেশন হাইলাইট ও রিচার্জেবল ব্যাজ'],
            ['slug' => 'stress-relief-oil', 'name' => 'স্ট্রেস রিলিফ অয়েল', 'category' => 'Personal Care', 'palette' => 'bg-primary text-white', 'icon' => 'bi-droplet-fill', 'desc' => 'মাথাব্যথা ও ঘুমের প্রশান্তির সহজ ব্যবহারবিধি'],
            ['slug' => 'organic-honey-combo', 'name' => 'অর্গানিক মধু ও কালোজিরা', 'category' => 'Organic Food', 'palette' => 'bg-warning text-dark', 'icon' => 'bi-patch-check-fill', 'desc' => 'ল্যাব পিউরিটি সার্টিফিকেট ও জার কম্বো ডিল'],
            ['slug' => 'posture-corrector-belt', 'name' => 'অর্থোপেডিক পশ্চার বেল্ট', 'category' => 'Health', 'palette' => 'bg-info text-white', 'icon' => 'bi-person-standing', 'desc' => 'মেরুদণ্ডের সুরক্ষা ও ওয়েস্ট সাইজ সিলেক্টর'],
            ['slug' => 'solar-motion-light', 'name' => 'সোলার মোশন সিকিউরিটি লাইট', 'category' => 'Outdoor', 'palette' => 'bg-dark text-warning', 'icon' => 'bi-sun-fill', 'desc' => 'দিন-রাত উজ্জ্বলতার তুলনা ও IP65 ওয়াটারপ্রুফ'],
            ['slug' => 'herbal-hair-serum', 'name' => 'হারবাল অ্যান্টি-হেয়ারফল সিরাম', 'category' => 'Hair Care', 'palette' => 'bg-success text-white', 'icon' => 'bi-whatsapp', 'desc' => '১৫ ও ৩০ দিনের ফলাফল টাইমলাইন ও পরামর্শ'],
        ];
    }
}
