<?php

namespace App\Domains\Billing\Adapters;

use App\Domains\Billing\Contracts\PaymentGatewayInterface;
use App\Models\Tenant;
use App\Models\WalletTopupRequest;

class ManualTrxAdapter implements PaymentGatewayInterface
{
    /**
     * Record a pending manual bKash/Nagad Send Money top-up request for verification.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function initiateTopup(Tenant $tenant, float $amount, array $payload = []): array
    {
        $topupRequest = WalletTopupRequest::withoutGlobalScope('tenant')->forceCreate([
            'tenant_id' => $tenant->id,
            'gateway' => (string) ($payload['gateway'] ?? WalletTopupRequest::GATEWAY_BKASH_MANUAL),
            'amount' => number_format($amount, 2, '.', ''),
            'trx_id' => strtoupper(trim((string) ($payload['trx_id'] ?? ''))),
            'sender_number' => trim((string) ($payload['sender_number'] ?? '')),
            'status' => WalletTopupRequest::STATUS_PENDING,
        ]);

        return [
            'status' => WalletTopupRequest::STATUS_PENDING,
            'topup_request' => $topupRequest,
            'message' => 'আপনার রিচার্জ রিকোয়েস্ট জমা হয়েছে। TrxID যাচাইয়ের পর ব্যালেন্স যোগ হবে।',
        ];
    }

    /**
     * Manual TrxID submissions are approved by a Super Admin rather than instant callback.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function verifyTopup(array $payload): array
    {
        return [
            'verified' => false,
            'status' => WalletTopupRequest::STATUS_PENDING,
            'message' => 'Manual TrxID requires admin approval.',
        ];
    }
}
