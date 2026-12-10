<?php

use App\Http\Controllers\Admin\AdminBillingController;
use App\Http\Controllers\Admin\AdminCmsController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDomainController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminTemplateController;
use App\Http\Controllers\Admin\AdminTenantController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\AnalyticsController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\DomainSettingsController;
use App\Http\Controllers\Dashboard\FunnelController;
use App\Http\Controllers\Dashboard\IncompleteLeadController;
use App\Http\Controllers\Dashboard\IntegrationSettingsController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\StaffController;
use App\Http\Controllers\Dashboard\TemplateController;
use App\Http\Controllers\Dashboard\WalletController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicTemplatePreviewController;
use App\Http\Controllers\StorefrontController;
use App\Livewire\Dashboard\FunnelBuilder;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/templates/{funnelTemplate:slug}/preview', [PublicTemplatePreviewController::class, 'show'])->name('templates.preview');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth')->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth')->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::post('/impersonate/leave', [ImpersonationController::class, 'leave'])
    ->middleware('auth')
    ->name('admin.impersonate.leave');

Route::post('/admin/leave-impersonation', [ImpersonationController::class, 'leave'])
    ->middleware('auth')
    ->name('admin.leave-impersonation');

// Super Admin Panel (Central Domain Only)
Route::middleware(['super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/tenants', [AdminTenantController::class, 'index'])->name('tenants.index');
        Route::post('/tenants/{tenant}/toggle', [AdminTenantController::class, 'toggleStatus'])->name('tenants.toggle');
        Route::post('/tenants/{tenant}/fee', [AdminTenantController::class, 'updateFee'])->name('tenants.fee');
        Route::post('/tenants/{tenant}/wallet', [AdminTenantController::class, 'adjustWallet'])->name('tenants.wallet');
        Route::post('/tenants/{tenant}/impersonate', [AdminTenantController::class, 'impersonate'])->name('tenants.impersonate');

        Route::get('/billing', [AdminBillingController::class, 'index'])->name('billing.index');
        Route::post('/billing/{topupRequest}/approve', [AdminBillingController::class, 'approve'])->name('billing.approve');
        Route::post('/billing/{topupRequest}/reject', [AdminBillingController::class, 'reject'])->name('billing.reject');

        Route::get('/domains', [AdminDomainController::class, 'index'])->name('domains.index');
        Route::post('/domains/{tenant}/verify', [AdminDomainController::class, 'verify'])->name('domains.verify');
        Route::post('/domains/{tenant}/deactivate', [AdminDomainController::class, 'deactivate'])->name('domains.deactivate');

        Route::get('/templates', [AdminTemplateController::class, 'index'])->name('templates.index');
        Route::post('/templates/{funnelTemplate}/toggle', [AdminTemplateController::class, 'toggleActive'])->name('templates.toggle');
        Route::get('/templates/{funnelTemplate}/edit', [AdminTemplateController::class, 'edit'])->name('templates.edit');
        Route::put('/templates/{funnelTemplate}', [AdminTemplateController::class, 'update'])->name('templates.update');

        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');

        Route::get('/cms', [AdminCmsController::class, 'index'])->name('cms.index');
        Route::put('/cms/hero', [AdminCmsController::class, 'updateHero'])->name('cms.hero.update');
        Route::put('/cms/features', [AdminCmsController::class, 'updateFeatures'])->name('cms.features.update');
        Route::put('/cms/pricing', [AdminCmsController::class, 'updatePricing'])->name('cms.pricing.update');
        Route::put('/cms/social', [AdminCmsController::class, 'updateTestimonialsFaq'])->name('cms.social.update');
        Route::put('/cms/contact', [AdminCmsController::class, 'updateContact'])->name('cms.contact.update');
    });

// Merchant Dashboard (Tenant Subdomain Only)
Route::middleware(['tenant.owner'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::middleware('tenant.permission:manage_products')->group(function (): void {
            Route::resource('products', ProductController::class)->except(['show']);

            Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
            Route::get('/templates/{funnelTemplate}/preview', [TemplateController::class, 'preview'])->name('templates.preview');
            Route::post('/templates/{funnelTemplate}/use', [TemplateController::class, 'useTemplate'])->name('templates.use');

            Route::get('/funnels', [FunnelController::class, 'index'])->name('funnels.index');
            Route::get('/funnels/{funnelPage}/preview', [FunnelController::class, 'preview'])->name('funnels.preview');
            Route::post('/funnels/{funnelPage}/toggle-publish', [FunnelController::class, 'togglePublish'])->name('funnels.toggle-publish');
            Route::delete('/funnels/{funnelPage}', [FunnelController::class, 'destroy'])->name('funnels.destroy');
            Route::get('/funnels/{funnelPage}/builder', FunnelBuilder::class)->name('funnels.builder');
        });

        Route::middleware('tenant.permission:manage_orders')->group(function (): void {
            Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
            Route::get('/orders/print-invoices', [OrderController::class, 'printInvoices'])->name('orders.print-invoices');
            Route::post('/orders/bulk-status', [OrderController::class, 'bulkStatus'])->name('orders.bulk-status');
            Route::post('/orders/bulk-courier', [OrderController::class, 'bulkSendToCourier'])->name('orders.bulk-courier');
            Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
            Route::post('/orders/{order}/courier', [OrderController::class, 'sendToCourier'])->name('orders.courier');
            Route::post('/orders/{order}/fraud-refresh', [OrderController::class, 'refreshFraudScore'])
                ->middleware('throttle:fraud-check')
                ->name('orders.fraud-refresh');
        });

        Route::middleware('tenant.permission:manage_leads')->group(function (): void {
            Route::get('/leads', [IncompleteLeadController::class, 'index'])->name('leads.index');
            Route::post('/leads/{lead}/called', [IncompleteLeadController::class, 'markCalled'])->name('leads.called');
            Route::post('/leads/{lead}/convert', [IncompleteLeadController::class, 'convertToOrder'])->name('leads.convert');
        });

        Route::middleware('tenant.permission:view_analytics')->group(function (): void {
            Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
            Route::post('/analytics/ad-spend', [AnalyticsController::class, 'storeAdSpend'])->name('analytics.ad-spend.store');
            Route::delete('/analytics/ad-spend/{adSpend}', [AnalyticsController::class, 'destroyAdSpend'])->name('analytics.ad-spend.destroy');
        });

        Route::middleware('tenant.permission:manage_settings')->group(function (): void {
            Route::get('/settings/integrations', [IntegrationSettingsController::class, 'index'])->name('integrations.index');
            Route::put('/settings/integrations/couriers', [IntegrationSettingsController::class, 'updateCouriers'])->name('integrations.couriers');
            Route::put('/settings/integrations/tracking', [IntegrationSettingsController::class, 'updateTracking'])->name('integrations.tracking');
            Route::put('/settings/integrations/sms', [IntegrationSettingsController::class, 'updateSms'])->name('integrations.sms');

            Route::get('/settings/domain', [DomainSettingsController::class, 'index'])->name('domain.index');
            Route::put('/settings/domain', [DomainSettingsController::class, 'update'])->name('domain.update');
        });

        Route::middleware('tenant.permission:owner_only')->group(function (): void {
            Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
            Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
            Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
            Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

            Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
            Route::post('/wallet/manual', [WalletController::class, 'submitManual'])->name('wallet.manual');
            Route::post('/wallet/uddoktapay', [WalletController::class, 'initiateUddoktaPay'])->name('wallet.uddoktapay');
            Route::get('/wallet/uddoktapay/sandbox/{topupRequest}', [WalletController::class, 'sandbox'])->name('wallet.uddoktapay.sandbox');
            Route::match(['get', 'post'], '/wallet/uddoktapay/callback/{topupRequest}', [WalletController::class, 'uddoktapayCallback'])->name('wallet.uddoktapay.callback');
        });
    });

Route::post('/webhooks/uddoktapay/{topupRequest}', [WalletController::class, 'uddoktapayWebhook'])
    ->name('dashboard.wallet.uddoktapay.webhook');

// Public Storefront Endpoints (Tenant Subdomains & Custom Domains)
Route::get('/csrf-token', [StorefrontController::class, 'csrfToken'])->name('storefront.csrf-token');
Route::post('/capture-lead', [StorefrontController::class, 'captureLead'])
    ->middleware('throttle:lead-capture')
    ->name('storefront.capture-lead');
Route::post('/checkout', [StorefrontController::class, 'checkout'])
    ->middleware('throttle:checkout')
    ->name('storefront.checkout');
Route::get('/{slug}/thank-you/{invoiceNo}', [StorefrontController::class, 'thankYou'])->name('storefront.thank-you');

// Storefront catch-all funnel route MUST remain at the very bottom.
Route::get('/{slug}', [StorefrontController::class, 'show'])->name('storefront.show');
