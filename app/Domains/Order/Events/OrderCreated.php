<?php

namespace App\Domains\Order\Events;

use App\Models\Order;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class OrderCreated
{
    use Dispatchable;
    use SerializesModels;

    public string $eventId;

    public function __construct(
        public Order $order,
        ?string $eventId = null
    ) {
        $this->eventId = $eventId ?: (string) Str::uuid();
    }
}
