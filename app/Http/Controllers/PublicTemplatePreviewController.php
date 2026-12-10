<?php

namespace App\Http\Controllers;

use App\Models\FunnelTemplate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicTemplatePreviewController extends Controller
{
    /**
     * Render a direct interactive public live preview (or ?embed=1 iframe) on the central domain.
     */
    public function show(Request $request, FunnelTemplate $funnelTemplate): View
    {
        if (app()->bound('current_tenant') || ! $funnelTemplate->is_active) {
            abort(404);
        }

        if ($request->boolean('embed')) {
            return view('templates.preview-embed', [
                'template' => $funnelTemplate,
            ]);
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
