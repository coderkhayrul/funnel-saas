<?php

namespace App\Domains\Courier\Adapters;

use App\Domains\Courier\Contracts\CourierInterface;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RedXAdapter implements CourierInterface
{
    protected string $baseUrl = 'https://openapi.redx.com.bd/v1.0.0-beta';

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function __construct(
        protected array $credentials
    ) {}

    public function createParcel(Order $order): array
    {
        $response = Http::withHeaders([
            'API-ACCESS-TOKEN' => 'Bearer ' . ($this->credentials['access_token'] ?? ''),
            'Content-Type' => 'application/json',
        ])->timeout(15)->post("{$this->baseUrl}/parcel", [
            'customer_name' => $order->customer_name,
            'customer_phone' => $order->customer_phone,
            'delivery_area' => $order->delivery_zone === 'outside_dhaka' ? 'Outside Dhaka' : 'Dhaka',
            'delivery_area_id' => 1,
            'customer_address' => $order->customer_address ?: 'Dhaka',
            'merchant_invoice_id' => $order->invoice_no,
            'cash_collection_amount' => $order->payment_status === Order::PAYMENT_PAID ? 0 : (float) $order->total_amount,
            'parcel_weight' => 500,
        ]);

        $data = $response->json() ?? [];
        $trackingId = $data['tracking_id'] ?? null;

        if (! $response->successful() || ! $trackingId) {
            throw new RuntimeException('RedX parcel creation failed: ' . ($data['message'] ?? $response->body()));
        }

        return [
            'success' => true,
            'courier' => 'redx',
            'consignment_id' => (string) $trackingId,
            'tracking_code' => (string) $trackingId,
            'raw' => $data,
        ];
    }

    public function getParcelStatus(string $consignmentId): string
    {
        $response = Http::withHeaders([
            'API-ACCESS-TOKEN' => 'Bearer ' . ($this->credentials['access_token'] ?? ''),
        ])->timeout(15)->get("{$this->baseUrl}/parcel/info/{$consignmentId}");

        if (! $response->successful()) {
            return 'unknown';
        }

        $status = strtolower((string) ($response->json('parcel.status') ?? 'unknown'));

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
            'source' => 'redx',
        ];
    }
}
