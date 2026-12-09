<?php

namespace App\Domains\Tenant\Services;

use App\Domains\Catalog\Services\ProductService;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class IntegrationSettingsService
{
    public function __construct(
        protected ProductService $productService
    ) {}

    /**
     * Save encrypted courier API credentials and sandbox toggle for the tenant.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateCourierConfig(Tenant $tenant, array $data): Tenant
    {
        return DB::transaction(function () use ($tenant, $data): Tenant {
            $tenant->update([
                'courier_config' => [
                    'sandbox_mode' => (bool) ($data['sandbox_mode'] ?? false),
                    'default_courier' => (string) ($data['default_courier'] ?? 'steadfast'),
                    'steadfast' => [
                        'api_key' => trim((string) ($data['steadfast_api_key'] ?? '')),
                        'secret_key' => trim((string) ($data['steadfast_secret_key'] ?? '')),
                    ],
                    'pathao' => [
                        'client_id' => trim((string) ($data['pathao_client_id'] ?? '')),
                        'client_secret' => trim((string) ($data['pathao_client_secret'] ?? '')),
                        'username' => trim((string) ($data['pathao_username'] ?? '')),
                        'password' => trim((string) ($data['pathao_password'] ?? '')),
                        'store_id' => trim((string) ($data['pathao_store_id'] ?? '')),
                    ],
                    'redx' => [
                        'access_token' => trim((string) ($data['redx_access_token'] ?? '')),
                    ],
                ],
            ]);

            return $tenant->fresh();
        });
    }

    /**
     * Save encrypted tracking pixels and CAPI credentials, then purge storefront HTML caches.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateTrackingConfig(Tenant $tenant, array $data): Tenant
    {
        $updated = DB::transaction(function () use ($tenant, $data): Tenant {
            $tenant->update([
                'tracking_config' => [
                    'meta_pixel_id' => trim((string) ($data['meta_pixel_id'] ?? '')),
                    'meta_capi_token' => trim((string) ($data['meta_capi_token'] ?? '')),
                    'meta_test_event_code' => trim((string) ($data['meta_test_event_code'] ?? '')),
                    'tiktok_pixel_id' => trim((string) ($data['tiktok_pixel_id'] ?? '')),
                    'tiktok_access_token' => trim((string) ($data['tiktok_access_token'] ?? '')),
                    'ga4_measurement_id' => trim((string) ($data['ga4_measurement_id'] ?? '')),
                    'ga4_api_secret' => trim((string) ($data['ga4_api_secret'] ?? '')),
                ],
            ]);

            return $tenant->fresh();
        });

        $this->productService->purgeTenantFunnelCaches((int) $updated->id);

        return $updated;
    }

    /**
     * Save encrypted SMS & WhatsApp notification gateway settings.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSmsConfig(Tenant $tenant, array $data): Tenant
    {
        return DB::transaction(function () use ($tenant, $data): Tenant {
            $tenant->update([
                'sms_config' => [
                    'provider' => (string) ($data['provider'] ?? 'sandbox'),
                    'api_key' => trim((string) ($data['api_key'] ?? '')),
                    'sender_id' => trim((string) ($data['sender_id'] ?? '')),
                    'auto_confirm_sms' => (bool) ($data['auto_confirm_sms'] ?? false),
                    'auto_confirm_whatsapp' => (bool) ($data['auto_confirm_whatsapp'] ?? false),
                ],
            ]);

            return $tenant->fresh();
        });
    }
}
