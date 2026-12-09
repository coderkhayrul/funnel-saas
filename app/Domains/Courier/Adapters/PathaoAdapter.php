<?php

namespace App\Domains\Courier\Adapters;

use App\Domains\Courier\Contracts\CourierInterface;
use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PathaoAdapter implements CourierInterface
{
    protected string $baseUrl = 'https://api-hermes.pathao.com/aladdin/api/v1';

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function __construct(
        protected array $credentials,
        protected int $tenantId
    ) {}

    public function createParcel(Order $order): array
    {
        $token = $this->issueToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(15)
            ->post("{$this->baseUrl}/orders", [
                'store_id' => (int) ($this->credentials['store_id'] ?? 1),
                'merchant_order_id' => $order->invoice_no,
                'recipient_name' => $order->customer_name,
                'recipient_phone' => $order->customer_phone,
                'recipient_address' => $order->customer_address ?: 'Dhaka',
                'recipient_city' => 1,
                'recipient_zone' => 1,
                'delivery_type' => 48,
                'item_type' => 2,
                'item_quantity' => 1,
                'item_weight' => 0.5,
                'amount_to_collect' => $order->payment_status === Order::PAYMENT_PAID ? 0 : (int) round((float) $order->total_amount),
                'item_description' => 'Order ' . $order->invoice_no,
            ]);

        $data = $response->json() ?? [];
        $consignmentId = $data['data']['consignment_id'] ?? null;

        if (! $response->successful() || ! $consignmentId) {
            throw new RuntimeException('Pathao parcel creation failed: ' . ($data['message'] ?? $response->body()));
        }

        return [
            'success' => true,
            'courier' => 'pathao',
            'consignment_id' => (string) $consignmentId,
            'tracking_code' => (string) $consignmentId,
            'raw' => $data,
        ];
    }

    public function getParcelStatus(string $consignmentId): string
    {
        $token = $this->issueToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(15)
            ->get("{$this->baseUrl}/orders/{$consignmentId}/info");

        if (! $response->successful()) {
            return 'unknown';
        }

        $status = strtolower((string) ($response->json('data.order_status') ?? 'unknown'));

        return match (true) {
            str_contains($status, 'delivered') => 'delivered',
            str_contains($status, 'return') => 'returned',
            str_contains($status, 'cancel') => 'cancelled',
            default => 'in_transit',
        };
    }

    public function checkCustomerScore(string $phone): array
    {
        return [
            'phone' => $phone,
            'total_parcels' => 0,
            'delivered' => 0,
            'returned' => 0,
            'success_rate' => 100.0,
            'source' => 'pathao',
        ];
    }

    protected function issueToken(): string
    {
        return (string) Cache::remember("pathao_token_tenant_{$this->tenantId}", now()->addMinutes(50), function (): string {
            $response = Http::acceptJson()->timeout(15)->post("{$this->baseUrl}/issue-token", [
                'client_id' => $this->credentials['client_id'] ?? '',
                'client_secret' => $this->credentials['client_secret'] ?? '',
                'username' => $this->credentials['username'] ?? '',
                'password' => $this->credentials['password'] ?? '',
                'grant_type' => 'password',
            ]);

            $token = $response->json('access_token');
            if (! $response->successful() || empty($token)) {
                throw new RuntimeException('Unable to authenticate with Pathao API.');
            }

            return (string) $token;
        });
    }
}
