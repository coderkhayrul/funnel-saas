<?php

namespace App\Domains\Admin\Services;

use App\Models\FunnelTemplate;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AdminTemplateService
{
    /**
     * List all platform funnel templates ordered by ID.
     *
     * @return Collection<int, FunnelTemplate>
     */
    public function listAll(): Collection
    {
        return FunnelTemplate::query()->orderBy('id')->get();
    }

    /**
     * Toggle template availability in the central template gallery.
     */
    public function toggleActive(FunnelTemplate $funnelTemplate): FunnelTemplate
    {
        $funnelTemplate->update([
            'is_active' => ! $funnelTemplate->is_active,
        ]);

        return $funnelTemplate->fresh();
    }

    /**
     * Update a platform funnel template configuration atomically.
     *
     * @param  array<string, mixed>  $validated
     */
    public function updateTemplate(FunnelTemplate $funnelTemplate, array $validated): FunnelTemplate
    {
        return DB::transaction(function () use ($funnelTemplate, $validated): FunnelTemplate {
            $funnelTemplate->update([
                'name' => $validated['name'],
                'category' => $validated['category'],
                'is_digital' => (bool) ($validated['is_digital'] ?? false),
                'is_active' => (bool) ($validated['is_active'] ?? false),
                'theme_colors' => json_decode((string) $validated['theme_colors_json'], true),
                'default_blocks' => json_decode((string) $validated['default_blocks_json'], true),
            ]);

            return $funnelTemplate->fresh();
        });
    }
}
