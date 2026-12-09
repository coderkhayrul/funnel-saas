<?php

namespace App\Domains\Courier\Adapters;

use App\Domains\Courier\Contracts\CourierInterface;
use App\Models\Order;
use Illuminate\Support\Str;

class MockCourierAdapter implements CourierInterface
{
    public function __construct(
        protected string $courierName = 'steadfast'
    ) {}

    public function createParcel(Order $order): array
    {
        $prefix = match ($this->courierName) {
            'pathao' => 'PT',
            'redx' => 'RX',
            default => 'SF',
        };

        $consignmentId = sprintf('%s-MOCK-%s', $prefix, strtoupper(Str::random(6)));

        return [
            'success' => true,
            'courier' => $this->courierName,
            'consignment_id' => $consignmentId,
            'tracking_code' => $consignmentId,
            'raw' => [
                'mock' => true,
                'invoice' => $order->invoice_no,
                'cod_amount' => (float) $order->total_amount,
            ],
        ];
    }

    public function getParcelStatus(string $consignmentId): string
    {
        if (str_contains(strtoupper($consignmentId), 'DEL')) {
            return 'delivered';
        }

        if (str_contains(strtoupper($consignmentId), 'RET')) {
            return 'returned';
        }

        return 'in_transit';
    }

    public function checkCustomerScore(string $phone): array
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '0';
        $seed = abs(crc32($digits));
        $total = 4 + ($seed % 12);
        $returned = $seed % 3;
        $delivered = max(0, $total - $returned);
        $rate = $total > 0 ? round(($delivered / $total) * 100, 1) : 100.0;

        return [
            'phone' => $phone,
            'total_parcels' => $total,
            'delivered' => $delivered,
            'returned' => $returned,
            'success_rate' => $rate,
            'source' => 'mock_' . $this->courierName,
        ];
    }
}
