<?php

namespace App\Domains\Admin\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SystemConfigService
{
    public const CACHE_KEY = 'platform_system_settings_v1';

    /**
     * @return array<string, string>
     */
    public function defaults(): array
    {
        return [
            'default_signup_bonus' => '50.00',
            'default_per_order_fee' => '1.00',
            'bkash_send_money_number' => '01700-000000',
            'nagad_send_money_number' => '01800-000000',
            'central_fraud_api_key' => '',
            'blacklisted_phones' => '',
        ];
    }

    /**
     * Retrieve all global platform settings merged with sensible defaults.
     *
     * @return array<string, string>
     */
    public function allSettings(): array
    {
        $stored = Cache::remember(self::CACHE_KEY, now()->addHour(), function (): array {
            return SystemSetting::query()
                ->get()
                ->mapWithKeys(fn (SystemSetting $s): array => [$s->key => (string) ($s->value ?? '')])
                ->all();
        });

        return array_merge($this->defaults(), $stored);
    }

    /**
     * Persist updated platform configuration keys encrypted at rest.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSettings(array $data): void
    {
        $groups = [
            'default_signup_bonus' => 'billing',
            'default_per_order_fee' => 'billing',
            'bkash_send_money_number' => 'billing',
            'nagad_send_money_number' => 'billing',
            'central_fraud_api_key' => 'fraud',
            'blacklisted_phones' => 'fraud',
        ];

        DB::transaction(function () use ($data, $groups): void {
            foreach ($groups as $key => $group) {
                if (array_key_exists($key, $data)) {
                    SystemSetting::query()->updateOrCreate(
                        ['key' => $key],
                        [
                            'value' => trim((string) ($data[$key] ?? '')),
                            'group' => $group,
                        ]
                    );
                }
            }
        });

        Cache::forget(self::CACHE_KEY);
    }

    public function isPhoneBlacklisted(string $phone): bool
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '8801') && strlen($digits) === 13) {
            $digits = substr($digits, 2);
        }

        $settings = $this->allSettings();
        $list = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $settings['blacklisted_phones'] ?? '') ?: []));

        return in_array($digits, $list, true);
    }
}
