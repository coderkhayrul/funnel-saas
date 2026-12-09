<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FunnelTemplate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminTemplateController extends Controller
{
    public function index(): View
    {
        return view('admin.templates.index', [
            'templates' => FunnelTemplate::query()->orderBy('id')->get(),
        ]);
    }

    public function toggleActive(FunnelTemplate $funnelTemplate): RedirectResponse
    {
        $funnelTemplate->update(['is_active' => ! $funnelTemplate->is_active]);

        return back()->with('success', sprintf('Template "%s" status updated.', $funnelTemplate->name));
    }

    public function edit(FunnelTemplate $funnelTemplate): View
    {
        return view('admin.templates.edit', [
            'template' => $funnelTemplate,
        ]);
    }

    public function update(Request $request, FunnelTemplate $funnelTemplate): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'is_digital' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'theme_colors_json' => ['required', 'json'],
            'default_blocks_json' => ['required', 'json'],
        ]);

        $funnelTemplate->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'is_digital' => (bool) ($validated['is_digital'] ?? false),
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'theme_colors' => json_decode($validated['theme_colors_json'], true),
            'default_blocks' => json_decode($validated['default_blocks_json'], true),
        ]);

        return redirect()
            ->route('admin.templates.index')
            ->with('success', sprintf('Template "%s" updated.', $funnelTemplate->name));
    }
}
