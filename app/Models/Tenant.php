<?php

namespace App\Models;

use App\Domains\Tenant\Middleware\IdentifyTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'subdomain',
        'custom_domain',
        'custom_domain_status',
        'custom_domain_verified_at',
        'per_order_fee',
        'tracking_config',
        'courier_config',
        'sms_config',
        'is_active',
    ];

    /**
     * Hide encrypted API credentials from serialization and browser props.
     *
     * @var list<string>
     */
    protected $hidden = [
        'courier_config',
        'tracking_config',
        'sms_config',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wallet_balance' => 'decimal:2',
            'per_order_fee' => 'decimal:2',
            'custom_domain_verified_at' => 'datetime',
            'tracking_config' => 'encrypted:array',
            'courier_config' => 'encrypted:array',
            'sms_config' => 'encrypted:array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Invalidate cached tenant host entries when the tenant record changes.
     */
    protected static function booted(): void
    {
        $clearOriginalHosts = static function (Tenant $tenant): void {
            IdentifyTenant::forgetHostCache($tenant);

            $originalSubdomain = $tenant->getOriginal('subdomain');
            $originalCustomDomain = $tenant->getOriginal('custom_domain');

            if (is_string($originalSubdomain) && $originalSubdomain !== '') {
                $originalSubdomain = strtolower($originalSubdomain);
                foreach (IdentifyTenant::centralDomains() as $centralDomain) {
                    Cache::forget("tenant_host_{$originalSubdomain}.{$centralDomain}");
                }
            }

            if (is_string($originalCustomDomain) && $originalCustomDomain !== '') {
                $normalized = strtolower($originalCustomDomain);
                Cache::forget("tenant_host_{$normalized}");
                Cache::forget("tenant_host_www.{$normalized}");
            }
        };

        static::saved($clearOriginalHosts);
        static::deleted($clearOriginalHosts);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function funnelPages(): HasMany
    {
        return $this->hasMany(FunnelPage::class);
    }

    public function incompleteLeads(): HasMany
    {
        return $this->hasMany(IncompleteLead::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function dailyAdSpends(): HasMany
    {
        return $this->hasMany(DailyAdSpend::class);
    }

    public function staffMembers(): HasMany
    {
        return $this->hasMany(TenantStaff::class);
    }
}
