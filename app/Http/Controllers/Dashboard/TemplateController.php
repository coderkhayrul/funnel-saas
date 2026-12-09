<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Funnel\Services\FunnelService;
use App\Http\Controllers\Controller;
use App\Models\FunnelTemplate;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function __construct(
        protected FunnelService $funnelService
    ) {}

    public function index(Request $request): View
    {
        $category = $request->string('category')->trim()->toString() ?: null;

        return view('dashboard.templates.index', [
            'templates' => $this->funnelService->listTemplates($category),
            'categories' => $this->funnelService->getTemplateCategories(),
            'activeCategory' => $category,
        ]);
    }

    public function preview(FunnelTemplate $funnelTemplate): View
    {
        return view('dashboard.templates.preview', [
            'template' => $funnelTemplate,
        ]);
    }

    public function useTemplate(FunnelTemplate $funnelTemplate): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $funnelPage = $this->funnelService->cloneFromTemplate($tenant, $funnelTemplate);

        return redirect()
            ->route('dashboard.funnels.builder', $funnelPage)
            ->with('success', sprintf('"%s" টেমপ্লেট থেকে নতুন ফানেল পেজ তৈরি হয়েছে। এখন আপনার পছন্দমতো কাস্টমাইজ করুন!', $funnelTemplate->name));
    }
}
