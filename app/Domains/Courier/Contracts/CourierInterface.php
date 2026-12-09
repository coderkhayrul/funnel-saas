<?php

namespace App\Domains\Courier\Contracts;

use App\Models\Order;

interface CourierInterface
{
    /**
     * Book a parcel for the given order and return consignment details.
     *
     * @return array{success: bool, courier: string, consignment_id: string, tracking_code: string|null, raw: array<string, mixed>}
     */
    public function createParcel(Order $order): array;

    /**
     * Fetch the normalized delivery status for a consignment ID.
     */
    public function getParcelStatus(string $consignmentId): string;

    /**
     * Check customer delivery history / success score by phone number.
     *
     * @return array{phone: string, total_parcels: int, delivered: int, returned: int, success_rate: float, source: string}
     */
    public function checkCustomerScore(string $phone): array;
}
