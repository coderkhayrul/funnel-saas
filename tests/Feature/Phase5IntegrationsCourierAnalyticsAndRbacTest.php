<?php

namespace Tests\Feature;

use App\Domains\Courier\Services\FraudCheckService;
use App\Domains\Order\Events\OrderCreated;
use App\Domains\Order\Services\OrderService;
use App\Domains\Order\Services\ProfitAnalyticsService;
use App\Domains\Tenant\Services\StoreOnboardingService;
use App\Domains\Tracking\Jobs\SendGa4MeasurementJob;
use App\Domains\Tracking\Jobs\SendMetaCapiPurchaseJob;
use App\Domains\Tracking\Jobs\SendOrderNotificationJob;
use App\Domains\Tracking\Jobs\SendTikTokEventsJob;
use App\Domains\Tracking\Listeners\DispatchOrderTrackingAndNotifications;
use App\Domains\Tracking\Services\SmsGatewayService;
use App\Models\Order;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Events\CallQueuedListener;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class Phase5IntegrationsCourierAnalyticsAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->forgetInstance('current_tenant');
        parent::tearDown();
    }

    public function test_integrations_settings_encrypts_configs_and_injects_storefront_pixels(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Integrations Owner',
            'email' => 'int@example.com',
            'phone' => '01744556677',
            'store_name' => 'Pixel Store',
            'password' => 'password123',
        ]);

        $user = $result['user'];
        $tenant = $result['tenant'];
        $funnel = $result['funnel'];
        $host = "http://{$tenant->subdomain}.funnel-saas.test";

        // Save Courier Config
        $this->actingAs($user)
            ->put("{$host}/dashboard/settings/integrations/couriers", [
                'sandbox_mode' => '1',
                'default_courier' => 'steadfast',
                'steadfast_api_key' => 'sf-api-123',
                'steadfast_secret_key' => 'sf-sec-456',
            ])
            ->assertRedirect("{$host}/dashboard/settings/integrations?tab=couriers");

        // Save Tracking Config
        $this->actingAs($user)
            ->put("{$host}/dashboard/settings/integrations/tracking", [
                'meta_pixel_id' => '9988776655',
                'meta_capi_token' => 'meta-secret-capi-token',
                'tiktok_pixel_id' => 'TTPIX99',
                'ga4_measurement_id' => 'G-TEST1234',
            ])
            ->assertRedirect("{$host}/dashboard/settings/integrations?tab=tracking");

        // Save SMS Config
        $this->actingAs($user)
            ->put("{$host}/dashboard/settings/integrations/sms", [
                'provider' => 'sandbox',
                'auto_confirm_sms' => '1',
                'auto_confirm_whatsapp' => '1',
            ])
            ->assertRedirect("{$host}/dashboard/settings/integrations?tab=sms");

        // Verify DB raw values are encrypted
        $raw = DB::table('tenants')->where('id', $tenant->id)->first();
        $this->assertStringNotContainsString('sf-sec-456', $raw->courier_config);
        $this->assertStringNotContainsString('meta-secret-capi-token', $raw->tracking_config);

        // Verify storefront injects Meta, TikTok, GA4 pixels
        app()->forgetInstance('current_tenant');
        $this->get("{$host}/{$funnel->slug}")
            ->assertOk()
            ->assertSee('9988776655')
            ->assertSee('TTPIX99')
            ->assertSee('G-TEST1234');
    }

    public function test_mock_courier_booking_and_fraud_check_score_caching(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Courier Merchant',
            'email' => 'courier@example.com',
            'phone' => '01844556677',
            'store_name' => 'Courier Store',
            'password' => 'password123',
        ]);

        $user = $result['user'];
        $tenant = $result['tenant'];
        $funnel = $result['funnel'];
        $host = "http://{$tenant->subdomain}.funnel-saas.test";

        app()->instance('current_tenant', $tenant);
        $order = app(OrderService::class)->placeOrder($tenant, [
            'funnel_page_id' => $funnel->id,
            'customer_name' => 'Kamal Hossain',
            'customer_phone' => '01712345678',
            'customer_address' => 'Uttara, Dhaka',
            'delivery_zone' => 'inside_dhaka',
        ], 'sess-courier');

        // 1-Click Send to Courier via MockCourierAdapter (sandbox mode default)
        $this->actingAs($user)
            ->post("{$host}/dashboard/orders/{$order->id}/courier", [
                'courier' => 'steadfast',
            ])
            ->assertRedirect();

        $freshOrder = $order->fresh();
        $this->assertSame('steadfast', $freshOrder->courier_name);
        $this->assertStringStartsWith('SF-MOCK-', (string) $freshOrder->consignment_id);
        $this->assertSame(Order::STATUS_SHIPPED, $freshOrder->order_status);

        // FraudCheckService caches phone score in Redis for 6h
        $score = app(FraudCheckService::class)->checkPhoneScore($tenant, '01712345678');
        $this->assertArrayHasKey('delivery_success_rate', $score);
        $this->assertIsArray(Cache::get('fraud_score_01712345678'));
    }

    public function test_order_created_queues_tracking_and_notification_jobs_and_meta_capi_hashes_pii(): void
    {
        Queue::fake();
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Tracking Merchant',
            'email' => 'track@example.com',
            'phone' => '01944556677',
            'store_name' => 'Track Store',
            'password' => 'password123',
        ]);

        $tenant = $result['tenant'];
        $funnel = $result['funnel'];
        $tenant->update([
            'tracking_config' => [
                'meta_pixel_id' => '11223344',
                'meta_capi_token' => 'capi-token-xyz',
                'tiktok_pixel_id' => 'tt-123',
                'tiktok_access_token' => 'tt-token',
                'ga4_measurement_id' => 'G-12345',
                'ga4_api_secret' => 'ga-secret',
            ],
        ]);

        app()->instance('current_tenant', $tenant);
        $order = app(OrderService::class)->placeOrder($tenant, [
            'funnel_page_id' => $funnel->id,
            'customer_name' => 'Hasan Ali',
            'customer_phone' => '01788990011',
            'customer_address' => 'Dhanmondi',
            'delivery_zone' => 'inside_dhaka',
        ], 'sess-track');

        Queue::assertPushed(CallQueuedListener::class, function (CallQueuedListener $job): bool {
            return $job->class === DispatchOrderTrackingAndNotifications::class;
        });

        (new DispatchOrderTrackingAndNotifications())->handle(new OrderCreated($order, 'uuid-evt-123'));

        Queue::assertPushed(SendMetaCapiPurchaseJob::class);
        Queue::assertPushed(SendTikTokEventsJob::class);
        Queue::assertPushed(SendGa4MeasurementJob::class);
        Queue::assertPushed(SendOrderNotificationJob::class);

        // Verify Meta CAPI job hashes phone/name and sends event_id
        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['events_received' => 1], 200),
        ]);

        (new SendMetaCapiPurchaseJob($order->id, 'uuid-evt-123'))->handle();

        Http::assertSent(function ($request): bool {
            $body = $request->data();
            $event = $body['data'][0] ?? [];

            return ($event['event_id'] ?? '') === 'uuid-evt-123'
                && ($event['user_data']['ph'][0] ?? '') === hash('sha256', '8801788990011')
                && ($event['user_data']['fn'][0] ?? '') === hash('sha256', 'hasan');
        });
    }

    public function test_profit_analytics_service_computes_net_profit_and_roas(): void
    {
        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Profit Merchant',
            'email' => 'profit@example.com',
            'phone' => '01644556677',
            'store_name' => 'Profit Store',
            'password' => 'password123',
        ]);

        $tenant = $result['tenant'];
        $product = $result['product']; // purchase_price = 550, selling_price = 990
        $funnel = $result['funnel'];   // bundle 0 = 1pc @ 990, inside_dhaka = 60 => total 1050

        app()->instance('current_tenant', $tenant);

        // Order 1: Normal delivered order (Revenue 1050, COGS 550, Delivery 60)
        $order1 = app(OrderService::class)->placeOrder($tenant, [
            'funnel_page_id' => $funnel->id,
            'product_id' => $product->id,
            'bundle_index' => 0,
            'customer_name' => 'Buyer 1',
            'customer_phone' => '01700000011',
            'customer_address' => 'Dhaka',
            'delivery_zone' => 'inside_dhaka',
        ], 's1');
        $order1->update(['order_status' => Order::STATUS_DELIVERED]);

        // Order 2: Returned order (excluded from revenue, delivery_charge 60 counted as returnLoss)
        $order2 = app(OrderService::class)->placeOrder($tenant, [
            'funnel_page_id' => $funnel->id,
            'product_id' => $product->id,
            'bundle_index' => 0,
            'customer_name' => 'Buyer 2',
            'customer_phone' => '01700000012',
            'customer_address' => 'Dhaka',
            'delivery_zone' => 'inside_dhaka',
        ], 's2');
        $order2->update(['order_status' => Order::STATUS_RETURNED]);

        $analytics = app(ProfitAnalyticsService::class);

        // Log $2.00 @ ৳120 = ৳240.00 Ad Spend
        $analytics->logAdSpend($tenant, [
            'spend_date' => now()->toDateString(),
            'platform' => 'meta',
            'usd_amount' => 2.00,
            'exchange_rate' => 120.00,
        ]);

        $metrics = $analytics->getMetrics($tenant, 'today');

        // Gross Revenue = 1050, COGS = 550, Delivery = 60, Return Loss = 60, Ad Spend = 240
        // Net Profit = 1050 - 550 - 60 - 60 - 240 = 140.00
        // ROAS = 1050 / 240 = 4.38
        $this->assertSame(1050.0, $metrics['grossRevenue']);
        $this->assertSame(550.0, $metrics['cogs']);
        $this->assertSame(60.0, $metrics['deliveryCharges']);
        $this->assertSame(60.0, $metrics['returnLoss']);
        $this->assertSame(240.0, $metrics['adSpendBdt']);
        $this->assertSame(140.0, $metrics['netProfit']);
        $this->assertSame(4.38, $metrics['roas']);
    }

    public function test_staff_rbac_restricts_unauthorized_routes_and_allows_permitted_sections(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Store Owner',
            'email' => 'owner-rbac@example.com',
            'phone' => '01544556677',
            'store_name' => 'RBAC Store',
            'password' => 'password123',
        ]);

        $owner = $result['user'];
        $tenant = $result['tenant'];
        $host = "http://{$tenant->subdomain}.funnel-saas.test";

        // Owner invites an Order Moderator with ONLY manage_orders & manage_leads
        $this->actingAs($owner)
            ->post("{$host}/dashboard/staff", [
                'name' => 'Order Moderator',
                'email' => 'mod@example.com',
                'phone' => '01544556688',
                'password' => 'moderator123',
                'role' => TenantStaff::ROLE_MODERATOR,
                'permissions' => ['manage_orders', 'manage_leads'],
            ])
            ->assertRedirect();

        $moderator = User::where('email', 'mod@example.com')->firstOrFail();

        // Moderator CAN access /dashboard, /dashboard/orders, and /dashboard/leads
        $this->actingAs($moderator)->get("{$host}/dashboard")->assertOk();
        $this->actingAs($moderator)->get("{$host}/dashboard/orders")->assertOk();
        $this->actingAs($moderator)->get("{$host}/dashboard/leads")->assertOk();

        // Moderator CANNOT access /dashboard/analytics, /dashboard/wallet, /dashboard/staff, or /dashboard/settings/integrations
        $this->actingAs($moderator)->get("{$host}/dashboard/analytics")->assertForbidden();
        $this->actingAs($moderator)->get("{$host}/dashboard/wallet")->assertForbidden();
        $this->actingAs($moderator)->get("{$host}/dashboard/staff")->assertForbidden();
        $this->actingAs($moderator)->get("{$host}/dashboard/settings/integrations")->assertForbidden();
    }

    public function test_tracking_jobs_and_sms_handle_external_http_failures_gracefully(): void
    {
        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Resilient Owner',
            'email' => 'resilient@example.com',
            'phone' => '01744559988',
            'store_name' => 'Resilient Store',
            'password' => 'password123',
        ]);

        $tenant = $result['tenant'];
        $tenant->update([
            'tracking_config' => [
                'meta_pixel_id' => '111222333',
                'meta_capi_token' => 'meta-token',
                'tiktok_pixel_id' => 'TT999',
                'tiktok_access_token' => 'tt-token',
                'ga4_measurement_id' => 'G-123456',
                'ga4_api_secret' => 'ga-secret',
            ],
            'sms_config' => [
                'provider' => 'bulksmsbd',
                'api_key' => 'sms-key',
                'sender_id' => '88096',
                'auto_confirm_sms' => true,
            ],
        ]);

        app()->instance('current_tenant', $tenant);

        $order = app(OrderService::class)->placeOrder($tenant, [
            'funnel_page_id' => $result['funnel']->id,
            'product_id' => $result['product']->id,
            'bundle_index' => 0,
            'customer_name' => 'Resilient Buyer',
            'customer_phone' => '01711009988',
            'customer_address' => 'Dhaka',
            'delivery_zone' => 'inside_dhaka',
        ], 'sess-resilient');

        Http::fake(function () {
            throw new \RuntimeException('Simulated network timeout');
        });

        (new SendMetaCapiPurchaseJob($order->id, 'evt-1'))->handle();
        (new SendTikTokEventsJob($order->id, 'evt-2'))->handle();
        (new SendGa4MeasurementJob($order->id, 'evt-3'))->handle();
        app(SmsGatewayService::class)->sendOrderConfirmation($tenant->fresh(), $order);

        $this->assertTrue(true);
    }
}
