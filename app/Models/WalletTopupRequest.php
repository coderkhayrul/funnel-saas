<?php

namespace App\Models;

use App\Domains\Tenant\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletTopupRequest extends Model
{
    use BelongsToTenant;
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const GATEWAY_BKASH_MANUAL = 'bkash_manual';
    public const GATEWAY_NAGAD_MANUAL = 'nagad_manual';
    public const GATEWAY_UDDOKTAPAY = 'uddoktapay';

    protected $fillable = [
        'tenant_id',
        'gateway',
        'amount',
        'trx_id',
        'sender_number',
        'status',
        'admin_note',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }
}
