<?php

namespace Tests\Feature;

use App\Domains\Order\Events\OrderCreated;
use App\Domains\Tenant\Services\StoreOnboardingService;
use App\Models\IncompleteLead;
use App\Models\Order;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class Phase4StorefrontCheckoutAndOrdersTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->forgetInstance('current_tenant');
        parent::tearDown();
    }

    public function test_storefront_caches_html_in_redis_and_shows_unavailable_when_suspended_or_low_balance(): void
    {
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Storefront Owner',
            'email' => 'sf@example.com',
            'phone' => '01733445566',
            'store_name' => 'Speed Shop',
            'password' => 'password123',
        ]);

        $tenant = $result['tenant'];
        $funnel = $result['funnel'];
        $host = "http://{$tenant->subdomain}.funnel-saas.test";
        $cacheKey = "rendered_funnel_{$tenant->id}_{$funnel->slug}";

        // Public funnel renders cleanly without Livewire and populates Redis cache
        $response = $this->get("{$host}/{$funnel->slug}");
        $response->assertOk();
        $response->assertSee($funnel->title);
        $this->assertStringNotContainsString('livewire', strtolower($response->getContent()));
        $this->assertNotNull(Cache::get($cacheKey));

        // Second request serves from cache cleanly with valid CSRF token replacement
        $secondResponse = $this->get("{$host}/{$funnel->slug}");
        $secondResponse->assertOk();
        $this->assertStringNotContainsString('__CSRF_TOKEN__', $secondResponse->getContent());

        // Root "/" renders latest published funnel on tenant domain
        $this->get("{$host}/")->assertOk()->assertSee($funnel->title);

        // Suspended store returns 503 store-unavailable
        $tenant->update(['is_active' => false]);
        app()->forgetInstance('current_tenant');
        $this->get("{$host}/{$funnel->slug}")
            ->assertStatus(503)
            ->assertSee('সাময়িকভাবে বন্ধ রয়েছে');

        // Low wallet balance returns 503 store-unavailable
        $tenant->forceFill(['is_active' => true, 'wallet_balance' => 0.50])->save();
        app()->forgetInstance('current_tenant');
        $this->get("{$host}/{$funnel->slug}")
            ->assertStatus(503)
            ->assertSee('সাময়িকভাবে বন্ধ রয়েছে');
    }

    public function test_incomplete_lead_capture_checkout_stock_wallet_and_conversion_flow(): void
    {
        Event::fake([OrderCreated::class]);
        config(['app.central_domain' => 'funnel-saas.test']);

        $onboarding = app(StoreOnboardingService::class);
        $result = $onboarding->registerMerchant([
            'name' => 'Checkout Merchant',
            'email' => 'checkout@example.com',
            'phone' => '01833445566',
            'store_name' => 'Checkout Mart',
            'password' => 'password123',
        ]);

        $user = $result['user'];
        $tenant = $result['tenant'];
        $product = $result['product']; // stock = 50, starter bundles: idx 0 = 1pc ৳990, idx 1 = 2pc ৳1850 free delivery
        $funnel = $result['funnel'];
        $host = "http://{$tenant->subdomain}.funnel-saas.test";

        $initialStock = $product->stock_quantity;

        // 1. Capture abandoned lead via AJAX endpoint
        $this->postJson("{$host}/capture-lead", [
            'funnel_page_id' => $funnel->id,
            'name' => 'Karim Uddin',
            'phone' => '01799887766',
            'address' => 'Mirpur 10, Dhaka',
            'cart' => ['bundle_index' => 1, 'total' => 1850],
        ])->assertOk()->assertJsonPath('status', 'ok');

        $this->assertDatabaseHas('incomplete_leads', [
            'tenant_id' => $tenant->id,
            'customer_phone' => '01799887766',
            'status' => IncompleteLead::STATUS_ABANDONED,
        ]);

        // 2. Place live order via checkout
        $checkoutResponse = $this->post("{$host}/checkout", [
            'funnel_page_id' => $funnel->id,
            'product_id' => $product->id,
            'bundle_index' => 1,
            'customer_name' => 'Karim Uddin',
            'customer_phone' => '01799887766',
            'customer_address' => 'Mirpur 10, Dhaka',
            'delivery_zone' => 'inside_dhaka',
            'selected_size' => 'L',
        ]);

        $order = Order::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->firstOrFail();

        $checkoutResponse->assertRedirect("{$host}/{$funnel->slug}/thank-you/{$order->invoice_no}");

        // Verify stock decremented by bundle qty (2)
        $this->assertSame($initialStock - 2, $product->fresh()->stock_quantity);

        // Verify wallet charged per_order_fee (50.00 - 1.00 = 49.00)
        $this->assertSame('49.00', $tenant->fresh()->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'tenant_id' => $tenant->id,
            'type' => WalletTransaction::TYPE_ORDER_FEE,
            'amount' => '1.00',
            'balance_after' => '49.00',
        ]);

        // Verify lead automatically marked converted
        $this->assertDatabaseHas('incomplete_leads', [
            'tenant_id' => $tenant->id,
            'customer_phone' => '01799887766',
            'status' => IncompleteLead::STATUS_CONVERTED,
        ]);

        // Verify OrderCreated event dispatched with UUID eventId
        Event::assertDispatched(OrderCreated::class, function (OrderCreated $event) use ($order): bool {
            return $event->order->id === $order->id && strlen($event->eventId) === 36;
        });

        // Thank you page renders cleanly
        $this->get("{$host}/{$funnel->slug}/thank-you/{$order->invoice_no}")
            ->assertOk()
            ->assertSee($order->invoice_no)
            ->assertSee('Karim Uddin');

        // 3. Orders Dashboard & Bulk Print Invoices
        $this->actingAs($user)
            ->get("{$host}/dashboard/orders")
            ->assertOk()
            ->assertSee($order->invoice_no)
            ->assertSee('Low Risk');

        $this->actingAs($user)
            ->get("{$host}/dashboard/orders/print-invoices?ids={$order->id}")
            ->assertOk()
            ->assertSee($order->invoice_no)
            ->assertSee('COD PAYABLE');

        // 4. Leads Dashboard & Manual Convert to Order
        $abandonedLead = IncompleteLead::withoutGlobalScope('tenant')->forceCreate([
            'tenant_id' => $tenant->id,
            'funnel_page_id' => $funnel->id,
            'session_id' => 'manual-sess',
            'customer_name' => 'Salma Begum',
            'customer_phone' => '01611223344',
            'customer_address' => 'Banani, Dhaka',
            'cart_snapshot' => ['bundle_index' => 0, 'delivery_zone' => 'inside_dhaka'],
            'status' => IncompleteLead::STATUS_ABANDONED,
        ]);

        $this->actingAs($user)
            ->get("{$host}/dashboard/leads")
            ->assertOk()
            ->assertSee('Salma Begum')
            ->assertSee('https://wa.me/8801611223344');

        $this->actingAs($user)
            ->post("{$host}/dashboard/leads/{$abandonedLead->id}/convert", [
                'customer_name' => 'Salma Begum',
                'customer_phone' => '01611223344',
                'customer_address' => 'Banani, Dhaka',
                'delivery_zone' => 'inside_dhaka',
            ])
            ->assertRedirect("{$host}/dashboard/orders");

        $this->assertSame(IncompleteLead::STATUS_CONVERTED, $abandonedLead->fresh()->status);
        $this->assertSame(2, Order::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->count());
    }
}
