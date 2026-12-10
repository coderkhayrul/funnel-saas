<?php

namespace App\Livewire\Dashboard;

use App\Domains\Catalog\Services\ProductService;
use App\Domains\Funnel\Services\FunnelService;
use App\Models\FunnelPage;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard')]
#[Title('Funnel Page Builder')]
class FunnelBuilder extends Component
{
    public FunnelPage $funnelPage;

    public string $title = '';
    public string $slug = '';
    public ?int $productId = null;
    public bool $isDigital = false;
    public bool $isPublished = false;

    /** @var array<int, array<string, mixed>> */
    public array $blocks = [];

    /** @var array<int, array<string, mixed>> */
    public array $bundleOffers = [];

    /** @var array<string, string> */
    public array $themeColors = [];

    public int $selectedBlockIndex = 0;
    public string $rightTab = 'block';
    public string $statusMessage = '';

    public function mount(FunnelPage $funnelPage): void
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        if ((int) $funnelPage->tenant_id !== (int) $tenant->id) {
            abort(403);
        }

        $this->funnelPage = $funnelPage;
        $this->title = $funnelPage->title;
        $this->slug = $funnelPage->slug;
        $this->productId = $funnelPage->product_id;
        $this->isDigital = (bool) $funnelPage->is_digital;
        $this->isPublished = (bool) $funnelPage->is_published;

        $this->blocks = collect($funnelPage->blocks ?? [])
            ->map(function (array $block): array {
                if (empty($block['id'])) {
                    $block['id'] = 'blk-' . Str::lower(Str::random(6));
                }

                return $block;
            })
            ->values()
            ->all();

        $this->bundleOffers = $funnelPage->bundle_offers ?? [
            ['qty' => 1, 'label' => '১ পিস রেগুলার প্যাক', 'price' => 990, 'free_delivery' => false, 'badge' => 'Standard'],
        ];

        $this->themeColors = array_merge([
            'primary' => '#4f46e5',
            'accent' => '#f59e0b',
            'bg' => '#ffffff',
            'surface' => '#ffffff',
            'text' => '#0f172a',
        ], $funnelPage->theme_colors ?? []);
    }

    public function selectBlock(int $index): void
    {
        if (isset($this->blocks[$index])) {
            $this->selectedBlockIndex = $index;
            $this->rightTab = 'block';
        }
    }

    /**
     * Reorder blocks after SortableJS drag-and-drop.
     *
     * @param  array<int, string>  $orderedIds
     */
    public function reorderBlocks(array $orderedIds): void
    {
        $selectedId = $this->blocks[$this->selectedBlockIndex]['id'] ?? null;
        $byId = collect($this->blocks)->keyBy('id');

        $reordered = [];
        foreach ($orderedIds as $id) {
            if ($byId->has($id)) {
                $reordered[] = $byId->get($id);
                $byId->forget($id);
            }
        }

        foreach ($byId as $remaining) {
            $reordered[] = $remaining;
        }

        $this->blocks = array_values($reordered);

        if ($selectedId) {
            $newIndex = collect($this->blocks)->search(fn (array $b): bool => ($b['id'] ?? null) === $selectedId);
            $this->selectedBlockIndex = $newIndex !== false ? (int) $newIndex : 0;
        }
    }

    public function addBlock(string $type): void
    {
        $this->blocks[] = $this->defaultBlockPayload($type);
        $this->selectedBlockIndex = count($this->blocks) - 1;
        $this->rightTab = 'block';
    }

    public function removeBlock(int $index): void
    {
        if (! isset($this->blocks[$index])) {
            return;
        }

        unset($this->blocks[$index]);
        $this->blocks = array_values($this->blocks);
        $this->selectedBlockIndex = max(0, min($this->selectedBlockIndex, count($this->blocks) - 1));
    }

    public function addHighlight(): void
    {
        if (! isset($this->blocks[$this->selectedBlockIndex])) {
            return;
        }

        $this->blocks[$this->selectedBlockIndex]['highlights'][] = 'নতুন বৈশিষ্ট্য';
    }

    public function removeHighlight(int $itemIndex): void
    {
        if (! isset($this->blocks[$this->selectedBlockIndex]['highlights'][$itemIndex])) {
            return;
        }

        unset($this->blocks[$this->selectedBlockIndex]['highlights'][$itemIndex]);
        $this->blocks[$this->selectedBlockIndex]['highlights'] = array_values($this->blocks[$this->selectedBlockIndex]['highlights']);
    }

    public function addBlockListItem(string $key = 'items'): void
    {
        if (! isset($this->blocks[$this->selectedBlockIndex])) {
            return;
        }

        $newItem = match ($key) {
            'reviews' => ['name' => 'নতুন ক্রেতা', 'city' => 'ঢাকা', 'rating' => 5, 'comment' => 'চমৎকার প্রোডাক্ট!'],
            'steps' => ['step' => 'নতুন ধাপ', 'title' => 'শিরোনাম', 'desc' => 'বিবরণ লিখুন'],
            'tiers' => ['level' => 'Note', 'title' => 'সুবাস', 'notes' => 'বিবরণ', 'duration' => '৪-৬ ঘন্টা'],
            default => ['icon' => 'bi-check-circle-fill', 'title' => 'নতুন পয়েন্ট', 'name' => 'নতুন উপাদান', 'desc' => 'সংক্ষিপ্ত বিবরণ'],
        };

        $this->blocks[$this->selectedBlockIndex][$key][] = $newItem;
    }

    public function removeBlockListItem(string $key, int $itemIndex): void
    {
        if (! isset($this->blocks[$this->selectedBlockIndex][$key][$itemIndex])) {
            return;
        }

        unset($this->blocks[$this->selectedBlockIndex][$key][$itemIndex]);
        $this->blocks[$this->selectedBlockIndex][$key] = array_values($this->blocks[$this->selectedBlockIndex][$key]);
    }

    public function addFaqItem(): void
    {
        if (! isset($this->blocks[$this->selectedBlockIndex])) {
            return;
        }

        $this->blocks[$this->selectedBlockIndex]['items'][] = [
            'q' => 'নতুন প্রশ্ন?',
            'a' => 'এখানে উত্তর লিখুন।',
        ];
    }

    public function addBundleOffer(): void
    {
        $this->bundleOffers[] = [
            'qty' => count($this->bundleOffers) + 1,
            'label' => 'নতুন কম্বো প্যাক',
            'price' => 1500,
            'free_delivery' => true,
            'badge' => 'Special',
        ];
    }

    public function removeBundleOffer(int $index): void
    {
        if (count($this->bundleOffers) <= 1 || ! isset($this->bundleOffers[$index])) {
            return;
        }

        unset($this->bundleOffers[$index]);
        $this->bundleOffers = array_values($this->bundleOffers);
    }

    public function save(FunnelService $funnelService, bool $publish = false): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:150'],
        ]);

        if ($publish) {
            $this->isPublished = true;
        }

        $updated = $funnelService->saveBuilderState($this->funnelPage, [
            'title' => $this->title,
            'slug' => $this->slug,
            'product_id' => $this->productId,
            'blocks' => $this->blocks,
            'bundle_offers' => $this->bundleOffers,
            'theme_colors' => $this->themeColors,
            'is_digital' => $this->isDigital,
            'is_published' => $this->isPublished,
        ]);

        $this->funnelPage = $updated;
        $this->slug = $updated->slug;
        $this->statusMessage = $publish
            ? 'ফানেল পেজটি সেভ ও পাবলিশ হয়েছে (Redis ক্যাশ রিফ্রেশ হয়েছে)!'
            : 'ড্রাফট পরিবর্তন সফলভাবে সেভ হয়েছে!';
    }

    /**
     * Available section blocks that can be added in the builder.
     *
     * @return array<string, string>
     */
    public function availableBlockTypes(): array
    {
        return [
            'announcement_strip' => 'Top Announcement Bar',
            'hero_split' => 'Hero Split Banner',
            'hero_video' => 'Hero Video Showcase',
            'trust_badges' => 'Trust Badges Strip',
            'before_after' => 'Before / After Comparison',
            'benefits_grid' => 'Benefits Grid',
            'ingredients_grid' => 'Ingredients / Specs Grid',
            'size_chart_modal' => 'Size Chart & Variant Selector',
            'notes_pyramid' => 'Fragrance Notes Pyramid',
            'progress_timeline' => 'Progress / Usage Timeline',
            'review_gallery' => 'Customer Reviews',
            'faq_accordion' => 'FAQ Accordion',
            'one_step_checkout' => 'One-Step Checkout',
            'sticky_mobile_cta' => 'Sticky Mobile Bottom CTA',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBlockPayload(string $type): array
    {
        $id = 'blk-' . Str::lower(Str::random(6));

        return match ($type) {
            'announcement_strip' => [
                'id' => $id,
                'type' => 'announcement_strip',
                'badge' => 'স্পেশাল অফার',
                'text' => '২ পিস কম্বো অর্ডারে সারা দেশে ফ্রি হোম ডেলিভারি!',
            ],
            'trust_badges' => [
                'id' => $id,
                'type' => 'trust_badges',
                'items' => [
                    ['icon' => 'bi-cash-coin', 'title' => 'ক্যাশ-অন-ডেলিভারি', 'desc' => 'পণ্য হাতে পেয়ে মূল্য পরিশোধ'],
                    ['icon' => 'bi-truck', 'title' => 'দ্রুত হোম ডেলিভারি', 'desc' => 'সারা দেশে ২৪-৭২ ঘন্টায়'],
                    ['icon' => 'bi-patch-check-fill', 'title' => 'অরিজিনাল গ্যারান্টি', 'desc' => 'চেক করে রিসিভ করার সুযোগ'],
                    ['icon' => 'bi-arrow-repeat', 'title' => 'সহজ রিটার্ন', 'desc' => '৭ দিনের এক্সচেঞ্জ সুবিধা'],
                ],
            ],
            'sticky_mobile_cta' => [
                'id' => $id,
                'type' => 'sticky_mobile_cta',
                'label' => 'স্পেশাল অফার',
                'cta_text' => 'অর্ডার করুন',
            ],
            'hero_video' => [
                'id' => $id,
                'type' => 'hero_video',
                'variant' => 'dark',
                'badge' => 'নতুন ভিডিও শোকেস',
                'heading' => 'প্রোডাক্ট লাইভ ডেমো ও আনবক্সিং',
                'subheading' => 'বিস্তারিত ফিচার ও ব্যবহার পদ্ধতি দেখুন।',
                'price_text' => '৳৯৯০',
                'compare_price' => '৳১,৪৫০',
                'cta_text' => 'অর্ডার করুন',
                'video_title' => 'প্রোডাক্ট রিভিউ ভিডিও',
                'video_duration' => '০১:৩০ মিনিট',
                'specs' => [['icon' => 'bi-patch-check-fill', 'label' => 'প্রিমিয়াম কোয়ালিটি']],
            ],
            'before_after' => [
                'id' => $id,
                'type' => 'before_after',
                'title' => 'ব্যবহারের আগে ও পরে পার্থক্য',
                'subtitle' => 'তুলনামূলক পরিবর্তন দেখুন',
                'before_title' => 'আগের সমস্যা',
                'before_items' => ['সাধারণ পণ্যের অসুবিধা'],
                'after_title' => 'আমাদের পণ্যের সমাধান',
                'after_items' => ['কার্যকর ও টেকসই সমাধান'],
            ],
            'notes_pyramid' => [
                'id' => $id,
                'type' => 'notes_pyramid',
                'title' => 'ফ্র্যাগ্রেন্স নোটস পিরামিড',
                'subtitle' => '৩ স্তরের সুবাস',
                'tiers' => [
                    ['level' => 'Top Notes', 'title' => 'প্রাথমিক সুবাস', 'notes' => 'ফ্রেশ ও সতেজ', 'duration' => '০-১ ঘন্টা'],
                    ['level' => 'Middle Notes', 'title' => 'মূল সুবাস', 'notes' => 'মসৃণ ফ্লোরাল', 'duration' => '১-৮ ঘন্টা'],
                    ['level' => 'Base Notes', 'title' => 'স্থায়ী সুবাস', 'notes' => 'গভীর উদ ও অ্যাম্বার', 'duration' => '৮-২৪ ঘন্টা'],
                ],
            ],
            'size_chart_modal' => [
                'id' => $id,
                'type' => 'size_chart_modal',
                'title' => 'সাইজ ও কালার সিলেক্ট করুন',
                'subtitle' => 'সঠিক সাইজ বেছে নিন',
                'sizes' => ['M', 'L', 'XL'],
                'colors' => ['Black', 'Maroon'],
                'chart_rows' => [
                    ['size' => 'M', 'chest' => '40"', 'length' => '41"', 'note' => 'Regular'],
                    ['size' => 'L', 'chest' => '42"', 'length' => '42"', 'note' => 'Regular'],
                ],
            ],
            'ingredients_grid' => [
                'id' => $id,
                'type' => 'ingredients_grid',
                'title' => 'মূল উপাদানসমূহ',
                'subtitle' => 'প্রাকৃতিক ও নিরাপদ উপাদান',
                'items' => [
                    ['icon' => 'bi-flower1', 'name' => 'প্রাকৃতিক নির্যাস', 'desc' => '১০০% খাঁটি উপাদান'],
                ],
            ],
            'benefits_grid' => [
                'id' => $id,
                'type' => 'benefits_grid',
                'title' => 'কেন আমাদের পণ্য নিবেন?',
                'subtitle' => 'গুণগত মানের শতভাগ নিশ্চয়তা',
                'items' => [
                    ['icon' => 'bi-check-circle-fill', 'title' => 'সেরা মান', 'desc' => 'সরাসরি যাচাইকৃত পণ্য'],
                ],
            ],
            'progress_timeline' => [
                'id' => $id,
                'type' => 'progress_timeline',
                'title' => 'ব্যবহার ও ফলাফল টাইমলাইন',
                'subtitle' => 'ধাপে ধাপে ফলাফল',
                'steps' => [
                    ['step' => 'ধাপ ১', 'title' => 'প্রথম সপ্তাহ', 'desc' => 'প্রাথমিক পরিবর্তন শুরু'],
                ],
            ],
            'review_gallery' => [
                'id' => $id,
                'type' => 'review_gallery',
                'title' => 'ক্রেতাদের রিভিউ',
                'subtitle' => 'ভেরিফায়েড কাস্টমার ফিডব্যাক',
                'reviews' => [
                    ['name' => 'রাকিব হাসান', 'city' => 'ঢাকা', 'rating' => 5, 'comment' => 'খুবই ভালো মানের পণ্য।'],
                ],
            ],
            'faq_accordion' => [
                'id' => $id,
                'type' => 'faq_accordion',
                'title' => 'সচরাচর জিজ্ঞাসা (FAQ)',
                'items' => [
                    ['q' => 'ডেলিভারি হতে কতদিন সময় লাগে?', 'a' => 'ঢাকার ভেতরে ২৪-৪৮ ঘন্টা এবং ঢাকার বাইরে ২-৩ দিন।'],
                ],
            ],
            'one_step_checkout' => [
                'id' => $id,
                'type' => 'one_step_checkout',
                'title' => 'অর্ডার কনফার্ম করতে ফর্ম পূরণ করুন',
                'subtitle' => 'পণ্য হাতে পেয়ে টাকা পরিশোধ করুন',
                'cta_text' => 'অর্ডার কনফার্ম করুন',
                'inside_dhaka_fee' => 60,
                'outside_dhaka_fee' => 120,
            ],
            default => [
                'id' => $id,
                'type' => 'hero_split',
                'variant' => 'light',
                'badge' => 'স্পেশাল অফার',
                'heading' => 'নতুন প্রোডাক্ট হেডলাইন',
                'subheading' => 'আকর্ষণীয় সাবহেডিং এখানে লিখুন।',
                'price_text' => '৳৯৯০',
                'compare_price' => '৳১,৪৫০',
                'cta_text' => 'অর্ডার করুন',
                'highlights' => ['১০০% অরিজিনাল পণ্য'],
            ],
        };
    }

    public function render(ProductService $productService): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $products = $productService->listForSelect($tenant);
        $linkedProduct = $this->productId
            ? Product::query()->where('tenant_id', $tenant->id)->find($this->productId)
            : null;

        return view('livewire.dashboard.funnel-builder', [
            'products' => $products,
            'linkedProduct' => $linkedProduct,
            'blockTypes' => $this->availableBlockTypes(),
        ])->layoutData([
            'title' => 'Builder — ' . $this->title,
            'pageTitle' => 'Funnel Builder: ' . $this->title,
        ]);
    }
}
