<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\AdminTemplateService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAdminTemplateRequest;
use App\Models\FunnelTemplate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminTemplateController extends Controller
{
    public function __construct(
        protected AdminTemplateService $templateService
    ) {}

    public function index(): View
    {
        return view('admin.templates.index', [
            'templates' => $this->templateService->listAll(),
        ]);
    }

    public function toggleActive(FunnelTemplate $funnelTemplate): RedirectResponse
    {
        $updated = $this->templateService->toggleActive($funnelTemplate);

        return back()->with('success', sprintf('Template "%s" status updated.', $updated->name));
    }

    public function edit(FunnelTemplate $funnelTemplate): View
    {
        return view('admin.templates.edit', [
            'template' => $funnelTemplate,
        ]);
    }

    public function update(UpdateAdminTemplateRequest $request, FunnelTemplate $funnelTemplate): RedirectResponse
    {
        $updated = $this->templateService->updateTemplate(
            $funnelTemplate,
            $request->validated(),
            $request->file('thumbnail'),
            $request->file('preview_image')
        );

        return redirect()
            ->route('admin.templates.index')
            ->with('success', sprintf('Template "%s" updated.', $updated->name));
    }
}
