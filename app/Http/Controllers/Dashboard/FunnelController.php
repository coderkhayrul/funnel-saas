<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Funnel\Services\FunnelService;
use App\Http\Controllers\Controller;
use App\Models\FunnelPage;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FunnelController extends Controller
{
    public function __construct(
        protected FunnelService $funnelService
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', FunnelPage::class);

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $scheme = $request->getScheme();
        $host = $request->getHttpHost();

        return view('dashboard.funnels.index', [
            'funnels' => $this->funnelService->listFunnelsForTenant($tenant),
            'baseStoreUrl' => "{$scheme}://{$host}",
        ]);
    }

    public function preview(FunnelPage $funnelPage): View
    {
        $this->authorize('view', $funnelPage);

        $funnelPage->loadMissing('product');

        return view('dashboard.funnels.preview', [
            'funnel' => $funnelPage,
        ]);
    }

    public function togglePublish(FunnelPage $funnelPage): RedirectResponse
    {
        $this->authorize('update', $funnelPage);

        $updated = $this->funnelService->togglePublish($funnelPage);

        $message = $updated->is_published
            ? 'ফানেল পেজটি পাবলিশ করা হয়েছে।'
            : 'ফানেল পেজটি ড্রাফটে রাখা হয়েছে।';

        return redirect()
            ->route('dashboard.funnels.index')
            ->with('success', $message);
    }

    public function destroy(FunnelPage $funnelPage): RedirectResponse
    {
        $this->authorize('delete', $funnelPage);

        $this->funnelService->deleteFunnel($funnelPage);

        return redirect()
            ->route('dashboard.funnels.index')
            ->with('success', 'ফানেল পেজটি ডিলিট করা হয়েছে।');
    }
}
