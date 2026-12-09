<?php

namespace App\Http\Controllers\Auth;

use App\Domains\Tenant\Middleware\IdentifyTenant;
use App\Domains\Tenant\Services\StoreOnboardingService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterMerchantRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        protected StoreOnboardingService $onboardingService
    ) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।']);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user?->is_super_admin) {
            return redirect()->route('admin.dashboard');
        }

        $tenant = $user?->tenant()->first();

        if (! $tenant && $user) {
            $tenant = \App\Models\TenantStaff::withoutGlobalScope('tenant')
                ->with('tenant')
                ->where('user_id', $user->id)
                ->first()?->tenant;
        }

        if ($tenant) {
            return redirect()->away($this->onboardingService->dashboardUrl($tenant, $request));
        }

        return redirect()->to('/');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterMerchantRequest $request): RedirectResponse
    {
        $result = $this->onboardingService->registerMerchant($request->validated());

        Auth::login($result['user']);
        $request->session()->regenerate();

        return redirect()
            ->away($this->onboardingService->dashboardUrl($result['tenant'], $request))
            ->with('success', 'অভিনন্দন! আপনার স্টোর তৈরি হয়েছে এবং ৳৫০.০০ সাইনআপ বোনাস ওয়ালেটে যোগ হয়েছে।');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $centralDomain = IdentifyTenant::matchCentralDomainForHost($request->getHost())
            ?? strtolower((string) config('app.central_domain', 'funnel-saas.localhost'));
        $scheme = $request->getScheme();
        $port = $request->getPort();
        $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';

        return redirect()->away("{$scheme}://{$centralDomain}{$portSuffix}/");
    }
}
