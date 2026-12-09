<?php

namespace App\Console\Commands;

use App\Domains\Courier\Services\CourierManagerService;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Console\Command;
use Throwable;

class SyncCourierStatusesCommand extends Command
{
    protected $signature = 'courier:sync-statuses';

    protected $description = 'Poll active shipped consignments from Steadfast/Pathao/RedX and update order statuses.';

    public function handle(CourierManagerService $courierManager): int
    {
        $updatedCount = 0;

        Order::withoutGlobalScope('tenant')
            ->where('order_status', Order::STATUS_SHIPPED)
            ->whereNotNull('consignment_id')
            ->whereNotNull('courier_name')
            ->chunkById(100, function ($orders) use ($courierManager, &$updatedCount): void {
                $tenantCache = [];

                foreach ($orders as $order) {
                    $tenant = $tenantCache[$order->tenant_id] ??= Tenant::query()->find($order->tenant_id);
                    if (! $tenant) {
                        continue;
                    }

                    try {
                        $status = $courierManager
                            ->resolve($tenant, $order->courier_name)
                            ->getParcelStatus((string) $order->consignment_id);
                    } catch (Throwable $exception) {
                        $this->warn(sprintf('Failed syncing %s: %s', $order->invoice_no, $exception->getMessage()));
                        continue;
                    }

                    $mappedStatus = match ($status) {
                        'delivered' => Order::STATUS_DELIVERED,
                        'returned' => Order::STATUS_RETURNED,
                        'cancelled' => Order::STATUS_CANCELLED,
                        default => null,
                    };

                    if ($mappedStatus && $order->order_status !== $mappedStatus) {
                        $order->update(['order_status' => $mappedStatus]);
                        $updatedCount++;
                    }
                }
            });

        $this->info(sprintf('Courier sync complete. Updated %d order(s).', $updatedCount));

        return self::SUCCESS;
    }
}
