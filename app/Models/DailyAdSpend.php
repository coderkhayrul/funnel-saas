<?php

namespace App\Models;

use App\Domains\Tenant\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyAdSpend extends Model
{
    use BelongsToTenant;
    use HasFactory;

    public const PLATFORM_META = 'meta';
    public const PLATFORM_TIKTOK = 'tiktok';
    public const PLATFORM_GOOGLE = 'google';

    protected $fillable = [
        'tenant_id',
        'spend_date',
        'platform',
        'usd_amount',
        'exchange_rate',
        'bdt_amount',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'spend_date' => 'date',
            'usd_amount' => 'decimal:2',
            'exchange_rate' => 'decimal:2',
            'bdt_amount' => 'decimal:2',
        ];
    }
}
