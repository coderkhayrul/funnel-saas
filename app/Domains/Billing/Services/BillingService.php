<?php

namespace App\Domains\Billing\Services;

use App\Domains\Billing\Adapters\ManualTrxAdapter;
use App\Domains\Billing\Adapters\UddoktaPayAdapter;
use App\Domains\Billing\Contracts\PaymentGatewayInterface;
use App\Domains\Wallet\Services\WalletService;
use App\Models\Tenant;
use App\Models\WalletTopupRequest;
use App\Models\WalletTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class BillingService
{
    public function __construct(
        protected WalletService $walletService,
        protected ManualTrxAdapter $manualTrxAdapter,
        protected UddoktaPayAdapter $uddoktaPayAdapter
    ) {}

    /**
     * Fetch wallet top-up requests and paginated transaction ledger for a tenant.
     *
     * @return array{topupRequests: Collection<int, WalletTopupRequest>, transactions: LengthAwarePaginator}
     */
    public function getTenantWalletData(Tenant $tenant, int $perPage = 15): array
    {
        return [
            'topupRequests' => WalletTopupRequest::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->limit(10)
                ->get(),
            'transactions' => WalletTransaction::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->paginate($perPage),
        ];
    }

    /**
     * Resolve the payment gateway adapter by gateway identifier.
     */
    public function resolveAdapter(string $gateway): PaymentGatewayInterface
    {
        return match ($gateway) {
            WalletTopupRequest::GATEWAY_BKASH_MANUAL,
            WalletTopupRequest::GATEWAY_NAGAD_MANUAL => $this->manualTrxAdapter,
            WalletTopupRequest::GATEWAY_UDDOKTAPAY => $this->uddoktaPayAdapter,
            default => throw new InvalidArgumentException("Unsupported payment gateway [{$gateway}]."),
        };
    }

    /**
     * Initiate a wallet top-up using either manual TrxID submission or UddoktaPay.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function initiateTopup(Tenant $tenant, string $gateway, float $amount, array $payload = []): array
    {
        if ($amount < 10) {
            throw new InvalidArgumentException('Minimum recharge amount is ৳10.00.');
        }

        $adapter = $this->resolveAdapter($gateway);

        return $adapter->initiateTopup($tenant, $amount, array_merge($payload, ['gateway' => $gateway]));
    }

    /**
     * Verify an UddoktaPay callback/webhook and atomically credit the tenant's wallet once.
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyAndCompleteUddoktaPay(Tenant $tenant, WalletTopupRequest $topupRequest, array $payload): WalletTopupRequest
    {
        if ((int) $topupRequest->tenant_id !== (int) $tenant->id) {
            throw new RuntimeException('Top-up request does not belong to the active tenant.');
        }

        return Cache::lock("topup_verify_{$topupRequest->id}", 10)
            ->block(5, function () use ($tenant, $topupRequest, $payload): WalletTopupRequest {
                return DB::transaction(function () use ($tenant, $topupRequest, $payload): WalletTopupRequest {
                    $lockedRequest = WalletTopupRequest::withoutGlobalScope('tenant')
                        ->whereKey($topupRequest->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($lockedRequest->status === WalletTopupRequest::STATUS_APPROVED) {
                        return $lockedRequest;
                    }

                    $verification = $this->uddoktaPayAdapter->verifyTopup($payload);

                    if (! ($verification['verified'] ?? false)) {
                        $lockedRequest->update([
                            'status' => WalletTopupRequest::STATUS_REJECTED,
                            'admin_note' => 'UddoktaPay verification failed or cancelled.',
                        ]);

                        return $lockedRequest->fresh();
                    }

                    $finalTrxId = (string) ($verification['trx_id'] ?: $lockedRequest->trx_id);

                    $lockedRequest->update([
                        'status' => WalletTopupRequest::STATUS_APPROVED,
                        'trx_id' => $finalTrxId,
                        'sender_number' => $verification['sender_number'] ?? $lockedRequest->sender_number,
                        'admin_note' => 'Instant credit via UddoktaPay.',
                    ]);

                    $this->walletService->credit(
                        $tenant,
                        (float) $lockedRequest->amount,
                        sprintf('Wallet recharge via UddoktaPay (%s)', $finalTrxId),
                        WalletTransaction::TYPE_TOPUP
                    );

                    return $lockedRequest->fresh();
                });
            });
    }
}
