<?php

namespace Database\Seeders;

use App\Models\FunnelTemplate;
use Illuminate\Database\Seeder;

class FunnelTemplateSeeder extends Seeder
{
    /**
     * Seed the 15 unique Bangla-first conversion landing page templates.
     */
    public function run(): void
    {
        foreach ($this->templates() as $index => $template) {
            $template = $this->enrichTemplate($template, $index);

            FunnelTemplate::query()->updateOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }
    }

    /**
     * Ensure every template ships with complete high-converting blocks, local niche
     * demo hero/showcase images, avatars, trust badges, FAQ, and sticky mobile CTA.
     *
     * @param  array<string, mixed>  $template
     * @return array<string, mixed>
     */
    protected function enrichTemplate(array $template, int $index): array
    {
        $slug = (string) $template['slug'];
        $thumbnailUrl = "images/demo/thumbnails/{$slug}.png";
        $heroImage = "images/demo/templates/{$slug}.png";
        $showcaseImage = "images/demo/templates/{$slug}-showcase.png";
        $isDigital = (bool) ($template['is_digital'] ?? false);

        $categoryMap = [
            'panjabi-royal' => 'Fashion & Apparel',
            'luxury-leather-belt' => 'Fashion & Apparel',
            'intelligence-book-combo' => 'Books & Education',
            'portable-speaker-pro' => 'Gadgets & Tech',
            'solar-motion-light' => 'Gadgets & Tech',
            'royal-attar-perfume' => 'Attar & Perfume',
            'food-safety-cover' => 'Home & Kitchen',
            'iron-dish-rack' => 'Home & Kitchen',
            'digital-bundle-pro' => 'Digital Products',
            'herbal-sugar-infusion' => 'Health & Herbal',
            'smart-scalp-massager' => 'Health & Herbal',
            'stress-relief-oil' => 'Health & Herbal',
            'posture-corrector-belt' => 'Health & Herbal',
            'herbal-hair-serum' => 'Health & Herbal',
            'organic-honey-combo' => 'Organic Food',
        ];

        $template['category'] = $categoryMap[$slug] ?? (string) ($template['category'] ?? 'Health & Herbal');
        $template['preview_image'] = $thumbnailUrl;
        $template['thumbnail_url'] = $thumbnailUrl;
        $template['preview_image_url'] = $heroImage;

        $blocks = array_values($template['default_blocks'] ?? []);
        $types = collect($blocks)->pluck('type')->all();

        $heroPrice = '৳৯৯০';
        if (isset($blocks[0]['price_text'])) {
            $heroPrice = (string) $blocks[0]['price_text'];
        } elseif (! empty($template['default_bundles'][0]['price'])) {
            $heroPrice = '৳' . number_format((float) $template['default_bundles'][0]['price'], 0);
        }

        // Attach hero image & showcase image to primary hero and showcase blocks
        $showcaseAttached = false;
        foreach ($blocks as &$block) {
            if (in_array($block['type'] ?? '', ['hero_split', 'hero_video'], true)) {
                $block['demo_image'] = $heroImage;
            }
            if (! $showcaseAttached && in_array($block['type'] ?? '', ['before_after', 'benefits_grid', 'ingredients_grid'], true)) {
                $block['showcase_image'] = $showcaseImage;
                $showcaseAttached = true;
            }
            if (($block['type'] ?? '') === 'review_gallery' && ! empty($block['reviews'])) {
                foreach ($block['reviews'] as $rIdx => &$review) {
                    $avatarNum = (($index + $rIdx) % 6) + 1;
                    $review['avatar'] = "images/demo/avatars/customer-{$avatarNum}.png";
                }
                unset($review);
            }
        }
        unset($block);

        // 1. Prepend Announcement Strip if missing
        if (! in_array('announcement_strip', $types, true)) {
            array_unshift($blocks, [
                'id' => "blk-ann-{$slug}",
                'type' => 'announcement_strip',
                'badge' => $isDigital ? 'ইনস্ট্যান্ট অ্যাক্সেস' : 'স্পেশাল অফার',
                'text' => $isDigital
                    ? 'পেমেন্ট কনফার্ম হলেই সাথে সাথে গুগল ড্রাইভ / ডাউনলোড অ্যাক্সেস পাবেন!'
                    : 'সীমিত সময়ের অফার: কম্বো প্যাকে সারা দেশে ফ্রি হোম ডেলিভারি সুবিধা!',
            ]);
        }

        // 2. Insert Trust Badges Strip immediately after Hero block if missing
        if (! in_array('trust_badges', $types, true)) {
            $trustBlock = [
                'id' => "blk-trust-{$slug}",
                'type' => 'trust_badges',
                'items' => $isDigital
                    ? [
                        ['icon' => 'bi-cloud-arrow-down-fill', 'title' => 'ইনস্ট্যান্ট ডেলিভারি', 'desc' => 'কোনো কুরিয়ার চার্জ নেই'],
                        ['icon' => 'bi-infinity', 'title' => 'লাইফটাইম অ্যাক্সেস', 'desc' => 'যেকোনো ডিভাইস থেকে'],
                        ['icon' => 'bi-shield-check', 'title' => '১০০% ভেরিফায়েড ফাইল', 'desc' => 'সহজ বাংলা গাইডলাইনসহ'],
                        ['icon' => 'bi-headset', 'title' => 'ডেডিকেটেড সাপোর্ট', 'desc' => 'যেকোনো সমস্যায় হেল্প'],
                    ]
                    : [
                        ['icon' => 'bi-cash-coin', 'title' => 'ক্যাশ-অন-ডেলিভারি', 'desc' => 'অগ্রিম ১ টাকাও লাগবে না'],
                        ['icon' => 'bi-truck', 'title' => 'সারা দেশে ডেলিভারি', 'desc' => 'ঢাকা ২৪ ঘন্টা, বাইরে ২-৩ দিন'],
                        ['icon' => 'bi-patch-check-fill', 'title' => '১০০% অরিজিনাল পণ্য', 'desc' => 'খুলে দেখে রিসিভ করুন'],
                        ['icon' => 'bi-arrow-repeat', 'title' => '৭ দিনে এক্সচেঞ্জ', 'desc' => 'কোনো সমস্যায় দ্রুত সমাধান'],
                    ],
            ];

            $heroPos = collect($blocks)->search(fn (array $b): bool => in_array($b['type'] ?? '', ['hero_split', 'hero_video'], true));
            $insertAt = $heroPos !== false ? ((int) $heroPos + 1) : 1;
            array_splice($blocks, $insertAt, 0, [$trustBlock]);
        }

        // Ensure showcase visual appears even if template lacked before_after/benefits/ingredients
        if (! $showcaseAttached) {
            $checkoutPos = collect($blocks)->search(fn (array $b): bool => ($b['type'] ?? '') === 'one_step_checkout');
            $fallbackBenefits = [
                'id' => "blk-showcase-{$slug}",
                'type' => 'benefits_grid',
                'title' => 'কেন আমাদের এই প্রোডাক্টটি সেরা?',
                'subtitle' => 'প্রিমিয়াম মান ও ক্রেতাদের আস্থার প্রতীক',
                'showcase_image' => $showcaseImage,
                'items' => [
                    ['icon' => 'bi-gem', 'title' => 'যাচাইকৃত প্রিমিয়াম মান', 'desc' => 'প্রতিটি পণ্য কোয়ালিটি চেক করে ডেলিভারি দেওয়া হয়।'],
                    ['icon' => 'bi-shield-check', 'title' => 'নিরাপদ ক্যাশ-অন-ডেলিভারি', 'desc' => 'ডেলিভারি ম্যানের সামনে পণ্য দেখে টাকা পরিশোধ করুন।'],
                    ['icon' => 'bi-lightning-fill', 'title' => 'দ্রুততম হোম ডেলিভারি', 'desc' => 'অর্ডার কনফার্মের পর দ্রুত পার্সেল পাঠানো হয়।'],
                ],
            ];
            array_splice($blocks, $checkoutPos !== false ? (int) $checkoutPos : count($blocks), 0, [$fallbackBenefits]);
        }

        // 3. Guarantee Review Gallery before Checkout if missing
        $types = collect($blocks)->pluck('type')->all();
        if (! in_array('review_gallery', $types, true)) {
            $checkoutPos = collect($blocks)->search(fn (array $b): bool => ($b['type'] ?? '') === 'one_step_checkout');
            $a1 = (($index) % 6) + 1;
            $a2 = (($index + 1) % 6) + 1;
            $a3 = (($index + 2) % 6) + 1;
            $reviewsBlock = [
                'id' => "blk-reviews-{$slug}",
                'type' => 'review_gallery',
                'title' => 'ভেরিফায়েড ক্রেতাদের রিভিউ',
                'subtitle' => 'ইতিমধ্যে হাজারো ক্রেতা সন্তুষ্ট হয়েছেন',
                'reviews' => [
                    ['name' => 'তানভীর আহমেদ', 'city' => 'মিরপুর, ঢাকা', 'avatar' => "images/demo/avatars/customer-{$a1}.png", 'rating' => 5, 'comment' => 'ছবিতে যেমন দেখেছি, হাতে পেয়ে তার চেয়েও ভালো মান পেয়েছি। খুব দ্রুত ডেলিভারি হয়েছে।'],
                    ['name' => 'নুসরাত জাহান', 'city' => 'চট্টগ্রাম', 'avatar' => "images/demo/avatars/customer-{$a2}.png", 'rating' => 5, 'comment' => 'কম্বো অফারে ফ্রি ডেলিভারি পেয়ে দারুণ লেগেছে। পরিবারের সবাই পছন্দ করেছে।'],
                    ['name' => 'রাকিবুল হাসান', 'city' => 'সিলেট', 'avatar' => "images/demo/avatars/customer-{$a3}.png", 'rating' => 5, 'comment' => 'কোনো অগ্রিম টাকা ছাড়াই পণ্য হাতে পেয়ে মূল্য পরিশোধ করেছি। ১০/১০ সার্ভিস।'],
                ],
            ];
            array_splice($blocks, $checkoutPos !== false ? (int) $checkoutPos : count($blocks), 0, [$reviewsBlock]);
        }

        // 4. Guarantee FAQ Accordion before Checkout if missing
        $types = collect($blocks)->pluck('type')->all();
        if (! in_array('faq_accordion', $types, true)) {
            $checkoutPos = collect($blocks)->search(fn (array $b): bool => ($b['type'] ?? '') === 'one_step_checkout');
            $faqBlock = [
                'id' => "blk-faq-{$slug}",
                'type' => 'faq_accordion',
                'title' => 'সাধারণ প্রশ্ন ও উত্তর (FAQ)',
                'items' => $isDigital
                    ? [
                        ['q' => 'অর্ডার করার কতক্ষণ পর ফাইল পাব?', 'a' => 'অর্ডার কনফার্ম করার সাথে সাথেই আপনার ফোন ও ইমেইলে ডাউনলোড লিংক চলে যাবে।'],
                        ['q' => 'মোবাইল ও কম্পিউটার উভয় জায়গায় কি চলবে?', 'a' => 'হ্যাঁ, সব ফাইল মোবাইল, ট্যাব এবং পিসি—সব ডিভাইসেই ব্যবহার করা যাবে।'],
                    ]
                    : [
                        ['q' => 'ডেলিভারি হতে কতদিন সময় লাগে?', 'a' => 'ঢাকার ভেতরে ২৪-৪৮ ঘন্টা এবং ঢাকার বাইরে সারা বাংলাদেশে ২-৩ দিনের মধ্যে হোম ডেলিভারি পাবেন।'],
                        ['q' => 'পণ্য হাতে পেয়ে দেখে টাকা দেওয়া যাবে?', 'a' => 'জ্বী, সম্পূর্ণ ক্যাশ-অন-ডেলিভারি সুবিধা রয়েছে। অগ্রিম কোনো টাকা দিতে হবে না।'],
                        ['q' => 'কোনো সমস্যা হলে রিটার্ন বা এক্সচেঞ্জ করা যাবে?', 'a' => 'হ্যাঁ, ৭ দিনের মধ্যে কোনো সমস্যা থাকলে ঝামেলাহীন এক্সচেঞ্জ বা রিটার্ন সুবিধা পাবেন।'],
                    ],
            ];
            array_splice($blocks, $checkoutPos !== false ? (int) $checkoutPos : count($blocks), 0, [$faqBlock]);
        }

        // 5. Append Sticky Mobile Bottom Order CTA Bar if missing
        $types = collect($blocks)->pluck('type')->all();
        if (! in_array('sticky_mobile_cta', $types, true)) {
            $blocks[] = [
                'id' => "blk-sticky-{$slug}",
                'type' => 'sticky_mobile_cta',
                'label' => 'অফার মূল্য',
                'price_text' => $heroPrice,
                'cta_text' => 'অর্ডার করুন',
            ];
        }

        $template['default_blocks'] = array_values($blocks);

        return $template;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function templates(): array
    {
        return [
            // 1. Panjabi Landing Page
            [
                'name' => 'পাঞ্জাবি ল্যান্ডিং পেজ (Royal Panjabi)',
                'slug' => 'panjabi-royal',
                'category' => 'Fashion',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#6b0f1a',
                    'accent' => '#d4af37',
                    'bg' => '#fdfbf7',
                    'surface' => '#ffffff',
                    'text' => '#1f1a17',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ পিস রয়্যাল পাঞ্জাবি', 'price' => 1490, 'free_delivery' => false, 'badge' => 'Standard'],
                    ['qty' => 2, 'label' => '২ পিস কম্বো প্যাক (ফ্রি ডেলিভারি)', 'price' => 2790, 'free_delivery' => true, 'badge' => 'Best Seller'],
                    ['qty' => 3, 'label' => '৩ পিস ফ্যামিলি মেগা প্যাক', 'price' => 3990, 'free_delivery' => true, 'badge' => 'Save ৳480'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-1',
                        'type' => 'hero_split',
                        'variant' => 'gradient',
                        'badge' => 'ঈদ ও উৎসব স্পেশাল কালেকশন',
                        'heading' => 'প্রিমিয়াম কটন ও সিল্ক এমব্রয়ডারি রয়্যাল পাঞ্জাবি',
                        'subheading' => 'আরামদায়ক ১০০% এক্সপোর্ট কোয়ালিটি ফ্যাব্রিক ও নিখুঁত স্ন্যাপ-বাটন ফিনিশিং—যেকোনো উৎসবে আভিজাত্যের ছোঁয়া।',
                        'price_text' => '৳১,৪৯০',
                        'compare_price' => '৳২,২০০',
                        'cta_text' => 'অর্ডার করতে ক্লিক করুন',
                        'illustration' => 'panjabi',
                        'highlights' => ['১০০% ব্রিদেবল ইজিপশিয়ান কটন', 'কালার ও এমব্রয়ডারি গ্যারান্টি', 'সারা দেশে ক্যাশ-অন-ডেলিভারি'],
                    ],
                    [
                        'id' => 'blk-size-1',
                        'type' => 'size_chart_modal',
                        'title' => 'আপনার পছন্দের সাইজ ও কালার সিলেক্ট করুন',
                        'subtitle' => 'সঠিক ফিটিং নিশ্চিত করতে নিচের সাইজ চার্ট দেখে নিন',
                        'sizes' => ['M (38)', 'L (40)', 'XL (42)', 'XXL (44)'],
                        'colors' => ['ডিপ মেরুন', 'রয়্যাল ব্ল্যাক', 'অলিভ গ্রিন', 'নেভি ব্লু'],
                        'chart_rows' => [
                            ['size' => 'M (38)', 'chest' => '40 ইঞ্চি', 'length' => '41 ইঞ্চি', 'note' => 'স্লিম ফিট'],
                            ['size' => 'L (40)', 'chest' => '42 ইঞ্চি', 'length' => '42 ইঞ্চি', 'note' => 'রেগুলার ফিট'],
                            ['size' => 'XL (42)', 'chest' => '44 ইঞ্চি', 'length' => '43 ইঞ্চি', 'note' => 'কমফোর্ট ফিট'],
                            ['size' => 'XXL (44)', 'chest' => '46 ইঞ্চি', 'length' => '44 ইঞ্চি', 'note' => 'লুজ ফিট'],
                        ],
                    ],
                    [
                        'id' => 'blk-benefits-1',
                        'type' => 'benefits_grid',
                        'title' => 'কেন আমাদের রয়্যাল পাঞ্জাবি সেরা?',
                        'subtitle' => 'প্রতিটি সেলাই ও কাপড়ে সর্বোচ্চ মান বজায় রাখা হয়েছে',
                        'items' => [
                            ['icon' => 'bi-gem', 'title' => 'এক্সপোর্ট কোয়ালিটি ফ্যাব্রিক', 'desc' => 'গরমেও ঘাম হবে না, সারাদিন থাকবেন ফ্রেশ ও আরামদায়ক।'],
                            ['icon' => 'bi-patch-check-fill', 'title' => 'প্রিমিয়াম এমব্রয়ডারি', 'desc' => 'প্লাকেট ও কলারে গোল্ডেন থ্রেডের নিখুঁত কারুকাজ।'],
                            ['icon' => 'bi-arrow-repeat', 'title' => '৭ দিনে সহজ এক্সচেঞ্জ', 'desc' => 'সাইজ না মিললে কোনো ঝামেলা ছাড়াই দ্রুত পরিবর্তন সুবিধা।'],
                        ],
                    ],
                    [
                        'id' => 'blk-reviews-1',
                        'type' => 'review_gallery',
                        'title' => 'সম্মানিত ক্রেতাদের রিভিউ',
                        'subtitle' => 'ইতিমধ্যে ৪,৫০০+ ক্রেতা আমাদের পাঞ্জাবি পছন্দ করেছেন',
                        'reviews' => [
                            ['name' => 'তানভীর আহমেদ', 'city' => 'ধানমন্ডি, ঢাকা', 'rating' => 5, 'comment' => 'কাপড়ের মান ও এমব্রয়ডারি অসাধারণ। ছবিতে যেমন দেখেছি বাস্তবে আরও সুন্দর।'],
                            ['name' => 'মাহমুদুল হাসান', 'city' => 'চট্টগ্রাম', 'rating' => 5, 'comment' => '২ পিস কম্বো নিয়েছিলাম, ভাই ও আমার দুজনেরই একদম পারফেক্ট ফিট হয়েছে।'],
                            ['name' => 'সাইফুল ইসলাম', 'city' => 'সিলেট', 'rating' => 5, 'comment' => 'ডেলিভারি খুব দ্রুত পেয়েছি এবং কাপড় হাতে নিয়ে টাকা দিয়েছি।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-1',
                        'type' => 'one_step_checkout',
                        'title' => 'অর্ডার কনফার্ম করতে নিচের ফর্মটি পূরণ করুন',
                        'subtitle' => 'অগ্রিম ১ টাকাও দিতে হবে না—পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন',
                        'cta_text' => 'অর্ডার কনফার্ম করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 120,
                    ],
                ],
            ],

            // 2. Intelligence Book Combo
            [
                'name' => 'ইন্টেলিজেন্স বুক কম্বো (Smart Kids)',
                'slug' => 'intelligence-book-combo',
                'category' => 'Kids & Books',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#1e3a8a',
                    'accent' => '#facc15',
                    'bg' => '#fffdf5',
                    'surface' => '#ffffff',
                    'text' => '#0f172a',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১টি ইন্টেলিজেন্স সাউন্ড বুক', 'price' => 890, 'free_delivery' => false, 'badge' => 'Starter'],
                    ['qty' => 2, 'label' => '২টি বই + ম্যাজিক ওয়াটার বুক কম্বো', 'price' => 1590, 'free_delivery' => true, 'badge' => 'Parents Choice'],
                    ['qty' => 3, 'label' => '৩টি মেগা লার্নিং গিফট সেট', 'price' => 2250, 'free_delivery' => true, 'badge' => 'Mega Saver'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-2',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => 'মোবাইল আসক্তি দূর করার সেরা সমাধান',
                        'heading' => 'সোনামণির মেধা বিকাশে ডিজিটাল ইন্টেলিজেন্স বুক কম্বো',
                        'subheading' => 'বাংলা ও ইংরেজি বর্ণমালা, নাম্বার, আরবি, ছড়া ও পশুপাখির সাউন্ড—খেলার ছলেই শিখবে আপনার শিশু।',
                        'price_text' => '৳৮৯০',
                        'compare_price' => '৳১,৪৫০',
                        'cta_text' => 'শিশুর জন্য অর্ডার করুন',
                        'illustration' => 'books',
                        'highlights' => ['২ থেকে ৭ বছর বয়সীদের উপযোগী', 'টাচ-সেন্সর অডিও উচ্চারণ', 'রিচার্জেবল ও টেকসই হার্ড পেজ'],
                    ],
                    [
                        'id' => 'blk-before-2',
                        'type' => 'before_after',
                        'title' => 'মোবাইল বনাম ইন্টেলিজেন্স বুক',
                        'subtitle' => 'আপনার সন্তানের প্রতিদিনের অভ্যাসে পরিবর্তন দেখুন',
                        'before_title' => 'অতিরিক্ত মোবাইল ব্যবহারের ক্ষতি',
                        'before_items' => ['চোখের দৃষ্টিশক্তি ও মনোযোগ কমে যাওয়া', 'কথা বলতে দেরি ও অস্থিরতা বৃদ্ধি', 'পড়াশোনায় অনাগ্রহ ও একঘেয়েমি'],
                        'after_title' => 'ইন্টেলিজেন্স বুক ব্যবহারের সুফল',
                        'after_items' => ['নিজে থেকেই আনন্দ নিয়ে শব্দ ও উচ্চারণ শেখা', 'স্ক্রিন-ফ্রি নিরাপদ খেলার অভ্যাস গড়ে ওঠা', 'স্মৃতিশক্তি ও সৃজনশীলতা দ্রুত বৃদ্ধি'],
                    ],
                    [
                        'id' => 'blk-ingredients-2',
                        'type' => 'ingredients_grid',
                        'title' => 'বইয়ের ভেতরের চ্যাপ্টার ও লার্নিং মডিউল',
                        'subtitle' => 'বয়সভিত্তিক ১৬টি রঙিন ও ইন্টার‍্যাক্টিভ পাতা',
                        'items' => [
                            ['icon' => 'bi-translate', 'name' => 'বাংলা ও ইংরেজি বর্ণমালা', 'desc' => 'শুদ্ধ উচ্চারণ ও ছবি দেখে সহজে শব্দ গঠন।'],
                            ['icon' => 'bi-123', 'name' => 'সংখ্যা ও সহজ গণিত', 'desc' => '১ থেকে ১০০ পর্যন্ত গণনা ও যোগ-বিয়োগ কুইজ।'],
                            ['icon' => 'bi-music-note-beamed', 'name' => 'ছড়া ও পশুপাখির ডাক', 'desc' => 'প্রাণীর ছবিতে টাচ করলেই আসল শব্দ শোনা যায়।'],
                            ['icon' => 'bi-pencil-fill', 'name' => 'ম্যাজিক ওয়াইপ-ক্লিন পেন', 'desc' => 'হাতের লেখা প্র্যাকটিস করে বারবার মুছে লেখা যায়।'],
                        ],
                    ],
                    [
                        'id' => 'blk-reviews-2',
                        'type' => 'review_gallery',
                        'title' => 'অভিভাবকদের অভিজ্ঞতা',
                        'subtitle' => 'সারা দেশের হাজারো বাবা-মায়ের আস্থা',
                        'reviews' => [
                            ['name' => 'ফারহানা আক্তার', 'city' => 'উত্তরা, ঢাকা', 'rating' => 5, 'comment' => 'আমার ৩ বছরের মেয়ে এখন সারাদিন এই বই নিয়েই ব্যস্ত থাকে, ফোন একদম চায় না।'],
                            ['name' => 'কামরুল ইসলাম', 'city' => 'রাজশাহী', 'rating' => 5, 'comment' => 'সাউন্ড কোয়ালিটি খুবই স্পষ্ট এবং পেজগুলো ছিঁড়ে যাওয়ার ভয় নেই।'],
                            ['name' => 'নুসরাত জাহান', 'city' => 'খুলনা', 'rating' => 5, 'comment' => 'বাচ্চাকে গিফট দেওয়ার জন্য চমৎকার একটি কম্বো সেট।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-2',
                        'type' => 'one_step_checkout',
                        'title' => 'অর্ডার করতে নিচের তথ্য দিন',
                        'subtitle' => 'কম্বো প্যাকে ডেলিভারি চার্জ সম্পূর্ণ ফ্রি!',
                        'cta_text' => 'অর্ডার কনফার্ম করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 110,
                    ],
                ],
            ],

            // 3. Portable Bluetooth Speaker
            [
                'name' => 'পোর্টেবল ব্লুটুথ স্পিকার (Bass Pro)',
                'slug' => 'portable-speaker-pro',
                'category' => 'Gadgets',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#0ea5e9',
                    'accent' => '#38bdf8',
                    'bg' => '#0b1120',
                    'surface' => '#1e293b',
                    'text' => '#f8fafc',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ পিস BassPro X9 স্পিকার', 'price' => 1290, 'free_delivery' => false, 'badge' => 'Single'],
                    ['qty' => 2, 'label' => '২ পিস TWS স্টেরিও পেয়ার কম্বো', 'price' => 2390, 'free_delivery' => true, 'badge' => 'TWS Pair'],
                    ['qty' => 3, 'label' => '৩ পিস পার্টি প্যাক', 'price' => 3390, 'free_delivery' => true, 'badge' => 'Best Value'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-3',
                        'type' => 'hero_video',
                        'variant' => 'dark',
                        'badge' => '360° ডিপ বেস + IPX7 ওয়াটারপ্রুফ',
                        'heading' => 'BassPro X9 পোর্টেবল ব্লুটুথ স্পিকার — পকেটেই কনসার্ট সাউন্ড',
                        'subheading' => '২৪ ঘন্টা নন-স্টপ ব্যাটারি ব্যাকআপ, RGB লাইট এবং ব্লুটুথ ৫.৩ আল্ট্রা-ফাস্ট কানেকশন।',
                        'price_text' => '৳১,২৯০',
                        'compare_price' => '৳১,৯৫০',
                        'cta_text' => 'এখনই অর্ডার করুন',
                        'video_title' => 'আনবক্সিং ও আউটডোর সাউন্ড টেস্ট ভিডিও',
                        'video_duration' => '০১:৪৫ মিনিট',
                        'illustration' => 'speaker',
                        'specs' => [
                            ['icon' => 'bi-battery-charging', 'label' => '24H ব্যাটারি'],
                            ['icon' => 'bi-droplet-half', 'label' => 'IPX7 ওয়াটারপ্রুফ'],
                            ['icon' => 'bi-bluetooth', 'label' => 'Bluetooth 5.3'],
                            ['icon' => 'bi-soundwave', 'label' => '20W ডিপ বেস'],
                        ],
                    ],
                    [
                        'id' => 'blk-benefits-3',
                        'type' => 'benefits_grid',
                        'title' => 'কেন BassPro X9 সবার পছন্দের শীর্ষে?',
                        'subtitle' => 'ইনডোর বা ট্রাভেল—প্রতিটি মুহূর্তে ক্রিস্টাল-ক্লিয়ার অডিও',
                        'items' => [
                            ['icon' => 'bi-speaker-fill', 'title' => 'ডুয়াল প্যাসিভ রেডিয়েটর', 'desc' => 'কম ভলিউমেও পাবেন পাঞ্চি বেস ও জিরো ডিস্টরশন।'],
                            ['icon' => 'bi-water', 'title' => 'বৃষ্টি ও পানির ভয় নেই', 'desc' => 'IPX7 ওয়াটার রেজিস্ট্যান্ট বডি ক্যাম্পিং ও বিচের জন্য পারফেক্ট।'],
                            ['icon' => 'bi-mic-fill', 'title' => 'বিল্ট-ইন HD মাইক্রোফোন', 'desc' => 'মিউজিকের মাঝেই সরাসরি হ্যান্ডস-ফ্রি কল রিসিভ করুন।'],
                        ],
                    ],
                    [
                        'id' => 'blk-faq-3',
                        'type' => 'faq_accordion',
                        'title' => 'স্পিকার সম্পর্কে সাধারণ প্রশ্ন',
                        'items' => [
                            ['q' => 'একবার চার্জে কতক্ষণ চলে?', 'a' => 'মাঝারি ভলিউমে একটানা ১৮ থেকে ২৪ ঘন্টা পর্যন্ত মিউজিক প্লেব্যাক পাবেন।'],
                            ['q' => 'মেমোরি কার্ড বা AUX সাপোর্ট আছে কি?', 'a' => 'হ্যাঁ, ব্লুটুথ ছাড়াও TF মেমোরি কার্ড, USB ড্রাইভ এবং AUX কেবলের সুবিধা রয়েছে।'],
                            ['q' => 'ওয়ারেন্টি কত দিনের?', 'a' => '৬ মাসের অফিশিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি পাচ্ছেন।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-3',
                        'type' => 'one_step_checkout',
                        'title' => 'অর্ডার ফর্ম পূরণ করুন',
                        'subtitle' => 'চেক করে রিসিভ করার সম্পূর্ণ সুবিধা',
                        'cta_text' => 'স্পিকার অর্ডার করুন',
                        'inside_dhaka_fee' => 70,
                        'outside_dhaka_fee' => 130,
                    ],
                ],
            ],

            // 4. Attar & Luxury Perfume
            [
                'name' => 'আতর ও লাক্সারি পারফিউম (Royal Oud)',
                'slug' => 'royal-attar-perfume',
                'category' => 'Fragrance',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#c9a227',
                    'accent' => '#f5e1a4',
                    'bg' => '#0f0e0c',
                    'surface' => '#1c1915',
                    'text' => '#f5f2eb',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১টি ১২ মি.লি. রয়্যাল উদ আতর', 'price' => 750, 'free_delivery' => false, 'badge' => '12ml Crystal'],
                    ['qty' => 2, 'label' => '২ পিস প্রিমিয়াম গিফট বক্স (ফ্রি ডেলিভারি)', 'price' => 1390, 'free_delivery' => true, 'badge' => 'Gift Combo'],
                    ['qty' => 3, 'label' => '৩ পিস শাহী কালেকশন', 'price' => 1950, 'free_delivery' => true, 'badge' => 'VIP Saver'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-4',
                        'type' => 'hero_split',
                        'variant' => 'dark',
                        'badge' => '১০০% অ্যালকোহল-মুক্ত এরাবিয়ান এক্সট্র্যাক্ট',
                        'heading' => 'Royal Oud & Amber — ২৪ ঘন্টা স্থায়ী আভিজাত্যপূর্ণ সুবাস',
                        'subheading' => 'দুবাই ও সৌদি আরব থেকে সংগৃহীত খাঁটি ফ্র্যাগ্রেন্স অয়েল, যা এক ফোঁটাতেই সারাদিন ছড়াবে স্নিগ্ধ সৌরভ।',
                        'price_text' => '৳৭৫০',
                        'compare_price' => '৳১,২০০',
                        'cta_text' => 'গিফট বক্স অর্ডার করুন',
                        'illustration' => 'attar',
                        'highlights' => ['২৪+ ঘন্টা লংজেভিটি গ্যারান্টি', 'লাক্সারি ভেলভেট গিফট বক্স', 'নামাজ ও যেকোনো অনুষ্ঠানে উপযোগী'],
                    ],
                    [
                        'id' => 'blk-notes-4',
                        'type' => 'notes_pyramid',
                        'title' => 'ফ্র্যাগ্রেন্স নোটস পিরামিড',
                        'subtitle' => 'সময়ের সাথে সাথে সুবাসের ৩টি অনন্য স্তর অনুভব করুন',
                        'tiers' => [
                            ['level' => 'Top Notes (প্রথম ১ ঘন্টা)', 'title' => 'বার্গামট ও জাফরান', 'notes' => 'ফ্রেশ সাইট্রাস ও কাশ্মীরি স্যাফরনের সতেজ সূচনা', 'duration' => '০ - ১ ঘন্টা'],
                            ['level' => 'Middle Notes (মূল সুবাস)', 'title' => 'দামাস্ক গোলাপ ও ওরিয়েন্টাল স্পাইস', 'notes' => 'মসৃণ, মিষ্টি ও রাজকীয় ফ্লোরাল হার্ট নোট', 'duration' => '১ - ৮ ঘন্টা'],
                            ['level' => 'Base Notes (স্থায়িত্ব)', 'title' => 'খাঁটি উদ, অ্যাম্বার ও হোয়াইট মাস্ক', 'notes' => 'কাপড়ে লেগে থাকা গভীর ও আকর্ষণীয় উডি বেস', 'duration' => '৮ - ২৪+ ঘন্টা'],
                        ],
                    ],
                    [
                        'id' => 'blk-timeline-4',
                        'type' => 'progress_timeline',
                        'title' => 'কীভাবে ব্যবহারে সর্বোচ্চ সুবাস পাবেন?',
                        'subtitle' => 'লংজেভিটি বাড়ানোর ৩টি সহজ টিপস',
                        'steps' => [
                            ['step' => '১ম ধাপ', 'title' => 'পালস পয়েন্টে প্রয়োগ', 'desc' => 'কব্জি, ঘাড়ের পাশে ও কানের পেছনে হালকা করে লাগান।'],
                            ['step' => '২য় ধাপ', 'title' => 'কাপড়ে আলতো ছোঁয়া', 'desc' => 'রোল-অন থেকে হাতের তালুতে নিয়ে পাঞ্জাবি বা শার্টের কলারে মেখে দিন।'],
                            ['step' => '৩য় ধাপ', 'title' => '২৪ ঘন্টার সুরভিত উপস্থিতি', 'desc' => 'সারাদিন সতেজ ও আত্মবিশ্বাসী অনুভব করুন।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-4',
                        'type' => 'one_step_checkout',
                        'title' => 'আপনার পছন্দের আতর কম্বো অর্ডার করুন',
                        'subtitle' => 'সারা বাংলাদেশে নিরাপদ হোম ডেলিভারি',
                        'cta_text' => 'অর্ডার কনফার্ম করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 110,
                    ],
                ],
            ],

            // 5. 5 Layer Food Safety Cover
            [
                'name' => '৫-লেয়ার ফুড সেফটি কভার (FreshGuard)',
                'slug' => 'food-safety-cover',
                'category' => 'Kitchen',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#059669',
                    'accent' => '#34d399',
                    'bg' => '#f0fdf4',
                    'surface' => '#ffffff',
                    'text' => '#064e3b',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ সেট (৫ লেয়ার ফুড কভার)', 'price' => 950, 'free_delivery' => false, 'badge' => '5-Tier Set'],
                    ['qty' => 2, 'label' => '২ সেট কম্বো (ফ্রি ডেলিভারি)', 'price' => 1750, 'free_delivery' => true, 'badge' => 'Family Pack'],
                    ['qty' => 3, 'label' => '৩ সেট মেগা ডিল', 'price' => 2490, 'free_delivery' => true, 'badge' => 'Save ৳360'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-5',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => 'ডাইনিং টেবিলের জায়গা বাঁচান ৭০% পর্যন্ত',
                        'heading' => '৫-লেয়ার ফুড সেফটি কভার — ধুলাবালি, মাছি ও তেলাপোকা থেকে খাবার রাখুন সুরক্ষিত',
                        'subheading' => 'ফুড-গ্রেড ABS ম্যাটেরিয়াল, স্লাইডিং ডোর এবং হিট-রিটেনশন ডিজাইন—খাবার থাকবে দীর্ঘক্ষণ গরম ও স্বাস্থ্যকর।',
                        'price_text' => '৳৯৫০',
                        'compare_price' => '৳১,৪৫০',
                        'cta_text' => 'ডিসকাউন্টে অর্ডার করুন',
                        'illustration' => 'cover',
                        'highlights' => ['BPA-ফ্রি ১০০% ফুড গ্রেড', 'ধোয়া ও পরিষ্কার করা খুবই সহজ', 'ছোট ডাইনিং টেবিলেও ৫ বাটি খাবার'],
                    ],
                    [
                        'id' => 'blk-before-5',
                        'type' => 'before_after',
                        'title' => 'সাধারণ ঢাকনা বনাম ৫-লেয়ার ফুড সেফটি কভার',
                        'subtitle' => 'আপনার ডাইনিং টেবিলের পার্থক্য নিজেই দেখুন',
                        'before_title' => 'আগের ঝামেলা',
                        'before_items' => ['টেবিলে বাটি রাখার জায়গা না থাকা', 'মাছি, পিঁপড়া ও ধুলাবালির উপদ্রব', 'অল্প সময়েই রান্না করা খাবার ঠান্ডা হয়ে যাওয়া'],
                        'after_title' => '৫-লেয়ার কভারের সুবিধা',
                        'after_items' => ['একটার ওপর একটা ৫টি তাক—বিশাল জায়গা সাশ্রয়', 'চারদিক বন্ধ থাকায় পোকামাকড় ঢোকার সুযোগ নেই', 'স্বচ্ছ স্লাইডিং দরজা দিয়ে সহজেই খাবার নেওয়া যায়'],
                    ],
                    [
                        'id' => 'blk-benefits-5',
                        'type' => 'benefits_grid',
                        'title' => 'প্রতিটি ঘরের জন্য কেন এটি অপরিহার্য?',
                        'subtitle' => 'স্মার্ট কিচেনের আধুনিক সমাধান',
                        'items' => [
                            ['icon' => 'bi-shield-check', 'title' => 'স্বাস্থ্যসম্মত ও নিরাপদ', 'desc' => 'উন্নতমানের ফুড-গ্রেড প্লাস্টিক, কোনো গন্ধ বা ক্ষতিকর কেমিক্যাল নেই।'],
                            ['icon' => 'bi-thermometer-half', 'title' => 'খাবার গরম রাখে', 'desc' => 'ভেতরের তাপমাত্রা ধরে রেখে খাবার দীর্ঘক্ষণ তাজা রাখে।'],
                            ['icon' => 'bi-stack', 'title' => 'ডিট্যাচেবল ৫টি লেয়ার', 'desc' => 'প্রয়োজন অনুযায়ী ৩, ৪ বা ৫ লেয়ার হিসেবে ব্যবহার করতে পারবেন।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-5',
                        'type' => 'one_step_checkout',
                        'title' => 'অর্ডার কনফার্ম করুন',
                        'subtitle' => 'পণ্য হাতে পেয়ে যাচাই করে টাকা দিন',
                        'cta_text' => 'অর্ডার সাবমিট করুন',
                        'inside_dhaka_fee' => 70,
                        'outside_dhaka_fee' => 130,
                    ],
                ],
            ],

            // 6. 3 Layer Iron Drain Dish Rack
            [
                'name' => '৩-লেয়ার আয়রন ডিশ র‍্যাক (Kitchen Pro)',
                'slug' => 'iron-dish-rack',
                'category' => 'Home',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#ea580c',
                    'accent' => '#475569',
                    'bg' => '#f8fafc',
                    'surface' => '#ffffff',
                    'text' => '#1e293b',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ পিস ৩-লেয়ার হেভি ডিশ র‍্যাক', 'price' => 1650, 'free_delivery' => false, 'badge' => 'Heavy Duty'],
                    ['qty' => 2, 'label' => '২ পিস কম্বো (ফ্রি ডেলিভারি)', 'price' => 3100, 'free_delivery' => true, 'badge' => 'Free Shipping'],
                    ['qty' => 3, 'label' => '৩ পিস হোলসেল প্যাক', 'price' => 4500, 'free_delivery' => true, 'badge' => 'Save ৳450'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-6',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => '১০ বছরের মরিচা-রোধী পাউডার কোটিং',
                        'heading' => '৩-লেয়ার হেভি আয়রন ড্রেইন ডিশ র‍্যাক — অগোছালো রান্নাঘর হোক পরিপাটি',
                        'subheading' => 'প্লেট, বাটি, গ্লাস, চামচ ও কাটিং বোর্ডের জন্য আলাদা স্টোরেজ ও নিচে পানি ঝরানোর ট্রে।',
                        'price_text' => '৳১,৬৫০',
                        'compare_price' => '৳২,৪০০',
                        'cta_text' => 'অর্ডার করতে চাই',
                        'illustration' => 'rack',
                        'highlights' => ['৪০ কেজি পর্যন্ত ওজন ধারণক্ষমতা', 'অ্যান্টি-রাস্ট ব্ল্যাক পাউডার কোটিং', 'প্রতি লেয়ারে ড্রেনেজ ওয়াটার ট্রে'],
                    ],
                    [
                        'id' => 'blk-ingredients-6',
                        'type' => 'ingredients_grid',
                        'title' => '৩-টিয়ার ক্যাপাসিটি ও সাইজ ব্রেকডাউন',
                        'subtitle' => 'ছোট বা বড় যেকোনো রান্নাঘরের কাউন্টারের জন্য উপযুক্ত',
                        'items' => [
                            ['icon' => 'bi-1-square-fill', 'name' => 'টপ টায়ার (১৮+ প্লেট)', 'desc' => 'বড় ডিনার প্লেট ও থালা সাজিয়ে রাখার মজবুত স্লট।'],
                            ['icon' => 'bi-2-square-fill', 'name' => 'মিডল টায়ার (১৬+ বাটি)', 'desc' => 'বাটি, কাপ ও সসপ্যান গুছিয়ে রাখার প্রশস্ত র‍্যাক।'],
                            ['icon' => 'bi-3-square-fill', 'name' => 'বটম টায়ার (গ্লাস ও হাঁড়ি)', 'desc' => 'বড় হাঁড়ি-পাতিল, মগ ও ফলের ঝুড়ি রাখার ফ্ল্যাট বেস।'],
                            ['icon' => 'bi-tools', 'name' => 'সাইড হোল্ডার', 'desc' => 'চামচ, ছুরি ও চপিং বোর্ড রাখার এক্সট্রা হুক ও বাস্কেট।'],
                        ],
                    ],
                    [
                        'id' => 'blk-faq-6',
                        'type' => 'faq_accordion',
                        'title' => 'ডিশ র‍্যাক সম্পর্কিত প্রশ্নোত্তর',
                        'items' => [
                            ['q' => 'ভিজা বাসন রাখলে কি জং ধরবে?', 'a' => 'না, এটি হাই-টেম্পারেচার বেকিং পেইন্ট ও অ্যান্টি-রাস্ট কোটিং যুক্ত কার্বন স্টিল দিয়ে তৈরি।'],
                            ['q' => 'সেটআপ করা কি কঠিন?', 'a' => 'একদমই না—সাথে থাকা ম্যানুয়াল দেখে মাত্র ৫ মিনিটেই নিজে সেটআপ করতে পারবেন।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-6',
                        'type' => 'one_step_checkout',
                        'title' => 'এখনই অর্ডার করুন',
                        'subtitle' => 'সারা বাংলাদেশে নিরাপদ প্যাকেজিং ও হোম ডেলিভারি',
                        'cta_text' => 'ডিশ র‍্যাক অর্ডার করুন',
                        'inside_dhaka_fee' => 80,
                        'outside_dhaka_fee' => 150,
                    ],
                ],
            ],

            // 7. Luxury Belt Landing Page
            [
                'name' => 'লাক্সারি লেদার বেল্ট (Auto-Lock)',
                'slug' => 'luxury-leather-belt',
                'category' => 'Accessories',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#5c3a21',
                    'accent' => '#b08968',
                    'bg' => '#faf6f0',
                    'surface' => '#ffffff',
                    'text' => '#2b1d12',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ পিস অটো-লক লেদার বেল্ট', 'price' => 690, 'free_delivery' => false, 'badge' => 'Single'],
                    ['qty' => 2, 'label' => '২ পিস (ব্ল্যাক + ব্রাউন) ফ্রি ডেলিভারি', 'price' => 1290, 'free_delivery' => true, 'badge' => 'Dual Combo'],
                    ['qty' => 3, 'label' => '৩ পিস এক্সিকিউটিভ গিফট প্যাক', 'price' => 1850, 'free_delivery' => true, 'badge' => 'Save ৳220'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-7',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => '১০০% জেনুইন ফুল-গ্রেইন লেদার',
                        'heading' => 'অটো-লক বকলস লাক্সারি লেদার বেল্ট — ছিদ্র করার ঝামেলা শেষ',
                        'subheading' => 'স্মার্ট অটোম্যাটিক র‍্যাচেট সিস্টেম ও স্ক্র্যাচ-প্রুফ জিংক অ্যালয় বকলস—ফরমাল ও ক্যাজুয়াল উভয় পোশাকেই দারুণ মানানসই।',
                        'price_text' => '৳৬৯০',
                        'compare_price' => '৳১,১৫০',
                        'cta_text' => 'বেল্ট অর্ডার করুন',
                        'illustration' => 'belt',
                        'highlights' => ['২৮ থেকে ৪৪ কোমরের জন্য অ্যাডজাস্টেবল', 'লেদার ফাটার ২ বছরের গ্যারান্টি', 'লাক্সারি গিফট বক্সসহ ডেলিভারি'],
                    ],
                    [
                        'id' => 'blk-benefits-7',
                        'type' => 'benefits_grid',
                        'title' => 'কেন এই অটো-লক বেল্ট আলাদা?',
                        'subtitle' => 'প্রচলিত ছিদ্রযুক্ত বেল্টের চেয়ে ১০ গুণ বেশি টেকসই',
                        'items' => [
                            ['icon' => 'bi-sliders', 'title' => 'মাইক্রো-অ্যাডজাস্টমেন্ট', 'desc' => 'ভেতরের ৩২টি সূক্ষ্ম লক দিয়ে একদম নিখুঁত সাইজ সেট করুন।'],
                            ['icon' => 'bi-award-fill', 'title' => 'খাঁটি চামড়ার নিশ্চয়তা', 'desc' => 'পানি বা ঘামে চামড়ার উপরিভাগ ফাটবে না বা রঙ উঠবে না।'],
                            ['icon' => 'bi-gift-fill', 'title' => 'আদর্শ গিফট আইটেম', 'desc' => 'প্রিয়জনকে উপহার দেওয়ার জন্য প্রিমিয়াম বক্সে পাঠানো হয়।'],
                        ],
                    ],
                    [
                        'id' => 'blk-reviews-7',
                        'type' => 'review_gallery',
                        'title' => 'ক্রেতাদের মতামত',
                        'subtitle' => 'অফিস এক্সিকিউটিভদের প্রথম পছন্দ',
                        'reviews' => [
                            ['name' => 'ইমরান হোসেন', 'city' => 'মতিঝিল, ঢাকা', 'rating' => 5, 'comment' => 'অটো-লক সিস্টেমটা খুবই স্মুথ। কালো ও কফি কালার দুটোই নিয়েছি।'],
                            ['name' => 'আরিফুল ইসলাম', 'city' => 'নারায়ণগঞ্জ', 'rating' => 5, 'comment' => 'গিফট বক্স ও লেদারের ফিনিশিং দামের তুলনায় অনেক ভালো।'],
                            ['name' => 'রাশেদ করিম', 'city' => 'বগুড়া', 'rating' => 5, 'comment' => 'ক্যাশ অন ডেলিভারিতে চেক করে নিয়েছি, ১০০% অরিজিনাল লেদার।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-7',
                        'type' => 'one_step_checkout',
                        'title' => 'দ্রুত অর্ডার কনফার্ম করুন',
                        'subtitle' => 'কালো ও ব্রাউন ২ পিস নিলেই ফ্রি ডেলিভারি!',
                        'cta_text' => 'অর্ডার কনফার্ম করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 110,
                    ],
                ],
            ],

            // 8. Digital Landing Page Bundle (is_digital = true)
            [
                'name' => 'ডিজিটাল প্রোডাক্ট বান্ডেল (Digital Mode)',
                'slug' => 'digital-bundle-pro',
                'category' => 'Digital',
                'is_digital' => true,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#4f46e5',
                    'accent' => '#7c3aed',
                    'bg' => '#f5f3ff',
                    'surface' => '#ffffff',
                    'text' => '#1e1b4b',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => 'বেসিক ডিজিটাল বান্ডেল (১ ইউজার)', 'price' => 299, 'free_delivery' => true, 'badge' => 'Instant Access'],
                    ['qty' => 2, 'label' => 'প্রো ক্রিয়েটর মেগা বান্ডেল + বোনাস', 'price' => 499, 'free_delivery' => true, 'badge' => 'Most Popular'],
                    ['qty' => 3, 'label' => 'এজেন্সি কমার্শিয়াল লাইসেন্স', 'price' => 899, 'free_delivery' => true, 'badge' => 'Commercial'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-8',
                        'type' => 'hero_split',
                        'variant' => 'gradient',
                        'badge' => 'ইনস্ট্যান্ট গুগল ড্রাইভ ডাউনলোড অ্যাক্সেস',
                        'heading' => '৫,০০০+ প্রিমিয়াম ক্যানভা টেমপ্লেট, রিলস ও ডিজিটাল মার্কেটিং মেগা বান্ডেল',
                        'subheading' => 'কোনো ডেলিভারি খরচ বা অপেক্ষা নয়—অর্ডার করার সাথে সাথেই আজীবন ব্যবহারের জন্য হাই-স্পিড ডাউনলোড লিংক পেয়ে যাবেন।',
                        'price_text' => '৳২৯৯',
                        'compare_price' => '৳২,৫০০',
                        'cta_text' => 'ইনস্ট্যান্ট অ্যাক্সেস নিন',
                        'illustration' => 'digital',
                        'highlights' => ['লাইফটাইম অ্যাক্সেস ও ফ্রি আপডেট', 'কোনো শিপিং চার্জ নেই (০৳ ডেলিভারি)', 'বাংলা ও ইংরেজি প্রজেক্ট ফাইল'],
                    ],
                    [
                        'id' => 'blk-ingredients-8',
                        'type' => 'ingredients_grid',
                        'title' => 'এই মেগা বান্ডেলে যা যা থাকছে',
                        'subtitle' => 'ডিজিটাল মার্কেটার, ফ্রিল্যান্সার ও পেজ ওনারদের জন্য কমপ্লিট টুলকিট',
                        'items' => [
                            ['icon' => 'bi-palette-fill', 'name' => '২,৫০০+ Canva টেমপ্লেট', 'desc' => 'ই-কমার্স ব্যানার, ক্যারোসেল ও সোশ্যাল মিডিয়া পোস্ট ডিজাইন।'],
                            ['icon' => 'bi-camera-reels-fill', 'name' => '১,২০০+ রিলস ও শর্টস প্যাক', 'desc' => 'মোটিভেশনাল, প্রোডাক্ট প্রোমো ও ট্রেন্ডিং হুকের ভিডিও কালেকশন।'],
                            ['icon' => 'bi-file-earmark-spreadsheet-fill', 'name' => 'Ad ROI ও ইনভেন্টরি শিট', 'desc' => 'ব্যবসার লাভ-ক্ষতি ও অ্যাড বাজেট হিসাবের রেডি টেমপ্লেট।'],
                            ['icon' => 'bi-journal-code', 'name' => 'AI প্রম্পট ও কপিরাইটিং গাইড', 'desc' => 'বাংলায় হাই-কনভার্টিং সেলস কপি লেখার ৫০০+ প্রম্পট।'],
                        ],
                    ],
                    [
                        'id' => 'blk-faq-8',
                        'type' => 'faq_accordion',
                        'title' => 'ডিজিটাল ডাউনলোড সংক্রান্ত প্রশ্ন',
                        'items' => [
                            ['q' => 'অর্ডার করার পর ফাইল কীভাবে পাবো?', 'a' => 'পেমেন্ট বা অর্ডার কনফার্ম করার সাথে সাথেই আপনার হোয়াটসঅ্যাপ ও ইমেইলে গুগল ড্রাইভ লিংক চলে যাবে।'],
                            ['q' => 'মোবাইল থেকে কি এগুলো ব্যবহার করা যাবে?', 'a' => 'হ্যাঁ, ১০০% ফাইল মোবাইল ও কম্পিউটার—উভয় ডিভাইসেই ব্যবহারযোগ্য।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-8',
                        'type' => 'one_step_checkout',
                        'title' => 'ইনস্ট্যান্ট ডিজিটাল অর্ডার করুন',
                        'subtitle' => 'ডিজিটাল প্রোডাক্টের জন্য কোনো ঠিকানা বা ডেলিভারি চার্জ প্রযোজ্য নয়',
                        'cta_text' => 'অ্যাক্সেস কনফার্ম করুন',
                        'inside_dhaka_fee' => 0,
                        'outside_dhaka_fee' => 0,
                    ],
                ],
            ],

            // 9. Herbal Blood Sugar Infusion
            [
                'name' => 'হারবাল ব্লাড সুগার ইনফিউশন',
                'slug' => 'herbal-sugar-infusion',
                'category' => 'Herbal',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#14532d',
                    'accent' => '#65a30d',
                    'bg' => '#f7fee7',
                    'surface' => '#ffffff',
                    'text' => '#1a2e05',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ মাস কোর্স (১ জার)', 'price' => 980, 'free_delivery' => false, 'badge' => '30 Days'],
                    ['qty' => 2, 'label' => '২ মাস কমপ্লিট কোর্স (ফ্রি ডেলিভারি)', 'price' => 1790, 'free_delivery' => true, 'badge' => 'Recommended'],
                    ['qty' => 3, 'label' => '৩ মাস ফ্যামিলি সেভার', 'price' => 2490, 'free_delivery' => true, 'badge' => 'Best Value'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-9',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => '১০০% প্রাকৃতিক ভেষজ ফর্মুলা (কোনো স্টেরয়েড নয়)',
                        'heading' => 'ন্যাচারাল হারবাল সুগার ব্যালেন্স ইনফিউশন — সুস্থ ও কর্মক্ষম জীবনের প্রাকৃতিক সহায়ক',
                        'subheading' => 'তিতকরলা, মেথি, জাম বীজ, নিম ও অর্জুনের নির্যাসে তৈরি—প্রতিদিনের সুগার নিয়ন্ত্রণে ও শরীরের দুর্বলতা দূর করতে কার্যকর।',
                        'price_text' => '৳৯৮০',
                        'compare_price' => '৳১,৪৫০',
                        'cta_text' => 'অর্ডার করতে ক্লিক করুন',
                        'illustration' => 'herbal',
                        'highlights' => ['কেমিক্যাল ও পার্শ্বপ্রতিক্রিয়া মুক্ত', 'হজমশক্তি ও এনার্জি বৃদ্ধিতে সহায়ক', 'খাঁটি ভেষজ উপাদানে প্রস্তুত'],
                    ],
                    [
                        'id' => 'blk-ingredients-9',
                        'type' => 'ingredients_grid',
                        'title' => 'উপাদানসমূহ ও তাদের প্রাকৃতিক গুণাগুণ',
                        'subtitle' => '৭টি পরীক্ষিত আয়ুর্বেদিক ভেষজের সুষম সমন্বয়',
                        'items' => [
                            ['icon' => 'bi-flower1', 'name' => 'গুড়মার ও মেথি', 'desc' => 'রক্তে শর্করার শোষণ ধীর করতে সাহায্য করে।'],
                            ['icon' => 'bi-tree-fill', 'name' => 'কালো জামের বীজ', 'desc' => 'অগ্ন্যাশয়ের স্বাভাবিক কার্যকারিতা সাপোর্ট করে।'],
                            ['icon' => 'bi-droplet-half', 'name' => 'করলা ও চিরতা এক্সট্র্যাক্ট', 'desc' => 'রক্ত পরিষ্কার রাখে ও শরীরের অলসতা দূর করে।'],
                            ['icon' => 'bi-heart-pulse', 'name' => 'অর্জুন ও দারুচিনি', 'desc' => 'হৃদযন্ত্র সুস্থ রাখে ও মেটাবলিজম উন্নত করে।'],
                        ],
                    ],
                    [
                        'id' => 'blk-timeline-9',
                        'type' => 'progress_timeline',
                        'title' => 'দৈনিক সেবনবিধি ও রুটিন',
                        'subtitle' => 'সর্বোত্তম ফলের জন্য নিয়মিত রুটিন মেনে চলুন',
                        'steps' => [
                            ['step' => 'সকালে খালি পেটে', 'title' => '১ চা চামচ হালকা গরম পানিতে', 'desc' => 'সকালের নাস্তার ২০ মিনিট আগে ১ গ্লাস পানিতে মিশিয়ে পান করুন।'],
                            ['step' => 'রাতে খাবারের পর', 'title' => '১ চা চামচ নিয়মিত সেবন', 'desc' => 'রাতের খাবারের ৩০ মিনিট পর পান করলে ঘুম ও হজম ভালো হয়।'],
                            ['step' => '৩০ দিন পর', 'title' => 'শরীরে সতেজতা অনুভব', 'desc' => 'দুর্বলতা কমে স্বাভাবিক কর্মচাঞ্চল্য ফিরে আসে।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-9',
                        'type' => 'one_step_checkout',
                        'title' => 'সরাসরি অর্ডার করুন',
                        'subtitle' => 'ডাক্তারি পরামর্শ বা যেকোনো প্রশ্নে অর্ডারের পর আমাদের হেল্পলাইন কল করবে',
                        'cta_text' => 'অর্ডার কনফার্ম করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 110,
                    ],
                ],
            ],

            // 10. Smart Scalp Massager
            [
                'name' => 'স্মার্ট স্ক্যাল্প ম্যাসাজার (Relax Pro)',
                'slug' => 'smart-scalp-massager',
                'category' => 'Wellness',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#0d9488',
                    'accent' => '#5eead4',
                    'bg' => '#f0fdfa',
                    'surface' => '#ffffff',
                    'text' => '#134e4a',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ পিস 4D স্মার্ট স্ক্যাল্প ম্যাসাজার', 'price' => 1150, 'free_delivery' => false, 'badge' => 'Single'],
                    ['qty' => 2, 'label' => '২ পিস কাপল সেট (ফ্রি ডেলিভারি)', 'price' => 2150, 'free_delivery' => true, 'badge' => 'Couple Pack'],
                    ['qty' => 3, 'label' => '৩ পিস ফ্যামিলি ওয়েলনেস প্যাক', 'price' => 3090, 'free_delivery' => true, 'badge' => 'Save ৳360'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-10',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => 'IPX7 ওয়াটারপ্রুফ + Type-C রিচার্জেবল',
                        'heading' => '4D স্মার্ট স্ক্যাল্প ম্যাসাজার — চুল পড়া রোধ ও তাৎক্ষণিক স্ট্রেস রিলিফ',
                        'subheading' => '৪টি সফট মেডিকেল-সিলিকন রোটেটিং হেড ও ৮৪টি ম্যাসাজ নোড—মাথার ত্বকে রক্ত সঞ্চালন বাড়িয়ে চুলের গোড়া মজবুত করে।',
                        'price_text' => '৳১,১৫০',
                        'compare_price' => '৳১,৭৫০',
                        'cta_text' => 'অর্ডার করতে ক্লিক করুন',
                        'illustration' => 'massager',
                        'highlights' => ['৪-হেড থ্রিডি রোটেশন প্রযুক্তি', 'গোসলের সময় ও শুকনো চুলে ব্যবহারযোগ্য', 'ঘাড় ও কাঁধের ব্যথায়ও দারুণ আরাম'],
                    ],
                    [
                        'id' => 'blk-benefits-10',
                        'type' => 'benefits_grid',
                        'title' => 'কেন প্রতিদিন ১০ মিনিট স্ক্যাল্প ম্যাসাজ জরুরি?',
                        'subtitle' => 'চুলের যত্ন ও মানসিক প্রশান্তি একসাথে',
                        'items' => [
                            ['icon' => 'bi-arrow-repeat', 'title' => '৪টি রোটেটিং সিলিকন হেড', 'desc' => 'আঙুলের মতো নরম ম্যাসাজে চুল জট বাঁধে না বা ছিঁড়ে যায় না।'],
                            ['icon' => 'bi-droplet-fill', 'title' => 'ওয়েট অ্যান্ড ড্রাই ওয়াটারপ্রুফ', 'desc' => 'শ্যাম্পু বা হেয়ার অয়েল লাগানোর সময়ও নিশ্চিন্তে ব্যবহার করুন।'],
                            ['icon' => 'bi-battery-full', 'title' => 'লং-লাস্টিং ব্যাটারি', 'desc' => 'এক চার্জে টানা ১০ দিন ব্যবহার করা যায়, রয়েছে ৩টি স্পিড মোড।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-10',
                        'type' => 'one_step_checkout',
                        'title' => 'অর্ডার কনফার্ম করতে ফর্ম পূরণ করুন',
                        'subtitle' => 'সারা দেশে দ্রুত ডেলিভারি',
                        'cta_text' => 'ম্যাসাজার অর্ডার করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 120,
                    ],
                ],
            ],

            // 11. Stress Relief OIL
            [
                'name' => 'স্ট্রেস রিলিফ অয়েল (Calm Aroma)',
                'slug' => 'stress-relief-oil',
                'category' => 'Personal Care',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#6d28d9',
                    'accent' => '#c4b5fd',
                    'bg' => '#faf5ff',
                    'surface' => '#ffffff',
                    'text' => '#2e1065',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ বোতল স্ট্রেস রিলিফ অয়েল (৫০ মি.লি.)', 'price' => 590, 'free_delivery' => false, 'badge' => 'Trial'],
                    ['qty' => 2, 'label' => '২ বোতল কম্বো (ফ্রি ডেলিভারি)', 'price' => 1090, 'free_delivery' => true, 'badge' => 'Family Saver'],
                    ['qty' => 3, 'label' => '৩ বোতল রেগুলার কেয়ার প্যাক', 'price' => 1490, 'free_delivery' => true, 'badge' => 'Save ৳280'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-11',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => 'ল্যাভেন্ডার, পেপারমিন্ট ও ক্যামোমাইল অ্যারোমা',
                        'heading' => 'CalmMind স্ট্রেস রিলিফ থেরাপি অয়েল — মাথাব্যথা ও অনিদ্রা থেকে প্রশান্তি',
                        'subheading' => 'সারা দিনের কাজের চাপ, মাইগ্রেন বা ঘুমের সমস্যা? কপালে ও ঘাড়ে মাত্র ২ ফোঁটা ম্যাসাজেই অনুভব করুন শীতল প্রশান্তি।',
                        'price_text' => '৳৫৯০',
                        'compare_price' => '৳৯০০',
                        'cta_text' => 'অর্ডার করুন',
                        'illustration' => 'oil',
                        'highlights' => ['১০০% পিওর এসেনশিয়াল অয়েল ব্লেন্ড', 'নন-স্টিকি দ্রুত শোষিত ফর্মুলা', 'গভীর ঘুম ও রিল্যাক্সেশনে সহায়ক'],
                    ],
                    [
                        'id' => 'blk-ingredients-11',
                        'type' => 'ingredients_grid',
                        'title' => 'খাঁটি এসেনশিয়াল অয়েলের শক্তি',
                        'subtitle' => 'কোনো কৃত্রিম সুগন্ধি বা মিনারেল অয়েল ছাড়াই তৈরি',
                        'items' => [
                            ['icon' => 'bi-flower2', 'name' => 'ফ্রেঞ্চ ল্যাভেন্ডার অয়েল', 'desc' => 'স্নায়ু শান্ত করে এবং গভীর ঘুমে সাহায্য করে।'],
                            ['icon' => 'bi-wind', 'name' => 'ন্যাচারাল পেপারমিন্ট', 'desc' => 'কপালে শীতল অনুভূতি দিয়ে মাথাব্যথা দ্রুত কমায়।'],
                            ['icon' => 'bi-brightness-low-fill', 'name' => 'ক্যামোমাইল এক্সট্র্যাক্ট', 'desc' => 'উদ্বেগ ও পেশীর টান শিথিল করে।'],
                            ['icon' => 'bi-droplet', 'name' => 'সুইট আমন্ড ক্যারিয়ার অয়েল', 'desc' => 'ত্বকে কোনো জ্বালাপোড়া ছাড়াই নরম ও মসৃণ রাখে।'],
                        ],
                    ],
                    [
                        'id' => 'blk-timeline-11',
                        'type' => 'progress_timeline',
                        'title' => 'ব্যবহারের ৩টি সহজ ধাপ',
                        'subtitle' => 'অফিসে, গাড়িতে বা ঘুমানোর আগে ব্যবহার করুন',
                        'steps' => [
                            ['step' => 'ধাপ ১', 'title' => '২-৩ ফোঁটা হাতে নিন', 'desc' => 'আঙুলের ডগায় অল্প পরিমাণ তেল নিন।'],
                            ['step' => 'ধাপ ২', 'title' => 'কপাল ও ঘাড়ে আলতো ম্যাসাজ', 'desc' => 'রগ ও ঘাড়ের পেছনে ১ মিনিট বৃত্তাকারে ম্যাসাজ করুন।'],
                            ['step' => 'ধাপ ৩', 'title' => 'গভীর শ্বাস ও প্রশান্তি', 'desc' => 'এসেনশিয়াল অ্যারোমা গ্রহণ করুন এবং রিল্যাক্স থাকুন।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-11',
                        'type' => 'one_step_checkout',
                        'title' => 'ফ্যামিলি সেভার কম্বো অর্ডার করুন',
                        'subtitle' => '২ বোতল কম্বোতে ডেলিভারি চার্জ ফ্রি',
                        'cta_text' => 'অর্ডার কনফার্ম করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 110,
                    ],
                ],
            ],

            // 12. Organic Honey & Black Seed Combo
            [
                'name' => 'অর্গানিক মধু ও কালোজিরা কম্বো',
                'slug' => 'organic-honey-combo',
                'category' => 'Organic Food',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#b45309',
                    'accent' => '#f59e0b',
                    'bg' => '#fffbeb',
                    'surface' => '#ffffff',
                    'text' => '#451a03',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '৫০০ গ্রাম সুন্দরবন মধু + ২৫০ গ্রাম কালোজিরা', 'price' => 890, 'free_delivery' => false, 'badge' => '750g Combo'],
                    ['qty' => 2, 'label' => '১ কেজি খাঁটি মধু + ৫০০ গ্রাম কালোজিরা কম্বো', 'price' => 1650, 'free_delivery' => true, 'badge' => 'Best Seller'],
                    ['qty' => 3, 'label' => '২ কেজি ফ্যামিলি হেলথ জার প্যাক', 'price' => 2990, 'free_delivery' => true, 'badge' => 'Save ৳480'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-12',
                        'type' => 'hero_video',
                        'variant' => 'warm',
                        'badge' => 'ল্যাব টেস্টেড ১০০% খাঁটি ও ভেজালমুক্ত',
                        'heading' => 'সুন্দরবনের খাঁটি প্রাকৃতিক মধু ও বাছাইকৃত কালোজিরা কম্বো',
                        'subheading' => 'সরাসরি মৌয়ালদের থেকে সংগৃহীত কাঁচা চাকের মধু—কোনো চিনি বা প্রিজারভেটিভ মেশানো হয়নি। পরিবারের রোগ প্রতিরোধ ক্ষমতা বাড়াতে সেরা।',
                        'price_text' => '৳৮৯০',
                        'compare_price' => '৳১,৩০০',
                        'cta_text' => 'খাঁটি মধু অর্ডার করুন',
                        'video_title' => 'চাক কাটা ও ল্যাব পিউরিটি টেস্ট ভিডিও',
                        'video_duration' => '০২:১০ মিনিট',
                        'illustration' => 'honey',
                        'specs' => [
                            ['icon' => 'bi-patch-check-fill', 'label' => 'ল্যাব সার্টিফায়েড'],
                            ['icon' => 'bi-droplet-fill', 'label' => '১০০% র-হানি'],
                            ['icon' => 'bi-shield-plus', 'label' => 'ইমিউনিটি বুস্টার'],
                            ['icon' => 'bi-box-seam', 'label' => 'সিলড গ্লাস জার'],
                        ],
                    ],
                    [
                        'id' => 'blk-benefits-12',
                        'type' => 'benefits_grid',
                        'title' => 'কেন আমাদের মধু ও কালোজিরা ১০০% বিশ্বস্ত?',
                        'subtitle' => 'খাঁটি প্রমাণ পেলেই টাকা পরিশোধ করুন',
                        'items' => [
                            ['icon' => 'bi-clipboard2-check-fill', 'title' => 'BCSIR মানসম্মত টেস্ট', 'desc' => 'চিনি বা কৃত্রিম সিরাপমুক্ত প্রাকৃতিক আর্দ্রতা ও পুষ্টিগুণ বজায়।'],
                            ['icon' => 'bi-flower3', 'name' => 'সুন্দরবন খলিসা ফুলের মধু', 'title' => 'খলিসা ফুলের অরিজিনাল ফ্লেভার', 'desc' => 'হালকা সোনালি রঙ ও অতুলনীয় প্রাকৃতিক ঘ্রাণ।'],
                            ['icon' => 'bi-cash-coin', 'title' => 'মানি-ব্যাক গ্যারান্টি', 'desc' => 'ভেজাল প্রমাণ করতে পারলে সম্পূর্ণ মূল্য ফেরত পাবেন।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-12',
                        'type' => 'one_step_checkout',
                        'title' => 'অর্ডার কনফার্ম করুন',
                        'subtitle' => '১ কেজি কম্বোতে ফ্রি হোম ডেলিভারি!',
                        'cta_text' => 'কম্বো অর্ডার করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 120,
                    ],
                ],
            ],

            // 13. Orthopedic Posture Corrector Belt
            [
                'name' => 'অর্থোপেডিক পশ্চার কারেক্টর বেল্ট',
                'slug' => 'posture-corrector-belt',
                'category' => 'Health',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#0284c7',
                    'accent' => '#0369a1',
                    'bg' => '#f0f9ff',
                    'surface' => '#ffffff',
                    'text' => '#0c4a6e',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১ পিস অর্থোপেডিক পশ্চার বেল্ট', 'price' => 790, 'free_delivery' => false, 'badge' => 'Single'],
                    ['qty' => 2, 'label' => '২ পিস কম্বো (ফ্রি ডেলিভারি)', 'price' => 1450, 'free_delivery' => true, 'badge' => 'Couple Deal'],
                    ['qty' => 3, 'label' => '৩ পিস অফিস ও ফ্যামিলি প্যাক', 'price' => 2090, 'free_delivery' => true, 'badge' => 'Save ৳280'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-13',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => 'ফিজিওথেরাপি-গ্রেড ডুয়াল সাপোর্ট স্ট্র্যাপ',
                        'heading' => 'অর্থোপেডিক পশ্চার কারেক্টর বেল্ট — কুঁজো হয়ে বসা ও কোমর-ঘাড়ের ব্যথা দূর করুন',
                        'subheading' => 'ল্যাপটপে কাজ, ড্রাইভিং বা দীর্ঘক্ষণ বসে থাকার কারণে ঘাড় ও পিঠ ব্যথা? ব্রিদেবল নিওপ্রিন বেল্ট আপনার মেরুদণ্ডকে রাখবে সোজা।',
                        'price_text' => '৳৭৯০',
                        'compare_price' => '৳১,২৫০',
                        'cta_text' => 'এখনই অর্ডার করুন',
                        'illustration' => 'posture',
                        'highlights' => ['ইউনিসেক্স—নারী ও পুরুষ উভয়ের জন্য', 'শার্টের ভেতরেও অনায়াসে পরা যায়', 'দিনে মাত্র ৩০ মিনিটেই পরিবর্তন'],
                    ],
                    [
                        'id' => 'blk-size-13',
                        'type' => 'size_chart_modal',
                        'title' => 'আপনার বডি সাইজ নির্বাচন করুন',
                        'subtitle' => 'অ্যাডজাস্টেবল ভেলক্রো থাকায় সহজেই ফিট হয়',
                        'sizes' => ['S (28-32")', 'M (33-37")', 'L (38-42")', 'XL (43-48")'],
                        'colors' => ['ক্লাসিক ব্ল্যাক', 'মেডিকেল গ্রে'],
                        'chart_rows' => [
                            ['size' => 'S', 'chest' => '28 - 32 ইঞ্চি', 'length' => 'ওজন ৪৫-৫৫ কেজি', 'note' => 'স্লিম'],
                            ['size' => 'M', 'chest' => '33 - 37 ইঞ্চি', 'length' => 'ওজন ৫৬-৭০ কেজি', 'note' => 'স্ট্যান্ডার্ড'],
                            ['size' => 'L', 'chest' => '38 - 42 ইঞ্চি', 'length' => 'ওজন ৭১-৮৫ কেজি', 'note' => 'লার্জ'],
                            ['size' => 'XL', 'chest' => '43 - 48 ইঞ্চি', 'length' => 'ওজন ৮৬-১০৫ কেজি', 'note' => 'এক্সট্রা লার্জ'],
                        ],
                    ],
                    [
                        'id' => 'blk-before-13',
                        'type' => 'before_after',
                        'title' => 'ভুল পশ্চার বনাম সঠিক মেরুদণ্ড',
                        'subtitle' => 'সঠিক ভঙ্গিতে বসা ও দাঁড়ানো আপনার আত্মবিশ্বাস বাড়ায়',
                        'before_title' => 'বেল্ট ছাড়া ঝুঁকে থাকার সমস্যা',
                        'before_items' => ['কাঁধ ঝুলে যাওয়া ও ঘাড়ে তীব্র ব্যথা', 'কাজের সময় দ্রুত ক্লান্তি ও মাথাব্যথা', 'স্পন্ডিলোসিস ও ব্যাক-পেইনের ঝুঁকি'],
                        'after_title' => 'পশ্চার বেল্ট ব্যবহারের পর',
                        'after_items' => ['মেরুদণ্ড স্বাভাবিক সোজা অবস্থানে থাকে', 'ঘাড় ও কাঁধের পেশীর ওপর চাপ কমে যায়', 'উচ্চতা ও ব্যক্তিত্ব আরও আকর্ষণীয় দেখায়'],
                    ],
                    [
                        'id' => 'blk-checkout-13',
                        'type' => 'one_step_checkout',
                        'title' => 'অর্ডার ফর্ম পূরণ করুন',
                        'subtitle' => 'পণ্য বুঝে পেয়ে ডেলিভারিম্যানের কাছে টাকা দিন',
                        'cta_text' => 'বেল্ট অর্ডার করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 110,
                    ],
                ],
            ],

            // 14. Solar Motion Sensor Security Light
            [
                'name' => 'সোলার মোশন সিকিউরিটি লাইট (100 LED)',
                'slug' => 'solar-motion-light',
                'category' => 'Outdoor',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#eab308',
                    'accent' => '#facc15',
                    'bg' => '#09090b',
                    'surface' => '#18181b',
                    'text' => '#fafafa',
                ],
                'default_bundles' => [
                    ['qty' => 2, 'label' => '২ পিস স্টার্টার প্যাক', 'price' => 890, 'free_delivery' => false, 'badge' => '2-Pack'],
                    ['qty' => 4, 'label' => '৪ পিস হোম সিকিউরিটি কম্বো (ফ্রি ডেলিভারি)', 'price' => 1650, 'free_delivery' => true, 'badge' => 'Most Popular'],
                    ['qty' => 6, 'label' => '৬ পিস মেগা বাউন্ডারি প্যাক', 'price' => 2350, 'free_delivery' => true, 'badge' => 'Best Value'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-14',
                        'type' => 'hero_split',
                        'variant' => 'dark',
                        'badge' => '০৳ বিদ্যুৎ বিল • IP65 ওয়াটারপ্রুফ • PIR মোশন সেন্সর',
                        'heading' => '১০০ LED সোলার মোশন সেন্সর লাইট — বিদ্যুৎ ছাড়াই রাতভর বাড়ি রাখুন আলোকিত',
                        'subheading' => 'দিনের বেলায় সূর্যের আলোয় অটো চার্জ হবে এবং রাতে গেট, ছাদ বা বাগানে কেউ এলেই সেন্সরের মাধ্যমে উজ্জ্বল আলো জ্বলে উঠবে।',
                        'price_text' => '৳৮৯০ (২ পিস)',
                        'compare_price' => '৳১,৪০০',
                        'cta_text' => 'প্যাক অর্ডার করুন',
                        'illustration' => 'solar',
                        'highlights' => ['তার বা ইলেকট্রিশিয়ান ছাড়াই ৫ মিনিটে সেটআপ', '৩টি স্মার্ট লাইটিং মোড', 'ঝড়-বৃষ্টিতেও নষ্ট হয় না (IP65)'],
                    ],
                    [
                        'id' => 'blk-ingredients-14',
                        'type' => 'ingredients_grid',
                        'title' => '৩টি স্মার্ট লাইটিং মোড ও ফিচার',
                        'subtitle' => 'আপনার প্রয়োজন অনুযায়ী মোড বাছাই করুন',
                        'items' => [
                            ['icon' => 'bi-brightness-high-fill', 'name' => 'মোড ১: মোশন অ্যালার্ট', 'desc' => 'মানুষ বা গাড়ি কাছে এলে ১০০% উজ্জ্বল আলো জ্বলবে, চলে গেলে অফ।'],
                            ['icon' => 'bi-moon-stars-fill', 'name' => 'মোড ২: ডিম + মোশন', 'desc' => 'সারা রাত হালকা আলো থাকবে, মুভমেন্ট পেলে ফুল ব্রাইটনেস।'],
                            ['icon' => 'bi-lightbulb-fill', 'name' => 'মোড ৩: কনস্ট্যান্ট নাইট', 'desc' => 'সন্ধ্যা থেকে ভোর পর্যন্ত একটানা মাঝারি আলো জ্বলবে।'],
                            ['icon' => 'bi-cloud-rain-heavy-fill', 'name' => 'IP65 ওয়াটারপ্রুফ', 'desc' => 'তীব্র রোদ, বৃষ্টি ও ধুলাবালিতে ১২ মাস নির্বিঘ্নে কাজ করে।'],
                        ],
                    ],
                    [
                        'id' => 'blk-before-14',
                        'type' => 'before_after',
                        'title' => 'সাধারণ বাল্ব বনাম সোলার সেন্সর লাইট',
                        'subtitle' => 'বিদ্যুৎ খরচ ও নিরাপত্তা—দুটিই একসাথে সমাধান',
                        'before_title' => 'সাধারণ আউটডোর লাইটের সমস্যা',
                        'before_items' => ['প্রতি মাসে অতিরিক্ত বিদ্যুৎ বিল', 'লোডশেডিং হলেই পুরো বাড়ি অন্ধকার', 'লম্বা তার টানা ও বৃষ্টির সময় শর্ট-সার্কিট ঝুঁকি'],
                        'after_title' => 'সোলার মোশন লাইটের সুবিধা',
                        'after_items' => ['আজীবন সম্পূর্ণ ফ্রি সৌরবিদ্যুতে চলে', 'লোডশেডিংয়েও সারারাত উজ্জ্বল নিরাপত্তা', '২টি স্ক্রু দিয়ে দেয়ালে লাগালেই রেডি'],
                    ],
                    [
                        'id' => 'blk-checkout-14',
                        'type' => 'one_step_checkout',
                        'title' => 'আপনার সোলার প্যাক অর্ডার করুন',
                        'subtitle' => '৪ ও ৬ পিস প্যাকে সারা দেশে ফ্রি ডেলিভারি',
                        'cta_text' => 'অর্ডার কনফার্ম করুন',
                        'inside_dhaka_fee' => 70,
                        'outside_dhaka_fee' => 130,
                    ],
                ],
            ],

            // 15. Herbal Anti-Hairfall Oil & Serum
            [
                'name' => 'হারবাল অ্যান্টি-হেয়ারফল অয়েল ও সিরাম',
                'slug' => 'herbal-hair-serum',
                'category' => 'Hair Care',
                'is_digital' => false,
                'is_active' => true,
                'theme_colors' => [
                    'primary' => '#15803d',
                    'accent' => '#ca8a04',
                    'bg' => '#f2fbf5',
                    'surface' => '#ffffff',
                    'text' => '#14532d',
                ],
                'default_bundles' => [
                    ['qty' => 1, 'label' => '১টি অ্যান্টি-হেয়ারফল অয়েল (২০০ মি.লি.)', 'price' => 650, 'free_delivery' => false, 'badge' => 'Oil Only'],
                    ['qty' => 2, 'label' => 'অয়েল + গ্রোথ সিরাম কম্বো (ফ্রি ডেলিভারি)', 'price' => 1190, 'free_delivery' => true, 'badge' => 'Best Result'],
                    ['qty' => 3, 'label' => '৩ মাসের কমপ্লিট হেয়ার কোর্স', 'price' => 1690, 'free_delivery' => true, 'badge' => 'Save ৳260'],
                ],
                'default_blocks' => [
                    [
                        'id' => 'blk-hero-15',
                        'type' => 'hero_split',
                        'variant' => 'light',
                        'badge' => '৪২টি প্রাকৃতিক ভেষজ ও রোজমেরি এক্সট্র্যাক্ট',
                        'heading' => 'হারবাল অ্যান্টি-হেয়ারফল অয়েল ও স্ক্যাল্প সিরাম — চুল পড়া বন্ধ করে নতুন চুল গজাতে সহায়ক',
                        'subheading' => 'আমলকী, ভৃঙ্গরাজ, জবা, কালোজিরা ও রোজমেরি অয়েলের নির্যাসে তৈরি—চুলের গোড়া শক্ত করে ও খুশকি দূর করে।',
                        'price_text' => '৳৬৫০',
                        'compare_price' => '৳১,০৫০',
                        'cta_text' => 'হেয়ার কম্বো অর্ডার করুন',
                        'illustration' => 'serum',
                        'highlights' => ['সালফেট ও প্যারাবেন মুক্ত', 'নারী ও পুরুষ উভয়ের ব্যবহারযোগ্য', 'হোয়াটসঅ্যাপে ফ্রি হেয়ার কনসালটেশন'],
                    ],
                    [
                        'id' => 'blk-ingredients-15',
                        'type' => 'ingredients_grid',
                        'title' => '৪২টি ভেষজের মূল শক্তিশালী উপাদান',
                        'subtitle' => 'কাঠের ঘানিতে ভাঙা খাঁটি নারিকেল ও তিলের তেলের বেস',
                        'items' => [
                            ['icon' => 'bi-flower1', 'name' => 'ভৃঙ্গরাজ ও আমলকী', 'desc' => 'দুর্বল চুলের গোড়ায় পুষ্টি জুগিয়ে চুল পড়া কমায়।'],
                            ['icon' => 'bi-droplet-fill', 'name' => 'রোজমেরি ও পেপারমিন্ট', 'desc' => 'নতুন বেবি-হেয়ার গজাতে স্ক্যাল্প উদ্দীপিত করে।'],
                            ['icon' => 'bi-stars', 'name' => 'জবা ফুল ও মেথি', 'desc' => 'চুল নরম, সিল্কি ও ঘন কালো করে তোলে।'],
                            ['icon' => 'bi-shield-check', 'name' => 'নিম ও টি-ট্রি অয়েল', 'desc' => 'মাথার ত্বকের খুশকি ও চুলকানি দূর করে।'],
                        ],
                    ],
                    [
                        'id' => 'blk-timeline-15',
                        'type' => 'progress_timeline',
                        'title' => '১৫ দিন ও ৩০ দিনের ব্যবহারিক ফলাফল',
                        'subtitle' => 'সপ্তাহে ৩ দিন নিয়মিত ব্যবহারে ধারাবাহিক পরিবর্তন',
                        'steps' => [
                            ['step' => 'প্রথম ৭-১৫ দিন', 'title' => 'খুশকি ও চুল পড়া নিয়ন্ত্রণ', 'desc' => 'আঁচড়ানোর সময় অতিরিক্ত চুল পড়া উল্লেখযোগ্যভাবে কমে আসবে।'],
                            ['step' => '১৫-৩০ দিন', 'title' => 'চুলের গোড়া মজবুত হওয়া', 'desc' => 'চুলে প্রাকৃতিক উজ্জ্বলতা ও ভলিউম ফিরে আসবে।'],
                            ['step' => '৪৫-৬০ দিন', 'title' => 'নতুন চুল গজানোর শুরু', 'desc' => 'ফাঁকা স্থানে সূক্ষ্ম বেবি-হেয়ার দেখা যাবে।'],
                        ],
                    ],
                    [
                        'id' => 'blk-reviews-15',
                        'type' => 'review_gallery',
                        'title' => 'ব্যবহারকারীদের বাস্তব রিভিউ',
                        'subtitle' => 'শত শত সন্তুষ্ট গ্রাহকের ভালোবাসা',
                        'reviews' => [
                            ['name' => 'সাদিয়া আফরিন', 'city' => 'মিরপুর, ঢাকা', 'rating' => 5, 'comment' => 'মাত্র ৩ সপ্তাহেই চুল পড়া প্রায় ৭০% কমে গেছে। ঘ্রাণটাও খুব সুন্দর।'],
                            ['name' => 'তৌহিদুল ইসলাম', 'city' => 'কুমিল্লা', 'rating' => 5, 'comment' => 'অয়েল ও সিরাম কম্বোটা সত্যিই দারুণ কাজ করে, মাথা ঠান্ডা রাখে।'],
                            ['name' => 'মেহজাবিন চৌধুরী', 'city' => 'সিলেট', 'rating' => 5, 'comment' => 'চুল আগের চেয়ে অনেক বেশি সফট ও ঝলমলে হয়েছে।'],
                        ],
                    ],
                    [
                        'id' => 'blk-checkout-15',
                        'type' => 'one_step_checkout',
                        'title' => 'অর্ডার কনফার্ম করুন',
                        'subtitle' => 'কোনো প্রশ্ন থাকলে সরাসরি WhatsApp কনসালটেশন বাটনে যোগাযোগ করুন',
                        'cta_text' => 'অর্ডার সাবমিট করুন',
                        'inside_dhaka_fee' => 60,
                        'outside_dhaka_fee' => 110,
                        'whatsapp_number' => '8801700000000',
                    ],
                ],
            ],
        ];
    }
}
