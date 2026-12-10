<?php

namespace App\Providers;

use App\Domains\Order\Events\OrderCreated;
use App\Domains\Tracking\Listeners\DispatchOrderTrackingAndNotifications;
use App\Models\FunnelPage;
use App\Models\IncompleteLead;
use App\Models\Order;
use App\Models\Product;
use App\Policies\FunnelPagePolicy;
use App\Policies\IncompleteLeadPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        $this->configureRateLimiters();
        $this->registerPolicies();

        Event::listen(
            OrderCreated::class,
            DispatchOrderTrackingAndNotifications::class
        );
    }

    protected function configureRateLimiters(): void
    {
        RateLimiter::for('checkout', function (Request $request): Limit {
            $phone = preg_replace('/\D+/', '', (string) $request->input('customer_phone', '')) ?? '';
            $sessionId = $request->hasSession() ? $request->session()->getId() : '';
            $key = $phone !== '' ? $phone : $sessionId;

            return Limit::perMinute(5)->by($request->ip() . '|' . $key);
        });

        RateLimiter::for('lead-capture', function (Request $request): Limit {
            return Limit::perMinute(15)->by((string) $request->ip());
        });

        RateLimiter::for('auth', function (Request $request): Limit {
            $email = strtolower(trim((string) $request->input('email', '')));

            return Limit::perMinute(5)->by($request->ip() . '|' . $email);
        });

        RateLimiter::for('fraud-check', function (Request $request): Limit {
            $tenantKey = app()->bound('current_tenant')
                ? (string) app('current_tenant')->id
                : (string) $request->ip();

            return Limit::perMinute(25)->by('tenant:' . $tenantKey);
        });
    }

    protected function registerPolicies(): void
    {
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(FunnelPage::class, FunnelPagePolicy::class);
        Gate::policy(IncompleteLead::class, IncompleteLeadPolicy::class);
    }
}
