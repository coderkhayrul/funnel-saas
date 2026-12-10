<?php

namespace App\Domains\Billing\Adapters;

use App\Domains\Billing\Contracts\PaymentGatewayInterface;
use App\Models\Tenant;
use App\Models\WalletTopupRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class UddoktaPayAdapter implements PaymentGatewayInterface
{
    /**
     * Validate webhook authenticity when live mode or an API key is configured.
     */
    public function verifyWebhookSignature(Request $request): bool
    {
        $apiKey = trim((string) config('services.uddoktapay.api_key', ''));
        $isSandbox = (bool) config('services.uddoktapay.sandbox', true);

        if ($isSandbox && $apiKey === '') {
            return true;
        }

        if ($apiKey === '') {
            return false;
        }

        $providedKey = trim((string) ($request->header('RT-UDDOKTAPAY-API-KEY') ?: $request->header('X-Webhook-Signature', '')));

        return $providedKey !== '' && hash_equals($apiKey, $providedKey);
    }
    /**
     * Create a pending UddoktaPay top-up request and return the checkout redirect URL.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function initiateTopup(Tenant $tenant, float $amount, array $payload = []): array
    {
        $reference = 'UDD-' . Str::upper(Str::random(10));

        $topupRequest = WalletTopupRequest::withoutGlobalScope('tenant')->forceCreate([
            'tenant_id' => $tenant->id,
            'gateway' => WalletTopupRequest::GATEWAY_UDDOKTAPAY,
            'amount' => number_format($amount, 2, '.', ''),
            'trx_id' => $reference,
            'sender_number' => $tenant->user?->phone,
            'status' => WalletTopupRequest::STATUS_PENDING,
        ]);

        $apiKey = (string) config('services.uddoktapay.api_key', '');
        $isSandbox = (bool) config('services.uddoktapay.sandbox', true);

        if ($apiKey !== '' && ! $isSandbox) {
            $baseUrl = rtrim((string) config('services.uddoktapay.base_url'), '/');

            $response = Http::withHeaders([
                'RT-UDDOKTAPAY-API-KEY' => $apiKey,
                'Accept' => 'application/json',
            ])->timeout(15)->post("{$baseUrl}/checkout-v2", [
                'full_name' => $tenant->user?->name ?? $tenant->store_name,
                'email' => $tenant->user?->email ?? 'merchant@example.com',
                'amount' => (string) number_format($amount, 2, '.', ''),
                'metadata' => [
                    'tenant_id' => $tenant->id,
                    'topup_request_id' => $topupRequest->id,
                    'reference' => $reference,
                ],
                'redirect_url' => $payload['redirect_url'] ?? route('dashboard.wallet.uddoktapay.callback', ['topupRequest' => $topupRequest->id]),
                'cancel_url' => $payload['cancel_url'] ?? route('dashboard.wallet.index'),
                'webhook_url' => $payload['webhook_url'] ?? route('dashboard.wallet.uddoktapay.webhook', ['topupRequest' => $topupRequest->id]),
            ]);

            if (! $response->successful() || empty($response->json('payment_url'))) {
                throw new RuntimeException('Unable to initiate UddoktaPay checkout session.');
            }

            return [
                'status' => 'redirect',
                'topup_request' => $topupRequest,
                'payment_url' => (string) $response->json('payment_url'),
            ];
        }

        return [
            'status' => 'redirect',
            'topup_request' => $topupRequest,
            'payment_url' => route('dashboard.wallet.uddoktapay.sandbox', $topupRequest),
        ];
    }

    /**
     * Verify an UddoktaPay payment callback or sandbox payload.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function verifyTopup(array $payload): array
    {
        $apiKey = (string) config('services.uddoktapay.api_key', '');
        $isSandbox = (bool) config('services.uddoktapay.sandbox', true);

        if (! $isSandbox) {
            if ($apiKey === '' || empty($payload['invoice_id'])) {
                return [
                    'verified' => false,
                    'status' => 'FAILED',
                    'trx_id' => null,
                    'sender_number' => null,
                ];
            }

            $baseUrl = rtrim((string) config('services.uddoktapay.base_url'), '/');

            $response = Http::withHeaders([
                'RT-UDDOKTAPAY-API-KEY' => $apiKey,
                'Accept' => 'application/json',
            ])->timeout(15)->post("{$baseUrl}/verify-payment", [
                'invoice_id' => $payload['invoice_id'],
            ]);

            $data = $response->json() ?? [];
            $completed = $response->successful() && strtoupper((string) ($data['status'] ?? '')) === 'COMPLETED';

            return [
                'verified' => $completed,
                'status' => (string) ($data['status'] ?? 'FAILED'),
                'trx_id' => $data['transaction_id'] ?? ($payload['invoice_id'] ?? null),
                'sender_number' => $data['sender_number'] ?? null,
            ];
        }

        $completed = strtoupper((string) ($payload['status'] ?? '')) === 'COMPLETED';

        return [
            'verified' => $completed,
            'status' => $completed ? 'COMPLETED' : 'FAILED',
            'trx_id' => $payload['transaction_id'] ?? ($payload['trx_id'] ?? null),
            'sender_number' => $payload['sender_number'] ?? null,
        ];
    }
}
