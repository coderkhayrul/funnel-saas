<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FunnelTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'preview_image',
        'thumbnail_url',
        'preview_image_url',
        'theme_colors',
        'default_blocks',
        'default_bundles',
        'is_digital',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'theme_colors' => 'array',
            'default_blocks' => 'array',
            'default_bundles' => 'array',
            'is_digital' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function funnelPages(): HasMany
    {
        return $this->hasMany(FunnelPage::class);
    }
}
