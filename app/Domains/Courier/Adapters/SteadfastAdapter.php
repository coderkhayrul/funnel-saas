<?php

namespace App\Domains\Courier\Adapters;

use App\Domains\Courier\Contracts\CourierInterface;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SteadfastAdapter implements CourierInterface
{
    protected string $baseUrl = 'https://portal.packzy.com/api/v1';

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function __construct(
        protected array $credentials
    ) {}

    public function createParcel(Order $order): array
    {
        $response = Http::withHeaders($this->headers())
            ->timeout(15)
            ->post("{$this->baseUrl}/create_order", [
                'invoice' => $order->invoice_no,
                'recipient_name' => $order->customer_name,
                'recipient_phone' => $order->customer_phone,
                'recipient_address' => $order->customer_address ?: 'Dhaka',
                'cod_amount' => $order->payment_status === Order::PAYMENT_PAID ? 0 : (float) $order->total_amount,
                'note' => 'FunnelSaaS Order ' . $order->invoice_no,
            ]);

        $data = $response->json() ?? [];

        if (! $response->successful() || empty($data['consignment']['consignment_id'])) {
            throw new RuntimeException('Steadfast parcel creation failed: ' . ($data['message'] ?? $response->body()));
        }

        return [
            'success' => true,
            'courier' => 'steadfast',
            'consignment_id' => (string) $data['consignment']['consignment_id'],
            'tracking_code' => $data['consignment']['tracking_code'] ?? null,
            'raw' => $data,
        ];
    }

    public function getParcelStatus(string $consignmentId): string
    {
        $response = Http::withHeaders($this->headers())
            ->timeout(15)
            ->get("{$this->baseUrl}/status_by_cid/{$consignmentId}");

        if (! $response->successful()) {
            return 'unknown';
        }

        $status = strtolower((string) ($response->json('delivery_status') ?? 'unknown'));

        return match (true) {
            str_contains($status, 'delivered') => 'delivered',
            str_contains($status, 'cancel') => 'cancelled',
            str_contains($status, 'return') => 'returned',
            default => 'in_transit',
        };
    }

    public function checkCustomerScore(string $phone): array
    {
        $response = Http::withHeaders($this->headers())
            ->timeout(10)
            ->get("{$this->baseUrl}/fraud_check/{$phone}");

        if (! $response->successful()) {
            return [
                'phone' => $phone,
                'total_parcels' => 0,
                'delivered' => 0,
                'returned' => 0,
                'success_rate' => 100.0,
                'source' => 'steadfast_unavailable',
            ];
        }

        $data = $response->json() ?? [];
        $total = (int) ($data['total_parcels'] ?? 0);
        $delivered = (int) ($data['delivered'] ?? $data['success'] ?? 0);
        $returned = (int) ($data['returned'] ?? $data['cancelled'] ?? 0);
        $rate = $total > 0 ? round(($delivered / $total) * 100, 1) : 100.0;

        return [
            'phone' => $phone,
            'total_parcels' => $total,
            'delivered' => $delivered,
            'returned' => $returned,
            'success_rate' => $rate,
            'source' => 'steadfast',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function headers(): array
    {
        return [
            'Api-Key' => (string) ($this->credentials['api_key'] ?? ''),
            'Secret-Key' => (string) ($this->credentials['secret_key'] ?? ''),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }
}
