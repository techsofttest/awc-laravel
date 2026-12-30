<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BannerSlide;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CmsSection;
use App\Models\Industry;
use App\Models\Inquiry;
use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\ResourceItem;
use App\Models\SeoPage;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class FrontendApiController extends Controller
{
    /**
     * Aggregated home payload for Next.js HomePage.
     */
    public function home(): JsonResponse
    {
        $settings = SiteSetting::all()->pluck('value', 'key');
        $cmsSections = CmsSection::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('slug');

        return response()->json([
            'status' => 'success',
            'data' => [
                'settings' => $settings,
                'cms_sections' => $cmsSections,
                'banners' => BannerSlide::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
                'categories' => Category::where('is_active', true)
                    ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
                    ->orderBy('sort_order')
                    ->get(),
                'products' => Product::with(['category:id,name,slug', 'brand:id,name,slug'])
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(),
                'brands' => Brand::where('is_active', true)->orderBy('sort_order')->get(),
                'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
                'industries' => Industry::where('is_active', true)->orderBy('sort_order')->get(),
                'news' => NewsArticle::where('is_published', true)->orderBy('sort_order')->get(),
                'videos' => Video::where('is_active', true)->orderBy('sort_order')->get(),
            ],
        ]);
    }

    public function banners(): JsonResponse
    {
        $banners = BannerSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $banners,
        ]);
    }

    public function settings(): JsonResponse
    {
        $all = SiteSetting::all();
        $settings = $all->groupBy('group')->map(
            fn ($items) => $items->pluck('value', 'key')
        );

        return response()->json([
            'status' => 'success',
            'data' => $settings,
            'flat' => $all->pluck('value', 'key'),
        ]);
    }

    public function cms(): JsonResponse
    {
        $sections = CmsSection::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('slug');

        return response()->json(['status' => 'success', 'data' => $sections]);
    }

    public function cmsShow(string $slug): JsonResponse
    {
        $section = CmsSection::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return response()->json(['status' => 'success', 'data' => $section]);
    }

    public function products(Request $request): JsonResponse
    {
        $query = Product::with(['category:id,name,slug,matching_category', 'brand:id,name,slug'])
            ->where('is_active', true);

        if ($category = $request->query('category')) {
            if (strtolower($category) !== 'all products') {
                $query->whereHas('category', function ($q) use ($category) {
                    $q->where('name', $category)
                        ->orWhere('slug', $category)
                        ->orWhere('matching_category', $category);
                });
            }
        }

        if ($brand = $request->query('brand')) {
            if (strtolower($brand) !== 'all') {
                $query->whereHas('brand', fn ($q) => $q->where('name', $brand)->orWhere('slug', $brand));
            }
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('application', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($availability = $request->query('availability')) {
            $query->where('availability', $availability);
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        $sort = $request->query('sort', 'sort_order');
        match ($sort) {
            'name' => $query->orderBy('name'),
            'capacity' => $query->orderBy('capacity'),
            'newest' => $query->latest(),
            default => $query->orderBy('sort_order'),
        };

        $products = $query->get();

        return response()->json([
            'status' => 'success',
            'count' => $products->count(),
            'data' => $products,
        ]);
    }

    public function productShow(string $idOrSlug): JsonResponse
    {
        $product = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->where(function ($q) use ($idOrSlug) {
                $q->where('id', $idOrSlug)
                    ->orWhere('slug', $idOrSlug)
                    ->orWhere('code', $idOrSlug);
            })
            ->firstOrFail();

        $related = Product::with(['category:id,name,slug,matching_category', 'brand:id,name,slug'])
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->orderBy('sort_order')
            ->take(10)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $product,
            'related' => $related,
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = Category::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return response()->json(['status' => 'success', 'data' => $categories]);
    }

    public function categoryShow(string $idOrSlug): JsonResponse
    {
        $category = Category::where('is_active', true)
            ->where(fn ($q) => $q->where('id', $idOrSlug)->orWhere('slug', $idOrSlug))
            ->firstOrFail();

        return response()->json(['status' => 'success', 'data' => $category]);
    }

    public function seo(): JsonResponse
    {
        $pages = SeoPage::all()->keyBy('page_key');

        return response()->json(['status' => 'success', 'data' => $pages]);
    }

    public function seoShow(string $pageKey): JsonResponse
    {
        $page = SeoPage::where('page_key', $pageKey)->firstOrFail();

        return response()->json(['status' => 'success', 'data' => $page]);
    }

    public function brands(): JsonResponse
    {
        $brands = Brand::where('is_active', true)->orderBy('sort_order')->get();

        return response()->json(['status' => 'success', 'data' => $brands]);
    }

    public function services(): JsonResponse
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();

        return response()->json(['status' => 'success', 'data' => $services]);
    }

    public function serviceShow(string $idOrSlug): JsonResponse
    {
        $service = Service::where('is_active', true)
            ->where(fn ($q) => $q->where('id', $idOrSlug)->orWhere('slug', $idOrSlug))
            ->firstOrFail();

        return response()->json(['status' => 'success', 'data' => $service]);
    }

    public function industries(): JsonResponse
    {
        $industries = Industry::where('is_active', true)->orderBy('sort_order')->get();

        return response()->json(['status' => 'success', 'data' => $industries]);
    }

    public function news(): JsonResponse
    {
        $articles = NewsArticle::where('is_published', true)->orderBy('sort_order')->get();

        return response()->json(['status' => 'success', 'data' => $articles]);
    }

    public function newsShow(string $idOrSlug): JsonResponse
    {
        $article = NewsArticle::where('is_published', true)
            ->where(fn ($q) => $q->where('id', $idOrSlug)->orWhere('slug', $idOrSlug))
            ->firstOrFail();

        return response()->json(['status' => 'success', 'data' => $article]);
    }

    public function videos(): JsonResponse
    {
        $videos = Video::where('is_active', true)->orderBy('sort_order')->get();

        return response()->json(['status' => 'success', 'data' => $videos]);
    }

    public function resources(): JsonResponse
    {
        $resources = ResourceItem::where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return response()->json(['status' => 'success', 'data' => $resources]);
    }

    public function storeInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'product_code' => ['nullable', 'string', 'max:80'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $inquiry = Inquiry::create($validated);

        $recipient = SiteSetting::where('key', 'contact_email')->value('value')
            ?: config('mail.from.address');

        if ($recipient && config('mail.mailers.smtp.username')) {
            try {
                $body = "New Inquiry / Quote Request from AWC Website\n\n"
                    . "Name: {$inquiry->name}\n"
                    . "Email: {$inquiry->email}\n"
                    . ($inquiry->company ? "Company: {$inquiry->company}\n" : '')
                    . ($inquiry->phone ? "Phone: {$inquiry->phone}\n" : '')
                    . ($inquiry->product_code ? "Product Code: {$inquiry->product_code}\n" : '')
                    . ($inquiry->subject ? "Subject: {$inquiry->subject}\n" : '')
                    . "\nMessage:\n{$inquiry->message}\n";

                Mail::raw($body, function ($mail) use ($recipient, $inquiry) {
                    $mail->to($recipient)
                        ->replyTo($inquiry->email, $inquiry->name)
                        ->subject($inquiry->subject ?: 'New Website Inquiry from ' . $inquiry->name);
                });
            } catch (\Throwable $e) {
                Log::warning('Inquiry email failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Your RFQ / inquiry has been received.',
            'data' => $inquiry,
        ], 201);
    }
}

