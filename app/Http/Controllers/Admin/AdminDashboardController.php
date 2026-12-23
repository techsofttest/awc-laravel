<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CmsSection;
use App\Models\Industry;
use App\Models\Inquiry;
use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\Service;
use App\Models\Video;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'brands' => Brand::count(),
            'cms_sections' => CmsSection::count(),
            'news' => NewsArticle::count(),
            'videos' => Video::count(),
            'services' => Service::count(),
            'industries' => Industry::count(),
            'new_inquiries' => Inquiry::where('status', 'new')->count(),
            'total_inquiries' => Inquiry::count(),
        ];

        $recentInquiries = Inquiry::latest()->take(5)->get();
        $featuredProducts = Product::with('category')->where('featured', true)->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'featuredProducts'));
    }

    public function apiDocs(): View
    {
        return view('admin.api-docs');
    }
}

