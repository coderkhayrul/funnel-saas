<?php

namespace Tests\Feature;

use App\Domains\Order\Events\OrderCreated;
use App\Domains\Order\Services\OrderService;
use App\Domains\Tenant\Services\StoreOnboardingService;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WalletTopupRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->forgetInstance('current_tenant');
        parent::tearDown();
    }

    public function test_http_responses_include_security_headers(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        $response = $this->get('http://funnel-saas.test/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_checkout_rate_limiter_blocks_after_five_rapid_submissions(): void
    {
        Event::fake([OrderCreated::class]);
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Rate Limit Merchant',
            'email' => 'rate@example.com',
            'phone' => '01722334455',
            'store_name' => 'Rate Shop',
            'password' => 'password123',
        ]);

        $host = "http://{$result['tenant']->subdomain}.funnel-saas.test";

        $payload = [
            'funnel_page_id' => $result['funnel']->id,
            'product_id' => $result['product']->id,
            'bundle_index' => 0,
            'customer_name' => 'Bot Buyer',
            'customer_phone' => '01799001122',
            'customer_address' => 'Dhaka',
            'delivery_zone' => 'inside_dhaka',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post("{$host}/checkout", $payload)->assertRedirect();
        }

        // 6th attempt within the same minute must return 429 Too Many Requests
        $this->post("{$host}/checkout", $payload)->assertStatus(429);
    }

    public function test_tenant_a_cannot_view_or_edit_tenant_b_orders_or_products_idor_blocked(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $merchantA = $onboarding->registerMerchant([
            'name' => 'Merchant A',
            'email' => 'merchant-a@example.com',
            'phone' => '01711111110',
            'store_name' => 'Alpha Store',
            'password' => 'password123',
        ]);
        $merchantB = $onboarding->registerMerchant([
            'name' => 'Merchant B',
            'email' => 'merchant-b@example.com',
            'phone' => '01822222220',
            'store_name' => 'Beta Store',
            'password' => 'password123',
        ]);

        app()->instance('current_tenant', $merchantB['tenant']);
        $orderB = app(OrderService::class)->placeOrder($merchantB['tenant'], [
            'funnel_page_id' => $merchantB['funnel']->id,
            'product_id' => $merchantB['product']->id,
            'bundle_index' => 0,
            'customer_name' => 'Beta Customer',
            'customer_phone' => '01911223344',
            'customer_address' => 'Sylhet',
            'delivery_zone' => 'outside_dhaka',
        ], 'beta-session');

        $productB = $merchantB['product'];

        // Attempting to access Tenant B's product/order on Tenant A's subdomain is blocked (404 from scope)
        $hostA = "http://{$merchantA['tenant']->subdomain}.funnel-saas.test";
        $this->actingAs($merchantA['user'])
            ->get("{$hostA}/dashboard/products/{$productB->id}/edit")
            ->assertNotFound();

        $this->actingAs($merchantA['user'])
            ->patch("{$hostA}/dashboard/orders/{$orderB->id}/status", [
                'order_status' => Order::STATUS_CONFIRMED,
            ])
            ->assertNotFound();

        // Direct Policy check even with model instances in hand rejects cross-tenant access
        app()->instance('current_tenant', $merchantA['tenant']);
        $this->assertFalse(Gate::forUser($merchantA['user'])->allows('view', $orderB));
        $this->assertFalse(Gate::forUser($merchantA['user'])->allows('update', $orderB));
        $this->assertFalse(Gate::forUser($merchantA['user'])->allows('view', $productB));
        $this->assertFalse(Gate::forUser($merchantA['user'])->allows('update', $productB));
        $this->assertFalse(Gate::forUser($merchantA['user'])->allows('delete', $productB));

        // Tenant B's owner on Tenant B's context IS authorized
        app()->instance('current_tenant', $merchantB['tenant']);
        $this->assertTrue(Gate::forUser($merchantB['user'])->allows('update', $orderB));
        $this->assertTrue(Gate::forUser($merchantB['user'])->allows('update', $productB));
    }

    public function test_tenant_and_user_json_serialization_hides_sensitive_attributes(): void
    {
        $user = User::factory()->create([
            'password' => 'super-secret-password',
        ]);

        $tenant = Tenant::forceCreate([
            'user_id' => $user->id,
            'store_name' => 'Secret Store',
            'subdomain' => 'secret-store',
            'wallet_balance' => 100.00,
            'courier_config' => ['steadfast' => ['api_key' => 'sf-key', 'secret_key' => 'sf-secret']],
            'tracking_config' => ['meta_capi_token' => 'meta-secret-token'],
            'sms_config' => ['api_key' => 'sms-secret-key'],
            'is_active' => true,
        ]);

        $tenantArray = $tenant->toArray();
        $tenantJson = $tenant->toJson();

        $this->assertArrayNotHasKey('courier_config', $tenantArray);
        $this->assertArrayNotHasKey('tracking_config', $tenantArray);
        $this->assertArrayNotHasKey('sms_config', $tenantArray);
        $this->assertStringNotContainsString('sf-secret', $tenantJson);
        $this->assertStringNotContainsString('meta-secret-token', $tenantJson);
        $this->assertStringNotContainsString('sms-secret-key', $tenantJson);

        $userArray = $user->toArray();
        $this->assertArrayNotHasKey('password', $userArray);
        $this->assertArrayNotHasKey('remember_token', $userArray);
    }

    public function test_mass_assignment_protection_and_host_injection_and_webhook_signature_guards(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        // 1. User mass assignment ignores is_super_admin
        $user = User::create([
            'name' => 'Normal User',
            'email' => 'normal@example.com',
            'phone' => '01755667788',
            'password' => 'password123',
            'is_super_admin' => true,
        ]);
        $this->assertFalse((bool) $user->fresh()->is_super_admin);

        // 2. Tenant mass assignment ignores wallet_balance
        $tenant = Tenant::create([
            'user_id' => $user->id,
            'store_name' => 'Guarded Shop',
            'subdomain' => 'guarded-shop',
            'wallet_balance' => 99999.00,
            'is_active' => true,
        ]);
        $this->assertSame('0.00', (string) $tenant->fresh()->wallet_balance);

        // 3. Invalid Host Header rejected cleanly via HTTP and middleware
        $this->get('http://evil_host.funnel-saas.test/')
            ->assertStatus(400);

        $badHostRequest = \Illuminate\Http\Request::create('/', 'GET');
        $badHostRequest->headers->set('host', 'evil<script>.funnel-saas.test');
        try {
            app(\App\Domains\Tenant\Middleware\IdentifyTenant::class)->handle(
                $badHostRequest,
                fn () => response('ok')
            );
            $this->fail('Expected 400 HttpException for invalid Host header.');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            $this->assertSame(400, $e->getStatusCode());
        }

        // 4. UddoktaPay webhook rejects unauthenticated signatures when API key is configured
        config([
            'services.uddoktapay.sandbox' => false,
            'services.uddoktapay.api_key' => 'live-secret-key-123',
        ]);

        $topup = WalletTopupRequest::withoutGlobalScope('tenant')->forceCreate([
            'tenant_id' => $tenant->id,
            'gateway' => WalletTopupRequest::GATEWAY_UDDOKTAPAY,
            'amount' => 500.00,
            'trx_id' => 'UDD-SEC-1',
            'status' => WalletTopupRequest::STATUS_PENDING,
        ]);

        $this->postJson("http://guarded-shop.funnel-saas.test/webhooks/uddoktapay/{$topup->id}", [
            'status' => 'COMPLETED',
            'invoice_id' => 'inv-fake',
        ])->assertStatus(401);

        $this->assertSame('0.00', (string) $tenant->fresh()->wallet_balance);
    }
}
