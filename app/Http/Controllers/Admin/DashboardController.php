<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProjects = Project::count();
        $publishedProjects = Project::published()->count();
        $totalInquiries = Inquiry::count();
        $newInquiriesCount = Inquiry::new()->count();
        $categoriesCount = Category::count();

        $recentInquiries = Inquiry::latest()->take(5)->get();
        $recentProjects = Project::with(['category', 'images'])->latest()->take(5)->get();
        $settings = SiteSetting::allKeyed();

        return view('admin.dashboard', compact(
            'totalProjects',
            'publishedProjects',
            'totalInquiries',
            'newInquiriesCount',
            'categoriesCount',
            'recentInquiries',
            'recentProjects',
            'settings'
        ));
    }
}
