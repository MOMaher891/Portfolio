<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ImageOptimizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        protected ImageOptimizationService $imageService
    ) {}

    /**
     * Display a listing of projects.
     */
    public function index(Request $request): View
    {
        $query = Project::with(['category', 'images'])->ordered();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('architectural_style', 'like', "%{$search}%");
            });
        }

        $projects = $query->paginate(12)->withQueryString();
        $categories = Category::ordered()->get();

        return view('admin.projects.index', compact('projects', 'categories'));
    }

    /**
     * Show form for creating a new project.
     */
    public function create(): View
    {
        $categories = Category::ordered()->get();
        return view('admin.projects.create', compact('categories'));
    }

    /**
     * Store a newly created project.
     */
    public function store(ProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_featured'] = $request->boolean('is_featured');

        // Handle cover image upload if present
        if ($request->hasFile('cover_image')) {
            $coverOptimized = $this->imageService->processProjectImage($request->file('cover_image'), 'projects/covers');
            $validated['cover_image'] = $coverOptimized['image_path'];
        }

        $project = Project::create($validated);

        // Process multi-images if provided
        $this->processUploadedImages($request, $project);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('success', "Project '{$project->title}' created successfully.");
    }

    /**
     * Show form for editing the project.
     */
    public function edit(Project $project): View
    {
        $project->load(['category', 'images']);
        $categories = Category::ordered()->get();

        return view('admin.projects.edit', compact('project', 'categories'));
    }

    /**
     * Update the specified project.
     */
    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_featured'] = $request->boolean('is_featured');

        // Handle cover image replacement
        if ($request->hasFile('cover_image')) {
            if ($project->cover_image) {
                $this->imageService->deleteImage($project->cover_image);
            }
            $coverOptimized = $this->imageService->processProjectImage($request->file('cover_image'), 'projects/covers');
            $validated['cover_image'] = $coverOptimized['image_path'];
        }

        $project->update($validated);

        // Update existing images (type, caption, sort_order)
        if ($request->has('existing_images')) {
            foreach ($request->input('existing_images', []) as $imageId => $imageData) {
                ProjectImage::where('id', $imageId)
                    ->where('project_id', $project->id)
                    ->update([
                        'type' => $imageData['type'] ?? 'gallery',
                        'caption' => $imageData['caption'] ?? null,
                        'sort_order' => (int) ($imageData['sort_order'] ?? 0),
                    ]);
            }
        }

        // Process newly uploaded multi-images
        $this->processUploadedImages($request, $project);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified project.
     */
    public function destroy(Project $project): RedirectResponse
    {
        // Delete all images from storage
        foreach ($project->images as $img) {
            $this->imageService->deleteImage($img->image_path, $img->thumbnail_path);
        }

        if ($project->cover_image) {
            $this->imageService->deleteImage($project->cover_image);
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    /**
     * AJAX quick toggle for project published status.
     */
    public function toggleStatus(Project $project): JsonResponse
    {
        $project->is_published = !$project->is_published;
        $project->save();

        return response()->json([
            'success' => true,
            'is_published' => $project->is_published,
            'message' => $project->is_published ? 'Project is now Published' : 'Project moved to Draft',
        ]);
    }

    /**
     * AJAX quick toggle for project featured status.
     */
    public function toggleFeatured(Project $project): JsonResponse
    {
        $project->is_featured = !$project->is_featured;
        $project->save();

        return response()->json([
            'success' => true,
            'is_featured' => $project->is_featured,
            'message' => $project->is_featured ? 'Project marked as Featured' : 'Removed from Featured',
        ]);
    }

    /**
     * AJAX delete a single image from project.
     */
    public function deleteImage(ProjectImage $image): JsonResponse
    {
        $this->imageService->deleteImage($image->image_path, $image->thumbnail_path);
        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image removed successfully.',
        ]);
    }

    /**
     * AJAX reorder images.
     */
    public function reorderImages(Request $request, Project $project): JsonResponse
    {
        $order = $request->input('order', []);
        foreach ($order as $index => $imageId) {
            ProjectImage::where('id', $imageId)
                ->where('project_id', $project->id)
                ->update(['sort_order' => $index]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Image order updated.',
        ]);
    }

    /**
     * Helper to process uploaded multi-images.
     */
    protected function processUploadedImages(Request $request, Project $project): void
    {
        if (!$request->hasFile('new_images')) {
            return;
        }

        $files = $request->file('new_images');
        $types = $request->input('new_image_types', []);
        $captions = $request->input('new_image_captions', []);

        $currentMaxOrder = $project->images()->max('sort_order') ?? 0;

        foreach ($files as $index => $file) {
            if (!$file->isValid()) {
                continue;
            }

            $optimized = $this->imageService->processProjectImage($file, 'projects');
            $type = $types[$index] ?? 'gallery';
            $caption = $captions[$index] ?? null;

            $project->images()->create([
                'image_path' => $optimized['image_path'],
                'thumbnail_path' => $optimized['thumbnail_path'],
                'type' => in_array($type, ['gallery', 'before', 'after', 'floor_plan']) ? $type : 'gallery',
                'caption' => $caption,
                'sort_order' => $currentMaxOrder + $index + 1,
            ]);
        }
    }
}
