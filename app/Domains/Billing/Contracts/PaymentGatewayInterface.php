<?php

namespace App\Domains\Billing\Contracts;

use App\Models\Tenant;

interface PaymentGatewayInterface
{
    /**
     * Initiate a prepaid wallet top-up request for the given tenant.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function initiateTopup(Tenant $tenant, float $amount, array $payload = []): array;

    /**
     * Verify a wallet top-up callback or webhook payload.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function verifyTopup(array $payload): array;
}
