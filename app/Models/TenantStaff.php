<?php

namespace App\Models;

use App\Domains\Tenant\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantStaff extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $table = 'tenant_staff';

    public const ROLE_MANAGER = 'manager';
    public const ROLE_MODERATOR = 'moderator';

    public const AVAILABLE_PERMISSIONS = [
        'manage_orders' => 'Manage Orders & Courier',
        'manage_leads' => 'Incomplete Leads Recovery',
        'manage_products' => 'Products, Templates & Funnels',
        'view_analytics' => 'Profit & ROAS Analytics',
        'manage_settings' => 'Integrations & Store Settings',
    ];

    protected $fillable = [
        'tenant_id',
        'user_id',
        'role',
        'permissions',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
