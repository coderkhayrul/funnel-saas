<?php

namespace App\Http\Controllers;

use App\Models\FunnelTemplate;
use Illuminate\Contracts\View\View;

class PublicTemplatePreviewController extends Controller
{
    /**
     * Render a direct, interactive public live preview of a funnel template on the central domain.
     */
    public function show(FunnelTemplate $funnelTemplate): View
    {
        if (app()->bound('current_tenant') || ! $funnelTemplate->is_active) {
            abort(404);
        }

        $allTemplates = FunnelTemplate::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'category', 'is_digital']);

        return view('templates.preview', [
            'template' => $funnelTemplate,
            'allTemplates' => $allTemplates,
        ]);
    }
}
