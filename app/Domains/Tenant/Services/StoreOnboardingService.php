<?php

namespace App\Domains\Tenant\Services;

use App\Domains\Funnel\Services\FunnelService;
use App\Domains\Tenant\Middleware\IdentifyTenant;
use App\Domains\Wallet\Services\WalletService;
use App\Models\FunnelPage;
use App\Models\FunnelTemplate;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreOnboardingService
{
    public const SIGNUP_BONUS_AMOUNT = 50.00;
    public const DEFAULT_PER_ORDER_FEE = 1.00;

    /**
     * Subdomains reserved for platform infrastructure.
     *
     * @var array<int, string>
     */
    protected array $reservedSubdomains = [
        'www',
        'admin',
        'api',
        'app',
        'mail',
        'billing',
        'support',
        'dashboard',
        'cdn',
        'static',
    ];

    public function __construct(
        protected WalletService $walletService,
        protected FunnelService $funnelService
    ) {}

    /**
     * Register a new merchant, provision their store, credit signup bonus,
     * and seed a default starter product and published funnel page.
     *
     * @param  array<string, mixed>  $data
     * @return array{user: User, tenant: Tenant, product: Product, funnel: FunnelPage}
     */
    public function registerMerchant(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $user = User::create([
                'name' => $data['name'],
                'email' => strtolower(trim((string) $data['email'])),
                'phone' => trim((string) $data['phone']),
                'password' => $data['password'],
            ]);

            $subdomain = $this->generateUniqueSubdomain((string) ($data['subdomain'] ?? $data['store_name']));

            $tenant = Tenant::forceCreate([
                'user_id' => $user->id,
                'store_name' => trim((string) $data['store_name']),
                'subdomain' => $subdomain,
                'wallet_balance' => 0.00,
                'per_order_fee' => self::DEFAULT_PER_ORDER_FEE,
                'is_active' => true,
            ]);

            $this->walletService->credit(
                $tenant,
                self::SIGNUP_BONUS_AMOUNT,
                'Welcome signup bonus (৳50.00)',
                WalletTransaction::TYPE_BONUS
            );

            $product = Product::forceCreate([
                'tenant_id' => $tenant->id,
                'name' => 'প্রিমিয়াম স্টার্টার প্রোডাক্ট',
                'sku' => 'START-' . strtoupper(Str::random(4)),
                'purchase_price' => 550.00,
                'selling_price' => 990.00,
                'stock_quantity' => 50,
                'weight_grams' => 300,
            ]);

            $selectedTemplate = ! empty($data['template'])
                ? FunnelTemplate::query()->where('slug', trim((string) $data['template']))->where('is_active', true)->first()
                : null;

            if ($selectedTemplate) {
                $funnel = $this->funnelService->cloneFromTemplate($tenant, $selectedTemplate, $product);
                $funnel->is_published = true;
                $funnel->save();
            } else {
                $funnel = FunnelPage::forceCreate([
                    'tenant_id' => $tenant->id,
                    'product_id' => $product->id,
                    'title' => $tenant->store_name . ' — স্পেশাল অফার',
                    'slug' => 'starter-offer',
                    'blocks' => [
                        [
                            'id' => 'blk-hero-starter',
                            'type' => 'hero_split',
                            'variant' => 'light',
                            'badge' => 'সীমিত সময়ের অফার',
                            'heading' => $product->name . ' — আজই অর্ডার করুন',
                            'subheading' => 'সারাদেশে দ্রুত ক্যাশ-অন-ডেলিভারি সুবিধা।',
                            'price_text' => '৳৯৯০',
                            'cta_text' => 'অর্ডার করতে চাই',
                            'highlights' => [
                                '১০০% অরিজিনাল প্রোডাক্ট গ্যারান্টি',
                                'সারা বাংলাদেশে হোম ডেলিভারি',
                                'পণ্য হাতে পেয়ে টাকা পরিশোধের সুবিধা',
                            ],
                        ],
                        [
                            'id' => 'blk-benefits-starter',
                            'type' => 'benefits_grid',
                            'title' => 'কেন আমাদের থেকে নিবেন?',
                            'items' => [
                                ['icon' => 'bi-patch-check-fill', 'title' => '১০০% অরিজিনাল প্রোডাক্ট', 'desc' => 'সেরা মানের নিশ্চয়তা'],
                                ['icon' => 'bi-truck', 'title' => 'দ্রুত হোম ডেলিভারি', 'desc' => 'সারা বাংলাদেশে ক্যাশ-অন-ডেলিভারি'],
                                ['icon' => 'bi-shield-check', 'title' => 'সহজ রিটার্ন সুবিধা', 'desc' => 'পণ্য দেখে রিসিভ করার সুযোগ'],
                            ],
                        ],
                        [
                            'id' => 'blk-checkout-starter',
                            'type' => 'one_step_checkout',
                            'title' => 'অর্ডার কনফার্ম করতে ফর্ম পূরণ করুন',
                            'cta_text' => 'অর্ডার কনফার্ম করুন',
                            'inside_dhaka_fee' => 60,
                            'outside_dhaka_fee' => 120,
                        ],
                    ],
                    'bundle_offers' => [
                        ['qty' => 1, 'label' => '১ পিস রেগুলার প্যাক', 'price' => 990, 'free_delivery' => false],
                        ['qty' => 2, 'label' => '২ পিস কম্বো (ফ্রি ডেলিভারি)', 'price' => 1850, 'free_delivery' => true],
                    ],
                    'is_published' => true,
                ]);
            }

            return [
                'user' => $user,
                'tenant' => $tenant->fresh(),
                'product' => $product,
                'funnel' => $funnel,
            ];
        });
    }

    /**
     * Build the full dashboard URL for a tenant's subdomain.
     */
    public function dashboardUrl(Tenant $tenant, ?Request $request = null): string
    {
        $centralDomain = ($request ? IdentifyTenant::matchCentralDomainForHost($request->getHost()) : null)
            ?? strtolower((string) config('app.central_domain', 'funnel-saas.localhost'));
        $scheme = $request ? $request->getScheme() : (parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'http');
        $port = $request?->getPort();
        $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';

        return "{$scheme}://{$tenant->subdomain}.{$centralDomain}{$portSuffix}/dashboard";
    }

    /**
     * Generate a unique, URL-safe subdomain slug for a new merchant store.
     */
    public function generateUniqueSubdomain(string $source): string
    {
        $base = Str::slug($source);

        if ($base === '' || in_array($base, $this->reservedSubdomains, true)) {
            $base = 'store-' . Str::lower(Str::random(5));
        }

        $base = Str::limit($base, 40, '');
        $candidate = $base;
        $suffix = 1;

        while (
            in_array($candidate, $this->reservedSubdomains, true)
            || Tenant::query()->where('subdomain', $candidate)->exists()
        ) {
            $candidate = "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }
}
