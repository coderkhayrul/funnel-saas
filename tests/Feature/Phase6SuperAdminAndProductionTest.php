<?php

namespace Tests\Feature;

use App\Models\FunnelPage;
use App\Models\FunnelTemplate;
use App\Models\Order;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WalletTopupRequest;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase6SuperAdminAndProductionTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->forgetInstance('current_tenant');
        parent::tearDown();
    }

    public function test_demo_seeder_populates_admin_merchants_templates_and_sample_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(15, FunnelTemplate::count());
        $this->assertDatabaseHas('users', [
            'email' => 'admin@funnel-saas.test',
            'is_super_admin' => true,
        ]);
        $this->assertDatabaseHas('tenants', ['subdomain' => 'demo1']);
        $this->assertDatabaseHas('tenants', ['subdomain' => 'demo2']);
        $this->assertGreaterThanOrEqual(6, Order::withoutGlobalScope('tenant')->count());
    }

    public function test_super_admin_routes_isolated_to_central_domain_and_block_subdomains_with_404(): void
    {
        $this->seed(DatabaseSeeder::class);
        config(['app.central_domain' => 'funnel-saas.test']);

        $admin = User::where('email', 'admin@funnel-saas.test')->firstOrFail();
        $merchant = User::where('email', 'demo1@funnel-saas.test')->firstOrFail();

        // Non-admin merchant gets 403 on central /admin/dashboard
        $this->actingAs($merchant)
            ->get('http://funnel-saas.test/admin/dashboard')
            ->assertForbidden();

        // Super admin gets 200 on central /admin/*
        $this->actingAs($admin)
            ->get('http://funnel-saas.test/admin/dashboard')
            ->assertOk()
            ->assertSee('Royal Fashion BD');

        $this->actingAs($admin)
            ->get('http://funnel-saas.test/admin/tenants')
            ->assertOk();

        $this->actingAs($admin)
            ->get('http://funnel-saas.test/admin/billing')
            ->assertOk();

        $this->actingAs($admin)
            ->get('http://funnel-saas.test/admin/domains')
            ->assertOk();

        $this->actingAs($admin)
            ->get('http://funnel-saas.test/admin/templates')
            ->assertOk();

        $this->actingAs($admin)
            ->get('http://funnel-saas.test/admin/settings')
            ->assertOk();

        // Accessing /admin/* from any tenant subdomain MUST abort with 404
        app()->forgetInstance('current_tenant');
        $this->actingAs($admin)
            ->get('http://demo1.funnel-saas.test/admin/dashboard')
            ->assertNotFound();
    }

    public function test_super_admin_impersonation_and_return_to_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        config(['app.central_domain' => 'funnel-saas.test']);

        $admin = User::where('email', 'admin@funnel-saas.test')->firstOrFail();
        $tenant1 = Tenant::where('subdomain', 'demo1')->firstOrFail();

        // Login as Super Admin via real login route
        $this->post('http://funnel-saas.test/login', [
            'email' => 'admin@funnel-saas.test',
            'password' => 'password',
        ])->assertRedirect('http://funnel-saas.test/admin/dashboard');

        // Render /admin/tenants and verify standalone impersonate form with CSRF token
        $listPage = $this->get('http://funnel-saas.test/admin/tenants')
            ->assertOk()
            ->assertSee('Login as Merchant');

        $token = csrf_token();
        $this->assertStringContainsString("action=\"/admin/tenants/{$tenant1->id}/impersonate\"", $listPage->getContent());
        $this->assertStringContainsString('name="_token" value="' . $token . '"', $listPage->getContent());

        // Impersonate demo1 with explicit _token
        $impersonateResponse = $this->post("http://funnel-saas.test/admin/tenants/{$tenant1->id}/impersonate", [
            '_token' => $token,
        ]);

        $impersonateResponse->assertRedirect('http://demo1.funnel-saas.test/dashboard');
        $this->assertSame($tenant1->user_id, auth()->id());
        $this->assertSame($admin->id, session('impersonator_id'));

        // Merchant dashboard shows warning banner & Return button with CSRF
        $dashboardPage = $this->get('http://demo1.funnel-saas.test/dashboard')
            ->assertOk()
            ->assertSee('Super Admin Impersonation Active')
            ->assertSee('Return to Super Admin');

        $this->assertStringContainsString('/impersonate/leave', $dashboardPage->getContent());

        // Leave impersonation restores Super Admin and redirects back to /admin/tenants
        $leaveResponse = $this->post('http://demo1.funnel-saas.test/impersonate/leave', [
            '_token' => csrf_token(),
        ]);
        $leaveResponse->assertRedirect('http://funnel-saas.test/admin/tenants');
        $this->assertSame($admin->id, auth()->id());
        $this->assertNull(session('impersonator_id'));

        // Accessing /admin/tenants after returning works with 200 OK
        $this->get('http://funnel-saas.test/admin/tenants')->assertOk();

        // Now impersonate again and navigate directly to /admin/billing WITHOUT clicking Return button
        $this->post("http://funnel-saas.test/admin/tenants/{$tenant1->id}/impersonate", [
            '_token' => csrf_token(),
        ])->assertRedirect('http://demo1.funnel-saas.test/dashboard');

        $this->assertSame($tenant1->user_id, auth()->id());
        $this->assertSame($admin->id, session('impersonator_id'));

        // Navigating directly to /admin/billing auto-restores Super Admin seamlessly (200 OK, no 403)
        app()->forgetInstance('current_tenant');
        $this->get('http://funnel-saas.test/admin/billing')
            ->assertOk()
            ->assertSee('Wallet Top-Up Requests');

        $this->assertSame($admin->id, auth()->id());
        $this->assertNull(session('impersonator_id'));
    }

    public function test_admin_topup_approval_credits_wallet_and_zero_balance_shows_store_unavailable(): void
    {
        $this->seed(DatabaseSeeder::class);
        config(['app.central_domain' => 'funnel-saas.test']);

        $admin = User::where('email', 'admin@funnel-saas.test')->firstOrFail();
        $tenant1 = Tenant::where('subdomain', 'demo1')->firstOrFail();
        $topup = WalletTopupRequest::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant1->id)
            ->where('status', WalletTopupRequest::STATUS_PENDING)
            ->firstOrFail();

        $balanceBefore = (float) $tenant1->wallet_balance;

        // Render /admin/billing and verify standalone Approve & Reject forms with CSRF tokens
        $billingPage = $this->actingAs($admin)
            ->get('http://funnel-saas.test/admin/billing')
            ->assertOk()
            ->assertSee($topup->trx_id);

        $token = csrf_token();
        $this->assertStringContainsString("action=\"/admin/billing/{$topup->id}/approve\"", $billingPage->getContent());
        $this->assertStringContainsString("action=\"/admin/billing/{$topup->id}/reject\"", $billingPage->getContent());
        $this->assertStringContainsString('name="_token" value="' . $token . '"', $billingPage->getContent());

        $this->actingAs($admin)
            ->post("http://funnel-saas.test/admin/billing/{$topup->id}/approve", [
                '_token' => $token,
            ])
            ->assertRedirect();

        $this->assertSame(WalletTopupRequest::STATUS_APPROVED, $topup->fresh()->status);
        $this->assertSame($balanceBefore + (float) $topup->amount, (float) $tenant1->fresh()->wallet_balance);

        // Also verify rejecting a pending top-up request succeeds without 419 or crediting balance
        $rejectTarget = WalletTopupRequest::withoutGlobalScope('tenant')->forceCreate([
            'tenant_id' => $tenant1->id,
            'gateway' => WalletTopupRequest::GATEWAY_NAGAD_MANUAL,
            'amount' => 500.00,
            'trx_id' => 'NGDREJ123',
            'sender_number' => '01711000001',
            'status' => WalletTopupRequest::STATUS_PENDING,
        ]);

        $balanceAfterApprove = (float) $tenant1->fresh()->wallet_balance;

        $this->actingAs($admin)
            ->post("http://funnel-saas.test/admin/billing/{$rejectTarget->id}/reject", [
                '_token' => csrf_token(),
                'admin_note' => 'Invalid TrxID',
            ])
            ->assertRedirect();

        $this->assertSame(WalletTopupRequest::STATUS_REJECTED, $rejectTarget->fresh()->status);
        $this->assertSame($balanceAfterApprove, (float) $tenant1->fresh()->wallet_balance);

        // Zero wallet balance renders store-unavailable on public storefront
        $funnel1 = FunnelPage::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant1->id)
            ->where('is_published', true)
            ->firstOrFail();

        $tenant1->forceFill(['wallet_balance' => 0.00])->save();
        app()->forgetInstance('current_tenant');

        $this->get("http://demo1.funnel-saas.test/{$funnel1->slug}")
            ->assertStatus(503)
            ->assertSee('সাময়িকভাবে বন্ধ রয়েছে');
    }

    public function test_courier_sync_statuses_command_updates_shipped_mock_orders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $shippedDelivered = Order::withoutGlobalScope('tenant')
            ->where('invoice_no', 'INV-D1004')
            ->firstOrFail();
        $shippedDelivered->update(['order_status' => Order::STATUS_SHIPPED]);

        $this->artisan('courier:sync-statuses')
            ->assertSuccessful();

        $this->assertSame(Order::STATUS_DELIVERED, $shippedDelivered->fresh()->order_status);
    }
}
