<?php

namespace App\Domains\Admin\Services;

use App\Models\FunnelTemplate;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

        Cache::forget(LandingPageCmsService::CACHE_KEY);

        return $funnelTemplate->fresh();
    }

    /**
     * Update a platform funnel template configuration and uploaded visuals atomically.
     *
     * @param  array<string, mixed>  $validated
     */
    public function updateTemplate(
        FunnelTemplate $funnelTemplate,
        array $validated,
        ?UploadedFile $thumbnailFile = null,
        ?UploadedFile $previewImageFile = null
    ): FunnelTemplate {
        $updated = DB::transaction(function () use ($funnelTemplate, $validated, $thumbnailFile, $previewImageFile): FunnelTemplate {
            $blocks = json_decode((string) $validated['default_blocks_json'], true);
            $blocks = is_array($blocks) ? array_values($blocks) : ($funnelTemplate->default_blocks ?? []);

            $thumbnailUrl = $funnelTemplate->thumbnail_url ?: $funnelTemplate->preview_image;
            if ($thumbnailFile instanceof UploadedFile) {
                $thumbnailUrl = $this->storeTemplateImage($thumbnailFile, 'templates/thumbnails');
            }

            $previewImageUrl = $funnelTemplate->preview_image_url;
            if ($previewImageFile instanceof UploadedFile) {
                $previewImageUrl = $this->storeTemplateImage($previewImageFile, 'templates/previews');

                foreach ($blocks as &$block) {
                    if (in_array($block['type'] ?? '', ['hero_split', 'hero_video'], true)) {
                        $block['demo_image'] = $previewImageUrl;
                    }
                }
                unset($block);
            }

            $funnelTemplate->update([
                'name' => $validated['name'],
                'category' => $validated['category'],
                'thumbnail_url' => $thumbnailUrl,
                'preview_image' => $thumbnailUrl ?: $previewImageUrl,
                'preview_image_url' => $previewImageUrl,
                'is_digital' => (bool) ($validated['is_digital'] ?? false),
                'is_active' => (bool) ($validated['is_active'] ?? false),
                'theme_colors' => json_decode((string) $validated['theme_colors_json'], true),
                'default_blocks' => $blocks,
            ]);

            return $funnelTemplate->fresh();
        });

        Cache::forget(LandingPageCmsService::CACHE_KEY);

        return $updated;
    }

    protected function storeTemplateImage(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
        $stored = $file->storeAs($directory, Str::uuid() . '.' . $extension, 'public');

        return 'storage/' . ltrim((string) $stored, '/');
    }
}
