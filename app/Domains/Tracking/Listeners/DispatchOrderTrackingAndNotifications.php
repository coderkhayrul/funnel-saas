<?php

namespace App\Domains\Tracking\Listeners;

use App\Domains\Order\Events\OrderCreated;
use App\Domains\Tracking\Jobs\SendGa4MeasurementJob;
use App\Domains\Tracking\Jobs\SendMetaCapiPurchaseJob;
use App\Domains\Tracking\Jobs\SendOrderNotificationJob;
use App\Domains\Tracking\Jobs\SendTikTokEventsJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class DispatchOrderTrackingAndNotifications implements ShouldQueue
{
    public function handle(OrderCreated $event): void
    {
        $orderId = (int) $event->order->id;
        $eventId = $event->eventId;

        SendMetaCapiPurchaseJob::dispatch($orderId, $eventId);
        SendTikTokEventsJob::dispatch($orderId, $eventId);
        SendGa4MeasurementJob::dispatch($orderId, $eventId);
        SendOrderNotificationJob::dispatch($orderId);
    }
}
