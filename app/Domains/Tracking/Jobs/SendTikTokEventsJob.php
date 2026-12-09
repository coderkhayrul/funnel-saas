<?php

namespace App\Domains\Tracking\Jobs;

use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendTikTokEventsJob implements ShouldQueue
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

        $pixelCode = trim((string) ($tracking['tiktok_pixel_id'] ?? ''));
        $accessToken = trim((string) ($tracking['tiktok_access_token'] ?? ''));

        if ($pixelCode === '' || $accessToken === '') {
            return;
        }

        $digits = preg_replace('/\D+/', '', (string) $order->customer_phone) ?? '';
        $e164Phone = '+' . (str_starts_with($digits, '88') ? $digits : '88' . $digits);

        try {
            $response = Http::withHeaders([
                'Access-Token' => $accessToken,
                'Content-Type' => 'application/json',
            ])->timeout(10)->post('https://business-api.tiktok.com/open_api/v1.3/event/track/', [
                'event_source' => 'web',
                'event_source_id' => $pixelCode,
                'data' => [[
                    'event' => 'CompletePayment',
                    'event_time' => $order->created_at?->timestamp ?? time(),
                    'event_id' => $this->eventId,
                    'user' => [
                        'phone' => hash('sha256', $e164Phone),
                    ],
                    'properties' => [
                        'currency' => 'BDT',
                        'value' => (float) $order->total_amount,
                        'order_id' => $order->invoice_no,
                    ],
                ]],
            ]);

            if ($response->failed()) {
                Log::warning('TikTok Events API request failed', [
                    'order_id' => $this->orderId,
                    'status' => $response->status(),
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('TikTok Events API request exception', [
                'order_id' => $this->orderId,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
