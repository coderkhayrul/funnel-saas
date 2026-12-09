<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\WalletController;
use App\Http\Controllers\HomeController;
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

        Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
        Route::post('/wallet/manual', [WalletController::class, 'submitManual'])->name('wallet.manual');
        Route::post('/wallet/uddoktapay', [WalletController::class, 'initiateUddoktaPay'])->name('wallet.uddoktapay');
        Route::get('/wallet/uddoktapay/sandbox/{topupRequest}', [WalletController::class, 'sandbox'])->name('wallet.uddoktapay.sandbox');
        Route::match(['get', 'post'], '/wallet/uddoktapay/callback/{topupRequest}', [WalletController::class, 'uddoktapayCallback'])->name('wallet.uddoktapay.callback');
    });

Route::post('/webhooks/uddoktapay/{topupRequest}', [WalletController::class, 'uddoktapayWebhook'])
    ->name('dashboard.wallet.uddoktapay.webhook');

// Storefront catch-all funnel routes (Route::get('/{slug}', ...)) MUST remain below all /dashboard and /admin routes.
