<?php

namespace App\Domains\Tracking\Jobs;

use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendMetaCapiPurchaseJob implements ShouldQueue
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

        $pixelId = trim((string) ($tracking['meta_pixel_id'] ?? ''));
        $accessToken = trim((string) ($tracking['meta_capi_token'] ?? ''));

        if ($pixelId === '' || $accessToken === '') {
            return;
        }

        $digits = preg_replace('/\D+/', '', (string) $order->customer_phone) ?? '';
        $e164Phone = str_starts_with($digits, '88') ? $digits : '88' . $digits;
        $firstName = strtolower(trim(strtok((string) $order->customer_name, ' ') ?: 'customer'));

        $payload = [
            'data' => [[
                'event_name' => 'Purchase',
                'event_time' => $order->created_at?->timestamp ?? time(),
                'event_id' => $this->eventId,
                'action_source' => 'website',
                'user_data' => [
                    'ph' => [hash('sha256', $e164Phone)],
                    'fn' => [hash('sha256', $firstName)],
                ],
                'custom_data' => [
                    'currency' => 'BDT',
                    'value' => (float) $order->total_amount,
                    'order_id' => $order->invoice_no,
                ],
            ]],
        ];

        if (! empty($tracking['meta_test_event_code'])) {
            $payload['test_event_code'] = (string) $tracking['meta_test_event_code'];
        }

        try {
            $response = Http::timeout(10)
                ->post("https://graph.facebook.com/v21.0/{$pixelId}/events?access_token={$accessToken}", $payload);

            if ($response->failed()) {
                Log::warning('Meta CAPI purchase event failed', [
                    'order_id' => $this->orderId,
                    'status' => $response->status(),
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('Meta CAPI purchase request exception', [
                'order_id' => $this->orderId,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
