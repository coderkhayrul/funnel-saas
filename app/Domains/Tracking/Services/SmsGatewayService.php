<?php

namespace App\Domains\Tracking\Services;

use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SmsGatewayService
{
    /**
     * Send order confirmation SMS / WhatsApp alert according to tenant settings.
     */
    public function sendOrderConfirmation(Tenant $tenant, Order $order): void
    {
        $config = $tenant->sms_config ?? [];
        $provider = (string) ($config['provider'] ?? 'sandbox');
        $autoSms = (bool) ($config['auto_confirm_sms'] ?? true);
        $autoWhatsapp = (bool) ($config['auto_confirm_whatsapp'] ?? false);

        $message = sprintf(
            'ধন্যবাদ %s! আপনার অর্ডার %s (৳%s) সফলভাবে গৃহীত হয়েছে। - %s',
            $order->customer_name,
            $order->invoice_no,
            number_format((float) $order->total_amount, 0),
            $tenant->store_name
        );

        if ($autoSms) {
            $this->dispatchSms($provider, $config, $order->customer_phone, $message);
        }

        if ($autoWhatsapp) {
            Log::info('WhatsApp order confirmation dispatched', [
                'tenant_id' => $tenant->id,
                'invoice_no' => $order->invoice_no,
                'phone' => $order->customer_phone,
                'message' => $message,
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $config
     */
    protected function dispatchSms(string $provider, array $config, string $phone, string $message): void
    {
        $apiKey = trim((string) ($config['api_key'] ?? ''));
        $senderId = trim((string) ($config['sender_id'] ?? ''));

        if ($provider === 'sandbox' || $apiKey === '') {
            Log::info('SMS Sandbox Dispatch', [
                'provider' => $provider,
                'phone' => $phone,
                'message' => $message,
            ]);

            return;
        }

        try {
            if ($provider === 'bulksmsbd') {
                $response = Http::timeout(10)->get('http://bulksmsbd.net/api/smsapi', [
                    'api_key' => $apiKey,
                    'type' => 'text',
                    'number' => $phone,
                    'senderid' => $senderId,
                    'message' => $message,
                ]);

                if ($response->failed()) {
                    Log::warning('BulkSMSBD dispatch failed', [
                        'status' => $response->status(),
                    ]);
                }

                return;
            }

            if ($provider === 'greenweb') {
                $response = Http::timeout(10)->asForm()->post('http://api.greenweb.com.bd/api.php', [
                    'token' => $apiKey,
                    'to' => $phone,
                    'message' => $message,
                ]);

                if ($response->failed()) {
                    Log::warning('GreenWeb SMS dispatch failed', [
                        'status' => $response->status(),
                    ]);
                }
            }
        } catch (Throwable $exception) {
            Log::warning('SMS gateway request exception', [
                'provider' => $provider,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
