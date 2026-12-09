<?php

namespace App\Domains\Tracking\Jobs;

use App\Domains\Tracking\Services\SmsGatewayService;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendOrderNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $orderId
    ) {}

    public function handle(SmsGatewayService $smsGateway): void
    {
        $order = Order::withoutGlobalScope('tenant')->find($this->orderId);
        if (! $order) {
            return;
        }

        $tenant = Tenant::query()->find($order->tenant_id);
        if (! $tenant) {
            return;
        }

        $smsGateway->sendOrderConfirmation($tenant, $order);
    }
}
