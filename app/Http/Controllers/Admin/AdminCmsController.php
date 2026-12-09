<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\LandingPageCmsService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCmsContactRequest;
use App\Http\Requests\Admin\UpdateCmsFeaturesRequest;
use App\Http\Requests\Admin\UpdateCmsHeroRequest;
use App\Http\Requests\Admin\UpdateCmsPricingRequest;
use App\Http\Requests\Admin\UpdateCmsTestimonialsFaqRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminCmsController extends Controller
{
    public function __construct(
        protected LandingPageCmsService $cmsService
    ) {}

    public function index(Request $request): View
    {
        $activeTab = $request->string('tab')->trim()->toString() ?: 'hero';

        return view('admin.cms.index', [
            'cms' => $this->cmsService->getAll(),
            'activeTab' => $activeTab,
        ]);
    }

    public function updateHero(UpdateCmsHeroRequest $request): RedirectResponse
    {
        $this->cmsService->updateBrandAndHero(
            $request->validated(),
            $request->file('logo_file'),
            $request->file('hero_image_file')
        );

        return redirect()
            ->route('admin.cms.index', ['tab' => 'hero'])
            ->with('success', 'Brand & Hero CMS settings updated successfully.');
    }

    public function updateFeatures(UpdateCmsFeaturesRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->cmsService->updateStepsAndFeatures(
            $validated['steps'] ?? [],
            $validated['features'] ?? []
        );

        return redirect()
            ->route('admin.cms.index', ['tab' => 'features'])
            ->with('success', 'Onboarding steps & feature cards updated successfully.');
    }

    public function updatePricing(UpdateCmsPricingRequest $request): RedirectResponse
    {
        $this->cmsService->updatePricing($request->validated());

        return redirect()
            ->route('admin.cms.index', ['tab' => 'pricing'])
            ->with('success', 'Pricing plan & calculator defaults updated successfully.');
    }

    public function updateTestimonialsFaq(UpdateCmsTestimonialsFaqRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->cmsService->updateTestimonialsAndFaq(
            $validated['testimonials'] ?? [],
            $validated['faqs'] ?? [],
            $request->file('testimonial_avatars', [])
        );

        return redirect()
            ->route('admin.cms.index', ['tab' => 'social'])
            ->with('success', 'Testimonials & FAQ items updated successfully.');
    }

    public function updateContact(UpdateCmsContactRequest $request): RedirectResponse
    {
        $this->cmsService->updateContactAndFooter($request->validated());

        return redirect()
            ->route('admin.cms.index', ['tab' => 'contact'])
            ->with('success', 'Contact, WhatsApp & Footer settings updated successfully.');
    }
}
