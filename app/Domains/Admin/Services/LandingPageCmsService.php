<?php

namespace App\Domains\Admin\Services;

use App\Models\SystemSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LandingPageCmsService
{
    public const CACHE_KEY = 'central_cms_content';

    public const GROUP = 'central_cms';

    /**
     * Return all CMS sections merged with sensible Bangla defaults, cached in Redis.
     *
     * @return array<string, mixed>
     */
    public function getAll(): array
    {
        if (! Schema::hasTable('system_settings')) {
            return $this->defaults();
        }

        $stored = Cache::remember(self::CACHE_KEY, now()->addHours(12), function (): array {
            return SystemSetting::query()
                ->where('group', self::GROUP)
                ->get()
                ->mapWithKeys(function (SystemSetting $setting): array {
                    $decoded = json_decode((string) $setting->value, true);

                    return [$setting->key => is_array($decoded) ? $decoded : $setting->value];
                })
                ->all();
        });

        $defaults = $this->defaults();

        return [
            'brand_hero' => array_merge($defaults['brand_hero'], is_array($stored['brand_hero'] ?? null) ? $stored['brand_hero'] : []),
            'steps' => is_array($stored['steps'] ?? null) && $stored['steps'] !== [] ? array_values($stored['steps']) : $defaults['steps'],
            'features' => is_array($stored['features'] ?? null) && $stored['features'] !== [] ? array_values($stored['features']) : $defaults['features'],
            'pricing' => array_merge($defaults['pricing'], is_array($stored['pricing'] ?? null) ? $stored['pricing'] : []),
            'testimonials' => is_array($stored['testimonials'] ?? null) ? array_values($stored['testimonials']) : $defaults['testimonials'],
            'faqs' => is_array($stored['faqs'] ?? null) ? array_values($stored['faqs']) : $defaults['faqs'],
            'contact' => array_merge($defaults['contact'], is_array($stored['contact'] ?? null) ? $stored['contact'] : []),
        ];
    }

    /**
     * Default dynamic Bangla CMS content so the central SaaS site is rich immediately.
     *
     * @return array<string, mixed>
     */
    public function defaults(): array
    {
        return [
            'brand_hero' => [
                'site_name' => config('app.name', 'FunnelSaaS'),
                'logo_path' => '',
                'announcement_enabled' => true,
                'announcement_text' => 'নতুন মার্চেন্ট অফার: ৩০ সেকেন্ডে ফ্রি স্টোর খুললেই ৳৫০ ওয়েলকাম ওয়ালেট বোনাস (প্রথম ৫০টি অর্ডার ফ্রি)!',
                'hero_badge' => '৩০ সেকেন্ডে আপনার অনলাইন স্টোর তৈরি করুন',
                'hero_headline' => 'হাই-কনভার্টিং বাংলা ল্যান্ডিং পেজ ও ১-স্টেপ ক্যাশ-অন-ডেলিভারি চেকআউট',
                'hero_subtitle' => 'ফেসবুক ও টিকটক বিজ্ঞাপন থেকে সরাসরি অর্ডার কনফার্ম করুন। ইনকমপ্লিট লিড ক্যাপচার, ফ্রড শিল্ড, স্টেডফাস্ট/পাঠাও অটো-বুকিং ও প্রফিট অ্যানালিটিক্স—সব এক মোবাইল অ্যাপের মতো অভিজ্ঞতায়।',
                'primary_cta_text' => 'ফ্রি স্টোর খুলুন (৳৫০ বোনাস)',
                'hero_image_path' => 'images/demo/hero-dashboard-mockup.png',
                'trust_stores_label' => 'সক্রিয় মার্চেন্ট স্টোর',
                'trust_stores_value' => '২,৪৫০+',
                'trust_orders_label' => 'সফল ডেলিভারি অর্ডার',
                'trust_orders_value' => '১৮.৫ লক্ষ+',
                'trust_success_label' => 'অর্ডার কনভার্শন রেট',
                'trust_success_value' => '৯৬.৪%',
            ],
            'steps' => [
                [
                    'title' => '১. ৩০ সেকেন্ডে ফ্রি স্টোর খুলুন',
                    'desc' => 'স্টোরের নাম ও মোবাইল নম্বর দিয়ে সাইনআপ করুন—সাথে সাথেই সাবডোমেইন ও ৳৫০ বোনাস পাবেন।',
                    'icon' => 'bi-rocket-takeoff-fill',
                ],
                [
                    'title' => '২. ১৫টি রেডি বাংলা টেমপ্লেট বেছে নিন',
                    'desc' => 'পছন্দের টেমপ্লেটে ১-ক্লিক করে প্রোডাক্ট, ছবি, সাইজ ও কম্বো অফার সেট করে পাবলিশ করুন।',
                    'icon' => 'bi-palette2',
                ],
                [
                    'title' => '৩. অ্যাড চালিয়ে অটো অর্ডার ও কুরিয়ার বুকিং',
                    'desc' => 'অর্ডার আসলে ফ্রড স্কোর দেখে ১-ক্লিকে Steadfast, Pathao বা RedX-এ পার্সেল পাঠান।',
                    'icon' => 'bi-truck',
                ],
            ],
            'features' => [
                [
                    'icon' => 'bi-lightning-charge-fill',
                    'title' => '১-স্টেপ বাংলা COD চেকআউট',
                    'desc' => 'কার্ট বা লগইন ছাড়াই কাস্টমার এক পেজে নাম, ফোন ও ঠিকানা দিয়ে অর্ডার কনফার্ম করবে।',
                ],
                [
                    'icon' => 'bi-telephone-inbound-fill',
                    'title' => 'ইনকমপ্লিট অর্ডার রিকভারি',
                    'desc' => 'অর্ডার সাবমিট না করলেও ১১ ডিজিটের মোবাইল নম্বর সাথে সাথে লিড হিসেবে সেভ হয়ে যায়।',
                ],
                [
                    'icon' => 'bi-shield-check',
                    'title' => 'স্মার্ট ফ্রড শিল্ড ও রেশিও চেক',
                    'desc' => 'কাস্টমারের আগের রিটার্ন হিস্ট্রি ও কুরিয়ার ডেলিভারি সাকসেস রেট অর্ডারের পাশেই দেখুন।',
                ],
                [
                    'icon' => 'bi-box-seam-fill',
                    'title' => '১-ক্লিক কুরিয়ার ও বাল্ক ইনভয়েস',
                    'desc' => 'Steadfast, Pathao ও RedX বুকিং এবং A4 বা 80mm থার্মাল প্রিন্টার ইনভয়েস প্রিন্ট।',
                ],
                [
                    'icon' => 'bi-graph-up-arrow',
                    'title' => 'সার্ভার-সাইড পিক্সেল (Meta CAPI)',
                    'desc' => 'Meta CAPI, TikTok Events API ও GA4 ডিডুপ্লিকেশন থাকায় অ্যাডের ROAS দ্বিগুণ হয়।',
                ],
                [
                    'icon' => 'bi-cash-coin',
                    'title' => 'প্রকৃত নেট প্রফিট ক্যালকুলেটর',
                    'desc' => 'প্রোডাক্ট কেনা দাম, ডলার অ্যাড স্পেন্ড, কুরিয়ার চার্জ ও রিটার্ন বাদ দিয়ে আসল লাভ দেখুন।',
                ],
            ],
            'pricing' => [
                'plan_title' => 'পে-অ্যাজ-ইউ-গো স্মার্ট প্ল্যান',
                'monthly_fee' => 99,
                'per_order_fee' => 1,
                'trial_bonus' => 50,
                'features_list' => [
                    'আনলিমিটেড প্রোডাক্ট ও হাই-স্পিড Redis ল্যান্ডিং পেজ',
                    '১৫টি প্রিমিয়াম বাংলা নিশ টেমপ্লেট সম্পূর্ণ ফ্রি',
                    'ইনকমপ্লিট লিড ক্যাপচার ও WhatsApp রিকভারি বাটন',
                    'Steadfast, Pathao ও RedX ১-ক্লিক কুরিয়ার ইন্টিগ্রেশন',
                    'Meta CAPI, TikTok Events API এবং ফ্রড চেকার',
                    'ফ্রি সাবডোমেইন + নিজস্ব কাস্টম ডোমেইন SSL সাপোর্ট',
                ],
            ],
            'testimonials' => [
                [
                    'name' => 'রাকিবুল ইসলাম',
                    'store_name' => 'Royal Attire BD',
                    'avatar' => 'images/demo/avatar-1.png',
                    'rating' => 5,
                    'quote' => 'আগে ওয়ার্ডপ্রেস সাইট স্লো থাকায় অনেক কাস্টমার হারাতাম। FunnelSaaS-এ শিফট করার পর আমার পাঞ্জাবির অ্যাড থেকে কনভার্শন রেট প্রায় দ্বিগুণ হয়েছে!',
                ],
                [
                    'name' => 'নুসরাত জাহান মিম',
                    'store_name' => 'Herbal Care House',
                    'avatar' => 'images/demo/avatar-2.png',
                    'rating' => 5,
                    'quote' => 'ইনকমপ্লিট লিড ফিচারের কারণে প্রতিদিন ১৫-২০টা বাতিল হতে যাওয়া অর্ডার ফোনে কথা বলে কনফার্ম করতে পারছি। সিস্টেমটা দারুণ ফাস্ট।',
                ],
                [
                    'name' => 'তানভীর মাহমুদ',
                    'store_name' => 'Gadget Zone Dhaka',
                    'avatar' => 'images/demo/avatar-3.png',
                    'rating' => 5,
                    'quote' => 'অর্ডার প্রতি মাত্র ৳১ খরচ আর ফ্রড চেকার থাকায় ফেক অর্ডার অনেক কমেছে। স্টাফদের আলাদা অ্যাক্সেস দেওয়া যায় বলে ব্যবসা ম্যানেজ করা সহজ।',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'স্টোর তৈরি করতে কত সময় লাগে?',
                    'answer' => 'মাত্র ৩০ সেকেন্ড! রেজিস্ট্রেশন করার সাথে সাথেই আপনার সাবডোমেইন, ৳৫০ ওয়ালেট বোনাস এবং একটি স্টার্টার প্রোডাক্ট ও ফানেল পেজ অটোমেটিক তৈরি হয়ে যায়।',
                ],
                [
                    'question' => 'ওয়ালেট ব্যালেন্স এবং প্রতি অর্ডার ৳১ ফি কীভাবে কাজ করে?',
                    'answer' => 'নতুন একাউন্টে ৳৫০ ফ্রি বোনাস পাবেন। প্রতিটি নতুন অর্ডারের জন্য ওয়ালেট থেকে মাত্র ৳১.০০ চার্জ হয়। bKash, Nagad বা UddoktaPay দিয়ে যেকোনো সময় রিচার্জ করতে পারবেন।',
                ],
                [
                    'question' => 'নিজের কাস্টম ডোমেইন (.com বা .com.bd) যুক্ত করা যাবে কি?',
                    'answer' => 'হ্যাঁ, আপনি ফ্রি সাবডোমেইনের পাশাপাশি ড্যাশবোর্ডের Domain Settings থেকে আপনার নিজের কাস্টম ডোমেইন অটোমেটিক SSL সহ কানেক্ট করতে পারবেন।',
                ],
                [
                    'question' => 'কুরিয়ার, ফ্রড চেক এবং Meta CAPI ট্র্যাকিং সুবিধা কি আছে?',
                    'answer' => 'হ্যাঁ, Steadfast, Pathao ও RedX ১-ক্লিক পার্সেল বুকিং, কাস্টমারের ডেলিভারি সাকসেস রেশিও চেক এবং Meta CAPI / TikTok / GA4 সার্ভার-সাইড ট্র্যাকিং বিল্ট-ইন রয়েছে।',
                ],
            ],
            'contact' => [
                'support_phone' => '+880 1700-000000',
                'whatsapp_number' => '8801700000000',
                'whatsapp_greeting' => 'আসসালামু আলাইকুম! আমি FunnelSaaS সম্পর্কে জানতে চাই।',
                'support_email' => 'support@funnel-saas.test',
                'office_address' => 'লেভেল ৪, বাড়ি ১২, রোড ৫, ধানমন্ডি, ঢাকা-১২০৫',
                'facebook_url' => 'https://facebook.com',
                'youtube_url' => 'https://youtube.com',
                'footer_about' => 'বাংলাদেশের ই-কমার্স ও এফ-কমার্স উদ্যোক্তাদের জন্য তৈরি দ্রুতগতির বাংলা সিঙ্গেল-প্রোডাক্ট ফানেল ও অর্ডার অটোমেশন প্ল্যাটফর্ম।',
                'footer_copyright' => 'সর্বস্বত্ব সংরক্ষিত — বাংলাদেশের উদ্যোক্তাদের জন্য ভালোবাসায় তৈরি।',
            ],
        ];
    }

    /**
     * Save Tab 1: Brand & Hero settings (with optional logo & hero image uploads).
     *
     * @param  array<string, mixed>  $data
     */
    public function updateBrandAndHero(array $data, ?UploadedFile $logoFile = null, ?UploadedFile $heroFile = null): void
    {
        $current = $this->getAll()['brand_hero'];

        $logoPath = (string) ($current['logo_path'] ?? '');
        if (! empty($data['remove_logo'])) {
            $logoPath = '';
        }
        if ($logoFile) {
            $logoPath = $this->storeCmsImage($logoFile, 'cms');
        }

        $heroImagePath = (string) ($current['hero_image_path'] ?? 'images/demo/hero-dashboard-mockup.png');
        if ($heroFile) {
            $heroImagePath = $this->storeCmsImage($heroFile, 'cms');
        }

        $payload = [
            'site_name' => trim((string) ($data['site_name'] ?? 'FunnelSaaS')),
            'logo_path' => $logoPath,
            'announcement_enabled' => (bool) ($data['announcement_enabled'] ?? false),
            'announcement_text' => trim((string) ($data['announcement_text'] ?? '')),
            'hero_badge' => trim((string) ($data['hero_badge'] ?? '')),
            'hero_headline' => trim((string) ($data['hero_headline'] ?? '')),
            'hero_subtitle' => trim((string) ($data['hero_subtitle'] ?? '')),
            'primary_cta_text' => trim((string) ($data['primary_cta_text'] ?? '')),
            'hero_image_path' => $heroImagePath,
            'trust_stores_label' => trim((string) ($data['trust_stores_label'] ?? '')),
            'trust_stores_value' => trim((string) ($data['trust_stores_value'] ?? '')),
            'trust_orders_label' => trim((string) ($data['trust_orders_label'] ?? '')),
            'trust_orders_value' => trim((string) ($data['trust_orders_value'] ?? '')),
            'trust_success_label' => trim((string) ($data['trust_success_label'] ?? '')),
            'trust_success_value' => trim((string) ($data['trust_success_value'] ?? '')),
        ];

        $this->persistSection('brand_hero', $payload);
    }

    /**
     * Save Tab 2: 3 Onboarding Steps & 6 Feature Cards.
     *
     * @param  array<int, array<string, mixed>>  $steps
     * @param  array<int, array<string, mixed>>  $features
     */
    public function updateStepsAndFeatures(array $steps, array $features): void
    {
        $cleanSteps = collect($steps)
            ->map(fn (array $step): array => [
                'title' => trim((string) ($step['title'] ?? '')),
                'desc' => trim((string) ($step['desc'] ?? '')),
                'icon' => trim((string) ($step['icon'] ?? 'bi-check-circle-fill')) ?: 'bi-check-circle-fill',
            ])
            ->filter(fn (array $step): bool => $step['title'] !== '')
            ->values()
            ->all();

        $cleanFeatures = collect($features)
            ->map(fn (array $feature): array => [
                'icon' => trim((string) ($feature['icon'] ?? 'bi-stars')) ?: 'bi-stars',
                'title' => trim((string) ($feature['title'] ?? '')),
                'desc' => trim((string) ($feature['desc'] ?? '')),
            ])
            ->filter(fn (array $feature): bool => $feature['title'] !== '')
            ->values()
            ->all();

        DB::transaction(function () use ($cleanSteps, $cleanFeatures): void {
            $this->upsertSetting('steps', $cleanSteps);
            $this->upsertSetting('features', $cleanFeatures);
        });

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Save Tab 3: Pricing & Calculator defaults.
     *
     * @param  array<string, mixed>  $data
     */
    public function updatePricing(array $data): void
    {
        $featuresText = (string) ($data['features_lines'] ?? '');
        $featuresList = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $featuresText) ?: [])));

        $payload = [
            'plan_title' => trim((string) ($data['plan_title'] ?? 'পে-অ্যাজ-ইউ-গো স্মার্ট প্ল্যান')),
            'monthly_fee' => (float) ($data['monthly_fee'] ?? 99),
            'per_order_fee' => (float) ($data['per_order_fee'] ?? 1),
            'trial_bonus' => (float) ($data['trial_bonus'] ?? 50),
            'features_list' => $featuresList,
        ];

        $this->persistSection('pricing', $payload);
    }

    /**
     * Save Tab 4: Dynamic Merchant Testimonials (with avatar uploads) & FAQ items.
     *
     * @param  array<int, array<string, mixed>>  $testimonials
     * @param  array<int, array<string, mixed>>  $faqs
     * @param  array<int|string, UploadedFile|null>  $avatarFiles
     */
    public function updateTestimonialsAndFaq(array $testimonials, array $faqs, array $avatarFiles = []): void
    {
        $cleanTestimonials = [];
        foreach (array_values($testimonials) as $index => $item) {
            $name = trim((string) ($item['name'] ?? ''));
            $quote = trim((string) ($item['quote'] ?? ''));
            if ($name === '' || $quote === '') {
                continue;
            }

            $avatarPath = trim((string) ($item['existing_avatar'] ?? 'images/demo/avatar-1.png'));
            $uploaded = $avatarFiles[$index] ?? null;
            if ($uploaded instanceof UploadedFile) {
                $avatarPath = $this->storeCmsImage($uploaded, 'cms/avatars');
            }

            $cleanTestimonials[] = [
                'name' => $name,
                'store_name' => trim((string) ($item['store_name'] ?? '')),
                'avatar' => $avatarPath !== '' ? $avatarPath : 'images/demo/avatar-1.png',
                'rating' => max(1, min(5, (int) ($item['rating'] ?? 5))),
                'quote' => $quote,
            ];
        }

        $cleanFaqs = collect($faqs)
            ->map(fn (array $faq): array => [
                'question' => trim((string) ($faq['question'] ?? '')),
                'answer' => trim((string) ($faq['answer'] ?? '')),
            ])
            ->filter(fn (array $faq): bool => $faq['question'] !== '' && $faq['answer'] !== '')
            ->values()
            ->all();

        DB::transaction(function () use ($cleanTestimonials, $cleanFaqs): void {
            $this->upsertSetting('testimonials', $cleanTestimonials);
            $this->upsertSetting('faqs', $cleanFaqs);
        });

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Save Tab 5: Contact, WhatsApp & Footer links.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateContactAndFooter(array $data): void
    {
        $waDigits = preg_replace('/\D+/', '', (string) ($data['whatsapp_number'] ?? '')) ?? '';

        $payload = [
            'support_phone' => trim((string) ($data['support_phone'] ?? '')),
            'whatsapp_number' => $waDigits !== '' ? $waDigits : '8801700000000',
            'whatsapp_greeting' => trim((string) ($data['whatsapp_greeting'] ?? '')),
            'support_email' => trim((string) ($data['support_email'] ?? '')),
            'office_address' => trim((string) ($data['office_address'] ?? '')),
            'facebook_url' => trim((string) ($data['facebook_url'] ?? '')),
            'youtube_url' => trim((string) ($data['youtube_url'] ?? '')),
            'footer_about' => trim((string) ($data['footer_about'] ?? '')),
            'footer_copyright' => trim((string) ($data['footer_copyright'] ?? '')),
        ];

        $this->persistSection('contact', $payload);
    }

    /**
     * Helper to store a public CMS asset URL safely regardless of storage/ or images/ prefix.
     */
    public static function assetUrl(?string $path): string
    {
        $clean = ltrim(trim((string) $path), '/');
        if ($clean === '') {
            return '';
        }

        return asset($clean);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function persistSection(string $key, array $payload): void
    {
        DB::transaction(function () use ($key, $payload): void {
            $this->upsertSetting($key, $payload);
        });

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Save an uploaded CMS image with a randomized UUID filename on the public disk.
     */
    protected function storeCmsImage(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
        $stored = $file->storeAs($directory, Str::uuid() . '.' . $extension, 'public');

        return 'storage/' . ltrim((string) $stored, '/');
    }

    /**
     * @param  array<mixed>  $payload
     */
    protected function upsertSetting(string $key, array $payload): void
    {
        SystemSetting::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'group' => self::GROUP,
            ]
        );
    }
}
