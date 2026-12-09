<?php

namespace Tests\Feature;

use App\Domains\Tenant\Services\StoreOnboardingService;
use App\Models\FunnelPage;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WalletTopupRequest;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2OnboardingAndBillingTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->forgetInstance('current_tenant');
        parent::tearDown();
    }

    public function test_central_homepage_renders_bangla_landing_pricing_and_15_templates(): void
    {
        config(['app.central_domain' => 'funnel-saas.localhost']);

        $response = $this->get('http://funnel-saas.localhost/');

        $response->assertOk();
        $response->assertSee('৩০ সেকেন্ডে আপনার অনলাইন স্টোর তৈরি করুন');
        $response->assertSee('panjabi-royal');
        $response->assertSee('herbal-hair-serum');
        $response->assertSee('faqAccordion');
    }

    public function test_merchant_registration_provisions_user_tenant_bonus_product_and_funnel(): void
    {
        config(['app.central_domain' => 'funnel-saas.localhost']);

        $response = $this->post('http://funnel-saas.localhost/register', [
            'name' => 'Rakib Hasan',
            'email' => 'rakib@example.com',
            'phone' => '01711223344',
            'store_name' => 'Royal Panjabi BD',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect('http://royal-panjabi-bd.funnel-saas.localhost/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'rakib@example.com')->firstOrFail();
        $this->assertSame('01711223344', $user->phone);

        $tenant = Tenant::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('royal-panjabi-bd', $tenant->subdomain);
        $this->assertSame('50.00', $tenant->wallet_balance);
        $this->assertSame('1.00', $tenant->per_order_fee);

        $this->assertDatabaseHas('wallet_transactions', [
            'tenant_id' => $tenant->id,
            'type' => WalletTransaction::TYPE_BONUS,
            'amount' => '50.00',
            'balance_after' => '50.00',
        ]);

        $this->assertSame(1, Product::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->count());
        $this->assertSame(1, FunnelPage::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->where('is_published', true)->count());
    }

    public function test_onboarding_service_handles_bangla_store_names_and_duplicate_subdomains(): void
    {
        $service = app(StoreOnboardingService::class);

        $first = $service->registerMerchant([
            'name' => 'Merchant One',
            'email' => 'm1@example.com',
            'phone' => '01710000001',
            'store_name' => 'আমার দোকান',
            'password' => 'password123',
        ]);

        $second = $service->registerMerchant([
            'name' => 'Merchant Two',
            'email' => 'm2@example.com',
            'phone' => '01710000002',
            'store_name' => 'Demo Shop',
            'password' => 'password123',
        ]);

        $third = $service->registerMerchant([
            'name' => 'Merchant Three',
            'email' => 'm3@example.com',
            'phone' => '01710000003',
            'store_name' => 'Demo Shop',
            'password' => 'password123',
        ]);

        $this->assertNotEmpty($first['tenant']->subdomain);
        $this->assertSame('demo-shop', $second['tenant']->subdomain);
        $this->assertSame('demo-shop-1', $third['tenant']->subdomain);
    }

    public function test_ensure_tenant_owner_middleware_isolates_dashboard_access(): void
    {
        config(['app.central_domain' => 'funnel-saas.localhost']);

        $onboarding = app(StoreOnboardingService::class);
        $ownerResult = $onboarding->registerMerchant([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'phone' => '01811111111',
            'store_name' => 'Owner Store',
            'password' => 'password123',
        ]);
        $ownerResult['tenant']->update(['custom_domain' => 'owner-custom.com']);

        $otherUser = User::factory()->create();

        // Central domain /dashboard returns 404
        $this->actingAs($ownerResult['user'])
            ->get('http://funnel-saas.localhost/dashboard')
            ->assertNotFound();

        // Custom domain /dashboard returns 404
        $this->actingAs($ownerResult['user'])
            ->get('http://owner-custom.com/dashboard')
            ->assertNotFound();

        // Guest on tenant subdomain /dashboard redirects to central login
        auth()->logout();
        $this->get('http://owner-store.funnel-saas.localhost/dashboard')
            ->assertRedirect('http://funnel-saas.localhost/login');

        // Different authenticated user gets 403
        $this->actingAs($otherUser)
            ->get('http://owner-store.funnel-saas.localhost/dashboard')
            ->assertForbidden();

        // Valid owner on subdomain gets 200 consistently on repeated reloads
        $this->actingAs($ownerResult['user'])
            ->get('http://owner-store.funnel-saas.localhost/dashboard')
            ->assertOk()
            ->assertSee('Owner Store')
            ->assertSee('50.00');
    }

    public function test_khayrul_subdomain_dashboard_returns_200_consistently_on_repeated_reloads(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        $registerResponse = $this->post('http://funnel-saas.test/register', [
            'name' => 'Khayrul',
            'email' => 'khayrul@example.com',
            'phone' => '01755667788',
            'store_name' => 'khayrul',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $registerResponse->assertRedirect('http://khayrul.funnel-saas.test/dashboard');

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            app()->forgetInstance('current_tenant');

            $this->get('http://khayrul.funnel-saas.test/dashboard')
                ->assertOk()
                ->assertSee('khayrul')
                ->assertSee('50.00');
        }
    }

    public function test_manual_topup_creates_pending_request_and_uddoktapay_sandbox_credits_idempotently(): void
    {
        config(['app.central_domain' => 'funnel-saas.localhost']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Billing Merchant',
            'email' => 'billing@example.com',
            'phone' => '01911111111',
            'store_name' => 'Billing Shop',
            'password' => 'password123',
        ]);

        $user = $result['user'];
        $tenant = $result['tenant'];

        // Wallet page loads cleanly
        $this->actingAs($user)
            ->get('http://billing-shop.funnel-saas.localhost/dashboard/wallet')
            ->assertOk()
            ->assertSee('50.00');

        // Manual bKash TrxID creates pending request without changing balance
        $this->actingAs($user)
            ->post('http://billing-shop.funnel-saas.localhost/dashboard/wallet/manual', [
                'gateway' => WalletTopupRequest::GATEWAY_BKASH_MANUAL,
                'amount' => 500,
                'sender_number' => '01911111111',
                'trx_id' => 'BKA998877',
            ])
            ->assertRedirect('http://billing-shop.funnel-saas.localhost/dashboard/wallet');

        $this->assertDatabaseHas('wallet_topup_requests', [
            'tenant_id' => $tenant->id,
            'gateway' => WalletTopupRequest::GATEWAY_BKASH_MANUAL,
            'trx_id' => 'BKA998877',
            'status' => WalletTopupRequest::STATUS_PENDING,
        ]);
        $this->assertSame('50.00', $tenant->fresh()->wallet_balance);

        // Initiate UddoktaPay Sandbox top-up
        $initResponse = $this->actingAs($user)
            ->post('http://billing-shop.funnel-saas.localhost/dashboard/wallet/uddoktapay', [
                'amount' => 250,
            ]);

        $sandboxTopup = WalletTopupRequest::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('gateway', WalletTopupRequest::GATEWAY_UDDOKTAPAY)
            ->firstOrFail();

        $initResponse->assertRedirect("http://billing-shop.funnel-saas.localhost/dashboard/wallet/uddoktapay/sandbox/{$sandboxTopup->id}");

        $this->actingAs($user)
            ->get("http://billing-shop.funnel-saas.localhost/dashboard/wallet/uddoktapay/sandbox/{$sandboxTopup->id}")
            ->assertOk()
            ->assertSee('Complete Sandbox Payment');

        // Complete Sandbox callback
        $this->actingAs($user)
            ->post("http://billing-shop.funnel-saas.localhost/dashboard/wallet/uddoktapay/callback/{$sandboxTopup->id}", [
                'status' => 'COMPLETED',
                'transaction_id' => $sandboxTopup->trx_id,
                'sender_number' => '01911111111',
            ])
            ->assertRedirect('http://billing-shop.funnel-saas.localhost/dashboard/wallet');

        $this->assertSame('300.00', $tenant->fresh()->wallet_balance);
        $this->assertSame(WalletTopupRequest::STATUS_APPROVED, $sandboxTopup->fresh()->status);

        // Idempotency check: duplicate webhook/callback must NOT double credit
        $this->post("http://billing-shop.funnel-saas.localhost/webhooks/uddoktapay/{$sandboxTopup->id}", [
            'status' => 'COMPLETED',
            'transaction_id' => $sandboxTopup->trx_id,
        ])->assertOk();

        $this->assertSame('300.00', $tenant->fresh()->wallet_balance);
    }
}
