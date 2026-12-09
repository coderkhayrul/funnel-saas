<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\FunnelController;
use App\Http\Controllers\Dashboard\IncompleteLeadController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\TemplateController;
use App\Http\Controllers\Dashboard\WalletController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StorefrontController;
use App\Livewire\Dashboard\FunnelBuilder;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['tenant.owner'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Product & Inventory Catalog
        Route::resource('products', ProductController::class)->except(['show']);

        // 15 Bangla Funnel Templates Gallery
        Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
        Route::get('/templates/{funnelTemplate}/preview', [TemplateController::class, 'preview'])->name('templates.preview');
        Route::post('/templates/{funnelTemplate}/use', [TemplateController::class, 'useTemplate'])->name('templates.use');

        // Merchant Funnel Pages & Livewire Drag-and-Drop Builder
        Route::get('/funnels', [FunnelController::class, 'index'])->name('funnels.index');
        Route::get('/funnels/{funnelPage}/preview', [FunnelController::class, 'preview'])->name('funnels.preview');
        Route::post('/funnels/{funnelPage}/toggle-publish', [FunnelController::class, 'togglePublish'])->name('funnels.toggle-publish');
        Route::delete('/funnels/{funnelPage}', [FunnelController::class, 'destroy'])->name('funnels.destroy');
        Route::get('/funnels/{funnelPage}/builder', FunnelBuilder::class)->name('funnels.builder');

        // Orders & Bulk Invoice Printing
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/print-invoices', [OrderController::class, 'printInvoices'])->name('orders.print-invoices');
        Route::post('/orders/bulk-status', [OrderController::class, 'bulkStatus'])->name('orders.bulk-status');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

        // Incomplete Leads Recovery
        Route::get('/leads', [IncompleteLeadController::class, 'index'])->name('leads.index');
        Route::post('/leads/{lead}/called', [IncompleteLeadController::class, 'markCalled'])->name('leads.called');
        Route::post('/leads/{lead}/convert', [IncompleteLeadController::class, 'convertToOrder'])->name('leads.convert');

        // Prepaid Wallet & Billing
        Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
        Route::post('/wallet/manual', [WalletController::class, 'submitManual'])->name('wallet.manual');
        Route::post('/wallet/uddoktapay', [WalletController::class, 'initiateUddoktaPay'])->name('wallet.uddoktapay');
        Route::get('/wallet/uddoktapay/sandbox/{topupRequest}', [WalletController::class, 'sandbox'])->name('wallet.uddoktapay.sandbox');
        Route::match(['get', 'post'], '/wallet/uddoktapay/callback/{topupRequest}', [WalletController::class, 'uddoktapayCallback'])->name('wallet.uddoktapay.callback');
    });

Route::post('/webhooks/uddoktapay/{topupRequest}', [WalletController::class, 'uddoktapayWebhook'])
    ->name('dashboard.wallet.uddoktapay.webhook');

// Public Storefront Endpoints (Tenant Subdomains & Custom Domains)
Route::get('/csrf-token', [StorefrontController::class, 'csrfToken'])->name('storefront.csrf-token');
Route::post('/capture-lead', [StorefrontController::class, 'captureLead'])->name('storefront.capture-lead');
Route::post('/checkout', [StorefrontController::class, 'checkout'])->name('storefront.checkout');
Route::get('/{slug}/thank-you/{invoiceNo}', [StorefrontController::class, 'thankYou'])->name('storefront.thank-you');

// Storefront catch-all funnel route MUST remain at the very bottom.
Route::get('/{slug}', [StorefrontController::class, 'show'])->name('storefront.show');
