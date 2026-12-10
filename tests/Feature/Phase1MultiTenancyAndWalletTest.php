<?php

namespace Tests\Feature;

use App\Domains\Wallet\Exceptions\InsufficientWalletBalanceException;
use App\Domains\Wallet\Services\WalletService;
use App\Models\FunnelPage;
use App\Models\IncompleteLead;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class Phase1MultiTenancyAndWalletTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->forgetInstance('current_tenant');
        parent::tearDown();
    }

    public function test_paginator_uses_bootstrap_five(): void
    {
        $this->assertSame('pagination::bootstrap-5', Paginator::$defaultView);
    }

    public function test_layouts_render_cleanly_and_storefront_has_no_livewire(): void
    {
        $appHtml = View::make('layouts.app')->render();
        $dashboardHtml = View::make('layouts.dashboard')->render();
        $storefrontHtml = View::make('layouts.storefront')->render();

        $this->assertStringContainsString('FunnelSaaS', $appHtml);
        $this->assertStringContainsString('data-livewire="true"', $dashboardHtml);
        $this->assertStringNotContainsString('livewire', strtolower($storefrontHtml));
        $this->assertStringContainsString('getXsrfToken', $storefrontHtml);
    }

    public function test_identify_tenant_middleware_resolves_subdomain_custom_domain_and_central_domain(): void
    {
        config(['app.central_domain' => 'funnel-saas.localhost']);

        $user = User::factory()->create();
        $tenant = Tenant::forceCreate([
            'user_id' => $user->id,
            'store_name' => 'Demo Shop',
            'subdomain' => 'demo1',
            'custom_domain' => 'shop.example.com',
            'wallet_balance' => 100.00,
            'per_order_fee' => 1.00,
            'is_active' => true,
        ]);

        // Central domains (including www. prefixes) return 200 without binding current_tenant
        foreach ([
            'http://funnel-saas.localhost/',
            'http://www.funnel-saas.localhost/',
            'http://funnel-saas.test/',
            'http://www.funnel-saas.test/',
        ] as $centralUrl) {
            $this->get($centralUrl)->assertOk();
            $this->assertFalse(app()->bound('current_tenant'));
        }

        // Subdomain on .localhost resolves tenant and caches attributes array under tenant_host_{host}
        $this->get('http://demo1.funnel-saas.localhost/')
            ->assertOk();
        $this->assertTrue(app()->bound('current_tenant'));
        $this->assertSame($tenant->id, app('current_tenant')->id);
        $this->assertIsArray(Cache::get('tenant_host_demo1.funnel-saas.localhost'));

        app()->forgetInstance('current_tenant');

        // Subdomain on .test also resolves tenant and caches attributes array under tenant_host_{host}
        $this->get('http://demo1.funnel-saas.test/')
            ->assertOk();
        $this->assertTrue(app()->bound('current_tenant'));
        $this->assertSame($tenant->id, app('current_tenant')->id);
        $this->assertIsArray(Cache::get('tenant_host_demo1.funnel-saas.test'));

        app()->forgetInstance('current_tenant');

        // Custom domain resolves tenant
        $this->get('http://shop.example.com/')
            ->assertOk();
        $this->assertTrue(app()->bound('current_tenant'));
        $this->assertSame($tenant->id, app('current_tenant')->id);

        app()->forgetInstance('current_tenant');

        // Unknown subdomain returns 404 and does NOT cache null
        $this->get('http://unknown-store.funnel-saas.localhost/')
            ->assertNotFound();
        $this->assertNull(Cache::get('tenant_host_unknown-store.funnel-saas.localhost'));
    }

    public function test_belongs_to_tenant_scopes_queries_and_auto_assigns_tenant_id(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $tenant1 = Tenant::create([
            'user_id' => $user1->id,
            'store_name' => 'Store One',
            'subdomain' => 'store1',
        ]);

        $tenant2 = Tenant::create([
            'user_id' => $user2->id,
            'store_name' => 'Store Two',
            'subdomain' => 'store2',
        ]);

        app()->instance('current_tenant', $tenant1);
        $product1 = Product::create([
            'name' => 'Panjabi Royal',
            'sku' => 'PNJ-01',
            'purchase_price' => 800,
            'selling_price' => 1490,
            'stock_quantity' => 25,
            'weight_grams' => 350,
        ]);

        $funnel1 = FunnelPage::create([
            'product_id' => $product1->id,
            'title' => 'Panjabi Offer',
            'slug' => 'panjabi-offer',
            'blocks' => [['type' => 'hero', 'heading' => 'Royal Panjabi']],
            'bundle_offers' => [['qty' => 1, 'price' => 1490]],
            'is_published' => true,
        ]);

        IncompleteLead::create([
            'funnel_page_id' => $funnel1->id,
            'session_id' => 'sess-123',
            'customer_name' => 'Rahim',
            'customer_phone' => '01700000001',
        ]);

        app()->instance('current_tenant', $tenant2);
        $product2 = Product::create([
            'name' => 'Attar Combo',
            'sku' => 'ATR-01',
            'purchase_price' => 300,
            'selling_price' => 650,
            'stock_quantity' => 50,
            'weight_grams' => 150,
        ]);

        // Scoped to tenant 2
        $this->assertSame(1, Product::count());
        $this->assertSame($product2->id, Product::first()->id);
        $this->assertSame(0, FunnelPage::count());
        $this->assertSame(0, IncompleteLead::count());

        // Scoped to tenant 1
        app()->instance('current_tenant', $tenant1);
        $this->assertSame(1, Product::count());
        $this->assertSame($product1->id, Product::first()->id);

        // Global bypass for Super Admin
        $this->assertSame(2, Product::withoutGlobalScope('tenant')->count());
    }

    public function test_tenant_encrypted_casts_encrypt_in_database_and_decrypt_on_model(): void
    {
        $user = User::factory()->create();
        $tenant = Tenant::forceCreate([
            'user_id' => $user->id,
            'store_name' => 'Encrypted Store',
            'subdomain' => 'encstore',
            'tracking_config' => ['meta_pixel_id' => '123456', 'meta_capi_token' => 'secret-token'],
            'courier_config' => ['steadfast' => ['api_key' => 'sf-key', 'secret_key' => 'sf-secret']],
        ]);

        $rawRow = DB::table('tenants')->where('id', $tenant->id)->first();
        $this->assertStringNotContainsString('secret-token', $rawRow->tracking_config);
        $this->assertStringNotContainsString('sf-secret', $rawRow->courier_config);

        $freshTenant = Tenant::findOrFail($tenant->id);
        $this->assertSame('secret-token', $freshTenant->tracking_config['meta_capi_token']);
        $this->assertSame('sf-secret', $freshTenant->courier_config['steadfast']['secret_key']);
    }

    public function test_wallet_service_credits_debits_and_enforces_sufficient_balance(): void
    {
        $user = User::factory()->create();
        $tenant = Tenant::forceCreate([
            'user_id' => $user->id,
            'store_name' => 'Wallet Store',
            'subdomain' => 'walletstore',
            'wallet_balance' => 0,
            'per_order_fee' => 2.50,
        ]);

        $walletService = app(WalletService::class);

        $creditTx = $walletService->credit($tenant, 50.00, 'Signup bonus', WalletTransaction::TYPE_BONUS);
        $this->assertSame('50.00', $creditTx->balance_after);
        $this->assertSame('50.00', $tenant->fresh()->wallet_balance);

        app()->instance('current_tenant', $tenant);
        $order = Order::create([
            'invoice_no' => 'INV-1001',
            'customer_name' => 'Karim',
            'customer_phone' => '01800000001',
            'customer_address' => 'Dhaka',
            'delivery_zone' => 'inside_dhaka',
            'subtotal' => 1000,
            'delivery_charge' => 60,
            'total_amount' => 1060,
        ]);

        $feeTx = $walletService->deductOrderFee($tenant, $order);
        $this->assertNotNull($feeTx);
        $this->assertSame('2.50', $feeTx->amount);
        $this->assertSame('47.50', $feeTx->balance_after);
        $this->assertSame('47.50', $tenant->fresh()->wallet_balance);

        $this->expectException(InsufficientWalletBalanceException::class);
        $walletService->debit($tenant, 100.00, 'Overdraw attempt');
    }
}
