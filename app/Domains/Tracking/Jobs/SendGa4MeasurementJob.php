<?php

namespace App\Domains\Tracking\Jobs;

use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendGa4MeasurementJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $orderId,
        public string $eventId
    ) {}

    public function handle(): void
    {
        $order = Order::withoutGlobalScope('tenant')->find($this->orderId);
        if (! $order) {
            return;
        }

        $tenant = Tenant::query()->find($order->tenant_id);
        $tracking = $tenant?->tracking_config ?? [];

        $measurementId = trim((string) ($tracking['ga4_measurement_id'] ?? ''));
        $apiSecret = trim((string) ($tracking['ga4_api_secret'] ?? ''));

        if ($measurementId === '' || $apiSecret === '') {
            return;
        }

        try {
            $response = Http::timeout(10)->post(
                "https://www.google-analytics.com/mp/collect?measurement_id={$measurementId}&api_secret={$apiSecret}",
                [
                    'client_id' => (string) ($order->tenant_id . '.' . $order->id),
                    'events' => [[
                        'name' => 'purchase',
                        'params' => [
                            'transaction_id' => $order->invoice_no,
                            'currency' => 'BDT',
                            'value' => (float) $order->total_amount,
                            'shipping' => (float) $order->delivery_charge,
                            'event_id' => $this->eventId,
                        ],
                    ]],
                ]
            );

            if ($response->failed()) {
                Log::warning('GA4 Measurement Protocol request failed', [
                    'order_id' => $this->orderId,
                    'status' => $response->status(),
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('GA4 Measurement Protocol request exception', [
                'order_id' => $this->orderId,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
