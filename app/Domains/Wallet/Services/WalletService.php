<?php

namespace App\Domains\Wallet\Services;

use App\Domains\Wallet\Exceptions\InsufficientWalletBalanceException;
use App\Models\Order;
use App\Models\Tenant;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class WalletService
{
    /**
     * Alias helper for crediting a tenant's prepaid wallet balance.
     */
    public function creditBalance(
        Tenant $tenant,
        float|string $amount,
        string $description,
        string $type = WalletTransaction::TYPE_CREDIT
    ): WalletTransaction {
        return $this->credit($tenant, $amount, $description, $type);
    }

    /**
     * Atomically credit a tenant's prepaid wallet balance.
     */
    public function credit(
        Tenant $tenant,
        float|string $amount,
        string $description,
        string $type = WalletTransaction::TYPE_CREDIT
    ): WalletTransaction {
        $normalizedAmount = $this->normalizePositiveAmount($amount);

        return $this->withWalletLock($tenant, function () use ($tenant, $normalizedAmount, $description, $type): WalletTransaction {
            return DB::transaction(function () use ($tenant, $normalizedAmount, $description, $type): WalletTransaction {
                $lockedTenant = Tenant::query()
                    ->whereKey($tenant->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $newBalance = round((float) $lockedTenant->wallet_balance + $normalizedAmount, 2);

                $lockedTenant->wallet_balance = number_format($newBalance, 2, '.', '');
                $lockedTenant->save();

                $transaction = WalletTransaction::withoutGlobalScope('tenant')->forceCreate([
                    'tenant_id' => $lockedTenant->getKey(),
                    'type' => $type,
                    'amount' => number_format($normalizedAmount, 2, '.', ''),
                    'balance_after' => number_format($newBalance, 2, '.', ''),
                    'description' => $description,
                ]);

                $tenant->wallet_balance = $lockedTenant->wallet_balance;

                return $transaction;
            });
        });
    }

    /**
     * Atomically debit a tenant's prepaid wallet balance.
     *
     * @throws InsufficientWalletBalanceException
     */
    public function debit(
        Tenant $tenant,
        float|string $amount,
        string $description,
        string $type = WalletTransaction::TYPE_DEBIT,
        bool $allowNegative = false
    ): WalletTransaction {
        $normalizedAmount = $this->normalizePositiveAmount($amount);

        return $this->withWalletLock($tenant, function () use ($tenant, $normalizedAmount, $description, $type, $allowNegative): WalletTransaction {
            return DB::transaction(function () use ($tenant, $normalizedAmount, $description, $type, $allowNegative): WalletTransaction {
                $lockedTenant = Tenant::query()
                    ->whereKey($tenant->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $currentBalance = round((float) $lockedTenant->wallet_balance, 2);

                if (! $allowNegative && $currentBalance < $normalizedAmount) {
                    throw new InsufficientWalletBalanceException(
                        sprintf(
                            'Insufficient wallet balance for tenant #%d. Required: %.2f, Available: %.2f.',
                            $lockedTenant->getKey(),
                            $normalizedAmount,
                            $currentBalance
                        )
                    );
                }

                $newBalance = round($currentBalance - $normalizedAmount, 2);

                $lockedTenant->wallet_balance = number_format($newBalance, 2, '.', '');
                $lockedTenant->save();

                $transaction = WalletTransaction::withoutGlobalScope('tenant')->forceCreate([
                    'tenant_id' => $lockedTenant->getKey(),
                    'type' => $type,
                    'amount' => number_format($normalizedAmount, 2, '.', ''),
                    'balance_after' => number_format($newBalance, 2, '.', ''),
                    'description' => $description,
                ]);

                $tenant->wallet_balance = $lockedTenant->wallet_balance;

                return $transaction;
            });
        });
    }

    /**
     * Deduct the configured per-order platform fee for an order.
     */
    public function deductOrderFee(Tenant $tenant, Order $order): ?WalletTransaction
    {
        return $this->chargeOrderFee(
            $tenant,
            sprintf('Order fee for invoice %s', $order->invoice_no)
        );
    }

    /**
     * Charge the tenant's configured per-order platform fee atomically.
     */
    public function chargeOrderFee(Tenant $tenant, ?string $description = null): ?WalletTransaction
    {
        $fee = round((float) $tenant->per_order_fee, 2);

        if ($fee <= 0) {
            return null;
        }

        return $this->debit(
            $tenant,
            $fee,
            $description ?? 'Per-order platform fee',
            WalletTransaction::TYPE_ORDER_FEE
        );
    }

    /**
     * Check whether the tenant has enough balance for an amount or their per-order fee.
     */
    public function hasSufficientBalance(Tenant $tenant, ?float $requiredAmount = null): bool
    {
        $required = round($requiredAmount ?? (float) $tenant->per_order_fee, 2);

        return round((float) $tenant->wallet_balance, 2) >= $required;
    }

    /**
     * Execute a callback inside a Redis atomic lock for the tenant's wallet.
     *
     * @template TReturn
     *
     * @param  callable(): TReturn  $callback
     * @return TReturn
     */
    protected function withWalletLock(Tenant $tenant, callable $callback): mixed
    {
        return Cache::lock("wallet_lock_tenant_{$tenant->getKey()}", 10)
            ->block(5, $callback);
    }

    /**
     * Validate and round a monetary amount to 2 decimal places.
     */
    protected function normalizePositiveAmount(float|string $amount): float
    {
        $value = round((float) $amount, 2);

        if ($value <= 0) {
            throw new InvalidArgumentException('Wallet transaction amount must be greater than zero.');
        }

        return $value;
    }
}
