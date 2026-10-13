<?php

namespace App\Http\Controllers;

use App\Http\Requests\InquiryRequest;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioController extends Controller
{
    /**
     * Public Portfolio Homepage.
     */
    public function index(): View
    {
        $settings = SiteSetting::allKeyed();

        $categories = Category::active()
            ->ordered()
            ->withCount(['projects' => fn ($query) => $query->published()])
            ->get();

        $featuredProjects = Project::published()
            ->featured()
            ->ordered()
            ->with(['category', 'images'])
            ->take(6)
            ->get();

        $allProjects = Project::published()
            ->ordered()
            ->with(['category', 'images', 'beforeImage', 'afterImage'])
            ->get();

        // Find a project that has Before & After for interactive spotlight slider on homepage
        $spotlightProject = Project::published()
            ->whereHas('beforeImage')
            ->whereHas('afterImage')
            ->with(['category', 'beforeImage', 'afterImage'])
            ->first() ?? $allProjects->first();

        return view('portfolio.index', compact(
            'settings',
            'categories',
            'featuredProjects',
            'allProjects',
            'spotlightProject'
        ));
    }

    /**
     * Public Project Deep-Dive View.
     */
    public function project(Project $project): View
    {
        abort_if(!$project->is_published && !auth()->check(), 404);

        $project->load([
            'category',
            'images',
            'galleryImages',
            'floorPlanImages',
            'beforeImage',
            'afterImage',
        ]);

        $settings = SiteSetting::allKeyed();

        // Related projects in same category
        $relatedProjects = Project::published()
            ->where('id', '!=', $project->id)
            ->where('category_id', $project->category_id)
            ->take(3)
            ->get();

        // Pre-fill WhatsApp message URL
        $whatsappNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '201000000000');
        $architectName = $settings['architect_name'] ?? 'Arch. Designer';
        $messageText = urlencode(
            "Hello {$architectName}, I am interested in your project '{$project->title}' ({$project->location}, {$project->architectural_style}). I would like to inquire about a similar design consultation."
        );
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$messageText}";

        return view('portfolio.show', compact('project', 'settings', 'relatedProjects', 'whatsappUrl'));
    }

    /**
     * Submit consultation inquiry (AJAX or standard form).
     */
    public function storeInquiry(InquiryRequest $request): JsonResponse|RedirectResponse
    {
        $inquiry = Inquiry::create($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for your consultation request. Our architectural studio will contact you shortly.',
                'inquiry_id' => $inquiry->id,
            ]);
        }

        return back()->with('success', 'Thank you for your consultation request. Our architectural studio will contact you shortly.');
    }

    /**
     * Download the official Portfolio / Profile PDF.
     */
    public function downloadProfile(): BinaryFileResponse|RedirectResponse
    {
        $pdfPath = SiteSetting::get('portfolio_pdf_path');

        if ($pdfPath && Storage::disk('public')->exists($pdfPath)) {
            $fullPath = Storage::disk('public')->path($pdfPath);
            return response()->download($fullPath, 'Architectural_Portfolio_Profile.pdf');
        }

        return back()->with('error', 'The portfolio document is currently being updated. Please contact us directly.');
    }
}
