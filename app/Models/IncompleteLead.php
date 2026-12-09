<?php

namespace App\Models;

use App\Domains\Tenant\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncompleteLead extends Model
{
    use BelongsToTenant;
    use HasFactory;

    public const STATUS_ABANDONED = 'abandoned';
    public const STATUS_CALLED = 'called';
    public const STATUS_INCOMPLETE = 'incomplete';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_CONVERTED = 'converted';
    public const STATUS_DISCARDED = 'discarded';

    protected $fillable = [
        'tenant_id',
        'funnel_page_id',
        'session_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'cart_snapshot',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cart_snapshot' => 'array',
        ];
    }

    public function funnelPage(): BelongsTo
    {
        return $this->belongsTo(FunnelPage::class);
    }
}
