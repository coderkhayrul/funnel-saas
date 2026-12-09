<?php

namespace App\Http\Controllers;

use App\Domains\Order\Exceptions\InsufficientStockException;
use App\Domains\Order\Services\IncompleteLeadService;
use App\Domains\Order\Services\OrderService;
use App\Domains\Wallet\Exceptions\InsufficientWalletBalanceException;
use App\Http\Requests\Storefront\CaptureLeadRequest;
use App\Http\Requests\Storefront\CheckoutOrderRequest;
use App\Models\FunnelPage;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class StorefrontController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected IncompleteLeadService $leadService
    ) {}

    /**
     * Render the tenant's latest published funnel page on root "/".
     */
    public function home(): Response|View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        if (! $this->isStoreAvailable($tenant)) {
            return response()->view('errors.store-unavailable', ['tenant' => $tenant], 503);
        }

        $funnel = FunnelPage::query()
            ->where('tenant_id', $tenant->id)
            ->where('is_published', true)
            ->latest()
            ->first();

        if (! $funnel) {
            return view('storefront.home', [
                'tenant' => $tenant,
                'funnels' => collect(),
            ]);
        }

        return $this->renderCachedFunnel($tenant, $funnel);
    }

    /**
     * Render a published funnel page by slug from Redis full-page HTML cache.
     */
    public function show(string $slug): Response
    {
        if (! app()->bound('current_tenant')) {
            abort(404);
        }

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        if (! $this->isStoreAvailable($tenant)) {
            return response()->view('errors.store-unavailable', ['tenant' => $tenant], 503);
        }

        $funnel = FunnelPage::query()
            ->where('tenant_id', $tenant->id)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return $this->renderCachedFunnel($tenant, $funnel);
    }

    /**
     * Capture or update an abandoned checkout lead via AJAX.
     */
    public function captureLead(CaptureLeadRequest $request): JsonResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $lead = $this->leadService->captureOrUpdate(
            $tenant,
            $request->validated(),
            $request->session()->getId()
        );

        return response()->json([
            'status' => 'ok',
            'lead_id' => $lead->id,
        ]);
    }

    /**
     * Place an order from the one-step checkout form and redirect to thank-you page.
     */
    public function checkout(CheckoutOrderRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        if (! $this->isStoreAvailable($tenant)) {
            return back()
                ->withInput()
                ->with('error', 'দুঃখিত! স্টোরটি সাময়িকভাবে বন্ধ রয়েছে।');
        }

        $validated = $request->validated();

        try {
            $order = $this->orderService->placeOrder(
                $tenant,
                $validated,
                $request->session()->getId()
            );
        } catch (InsufficientStockException|InsufficientWalletBalanceException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        $funnel = ! empty($validated['funnel_page_id'])
            ? FunnelPage::query()->where('tenant_id', $tenant->id)->find((int) $validated['funnel_page_id'])
            : null;

        $slug = $funnel?->slug ?? 'order';

        return redirect()
            ->route('storefront.thank-you', [
                'slug' => $slug,
                'invoiceNo' => $order->invoice_no,
            ])
            ->with('tracking_event_id', $order->trackingEventId);
    }

    /**
     * Render the order confirmation / thank-you page.
     */
    public function thankYou(string $slug, string $invoiceNo): View
    {
        if (! app()->bound('current_tenant')) {
            abort(404);
        }

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $order = Order::query()
            ->where('tenant_id', $tenant->id)
            ->where('invoice_no', $invoiceNo)
            ->firstOrFail();

        return view('storefront.thank-you', [
            'tenant' => $tenant,
            'order' => $order,
            'slug' => $slug,
        ]);
    }

    /**
     * Return a fresh CSRF token for cached storefront pages restored from bfcache.
     */
    public function csrfToken(): JsonResponse
    {
        return response()->json(['token' => csrf_token()]);
    }

    protected function renderCachedFunnel(Tenant $tenant, FunnelPage $funnel): Response
    {
        $cacheKey = "rendered_funnel_{$tenant->id}_{$funnel->slug}";

        $cachedHtml = Cache::remember(
            $cacheKey,
            now()->addHours(24),
            function () use ($funnel, $tenant): string {
                $funnel->loadMissing('product');

                return view('storefront.funnel', [
                    'tenant' => $tenant,
                    'funnel' => $funnel,
                    'cachedPage' => true,
                ])->render();
            }
        );

        $html = str_replace('__CSRF_TOKEN__', csrf_token(), $cachedHtml);

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    protected function isStoreAvailable(Tenant $tenant): bool
    {
        if (! $tenant->is_active) {
            return false;
        }

        return round((float) $tenant->wallet_balance, 2) >= round((float) $tenant->per_order_fee, 2);
    }
}
