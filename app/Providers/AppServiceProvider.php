<?php

namespace App\Providers;

use App\Domains\Order\Events\OrderCreated;
use App\Domains\Tracking\Listeners\DispatchOrderTrackingAndNotifications;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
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

        Event::listen(
            OrderCreated::class,
            DispatchOrderTrackingAndNotifications::class
        );
    }
}
