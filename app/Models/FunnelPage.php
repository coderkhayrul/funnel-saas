<?php

namespace App\Models;

use App\Domains\Tenant\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FunnelPage extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'product_id',
        'funnel_template_id',
        'title',
        'slug',
        'blocks',
        'bundle_offers',
        'theme_colors',
        'is_digital',
        'is_published',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'bundle_offers' => 'array',
            'theme_colors' => 'array',
            'is_digital' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(FunnelTemplate::class, 'funnel_template_id');
    }

    public function incompleteLeads(): HasMany
    {
        return $this->hasMany(IncompleteLead::class);
    }
}
