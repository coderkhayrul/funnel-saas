<?php

namespace App\Domains\Courier\Services;

use App\Domains\Courier\Adapters\MockCourierAdapter;
use App\Domains\Courier\Adapters\PathaoAdapter;
use App\Domains\Courier\Adapters\RedXAdapter;
use App\Domains\Courier\Adapters\SteadfastAdapter;
use App\Domains\Courier\Contracts\CourierInterface;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CourierManagerService
{
    /**
     * Resolve the configured courier adapter (or MockCourierAdapter in sandbox mode).
     */
    public function resolve(Tenant $tenant, ?string $courier = null): CourierInterface
    {
        $config = $tenant->courier_config ?? [];
        $selected = strtolower($courier ?: (string) ($config['default_courier'] ?? 'steadfast'));
        $sandbox = (bool) ($config['sandbox_mode'] ?? true);

        if (! in_array($selected, ['steadfast', 'pathao', 'redx'], true)) {
            throw new InvalidArgumentException("Unsupported courier [{$selected}].");
        }

        if ($sandbox) {
            return new MockCourierAdapter($selected);
        }

        return match ($selected) {
            'steadfast' => ! empty($config['steadfast']['api_key']) && ! empty($config['steadfast']['secret_key'])
                ? new SteadfastAdapter($config['steadfast'])
                : new MockCourierAdapter('steadfast'),
            'pathao' => ! empty($config['pathao']['client_id']) && ! empty($config['pathao']['client_secret'])
                ? new PathaoAdapter($config['pathao'], (int) $tenant->id)
                : new MockCourierAdapter('pathao'),
            'redx' => ! empty($config['redx']['access_token'])
                ? new RedXAdapter($config['redx'])
                : new MockCourierAdapter('redx'),
        };
    }

    /**
     * Book a single order parcel with the selected courier and update order status to shipped.
     */
    public function sendOrderToCourier(Tenant $tenant, Order $order, ?string $courier = null): Order
    {
        $adapter = $this->resolve($tenant, $courier);
        $booking = $adapter->createParcel($order);

        return DB::transaction(function () use ($order, $booking): Order {
            $order->update([
                'courier_name' => $booking['courier'],
                'consignment_id' => $booking['consignment_id'],
                'order_status' => Order::STATUS_SHIPPED,
            ]);

            return $order->fresh();
        });
    }

    /**
     * Bulk-book selected orders with a courier partner.
     *
     * @param  array<int, int|string>  $orderIds
     * @return array{booked: int, skipped: int}
     */
    public function bulkSendToCourier(Tenant $tenant, array $orderIds, ?string $courier = null): array
    {
        $ids = array_values(array_filter(array_map('intval', $orderIds)));
        $orders = Order::query()
            ->where('tenant_id', $tenant->id)
            ->whereIn('id', $ids)
            ->get();

        $booked = 0;
        $skipped = 0;

        foreach ($orders as $order) {
            if (! empty($order->consignment_id)) {
                $skipped++;
                continue;
            }

            $this->sendOrderToCourier($tenant, $order, $courier);
            $booked++;
        }

        return [
            'booked' => $booked,
            'skipped' => $skipped,
        ];
    }
}
