<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'brand'])->orderBy('sort_order');

        if ($search = $request->query('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $brands = Brand::orderBy('sort_order')->get();

        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = Str::slug($data['name'] . '-' . $data['code']);

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $brands = Brand::orderBy('sort_order')->get();

        return view('admin.products.form', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id);
        $data['slug'] = Str::slug($data['name'] . '-' . $data['code']);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'full_name' => ['nullable', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:60', 'unique:products,code,' . ($ignoreId ?? 'NULL')],
            'price' => ['nullable', 'string', 'max:40'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'overview' => ['nullable', 'string'],
            'capacity' => ['nullable', 'string', 'max:120'],
            'lift' => ['nullable', 'string', 'max:120'],
            'application' => ['nullable', 'string', 'max:150'],
            'availability' => ['required', 'in:In stock,Out of stock'],
            'sort_order' => ['integer'],
            'key_attributes' => ['nullable', 'array'],
            'key_attributes.*.label' => ['nullable', 'string', 'max:120'],
            'key_attributes.*.value' => ['nullable', 'string', 'max:255'],
            'attributes' => ['nullable', 'array'],
            'attributes.*.label' => ['nullable', 'string', 'max:120'],
            'attributes.*.value' => ['nullable', 'string', 'max:255'],
            'service_docs_summary' => ['nullable', 'string', 'max:1000'],
            'service_docs_cta_text' => ['nullable', 'string', 'max:150'],
            'service_docs_cta_link' => ['nullable', 'string', 'max:255'],
            'service_docs_files' => ['nullable', 'array'],
            'service_docs_files.*.title' => ['nullable', 'string', 'max:150'],
            'service_docs_files.*.existing_path' => ['nullable', 'string', 'max:500'],
            'service_docs_files.*.file' => ['nullable', 'file', 'mimes:pdf,dwg,dxf,zip,doc,docx,png,jpg,jpeg', 'max:20480'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
            'canonical_url' => ['nullable', 'string', 'max:500'],
            'robots' => ['nullable', 'string', 'max:100'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:1000'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($imagePath = $this->uploadFile($request, 'image_file', 'products')) {
            $data['image'] = $imagePath;
        }
        if ($ogPath = $this->uploadFile($request, 'og_image_file', 'seo')) {
            $data['og_image'] = $ogPath;
        }

        $data['key_attributes'] = $this->filterPairs($request->input('key_attributes', []));
        $data['attributes'] = $this->filterPairs($request->input('attributes', []));

        $documents = [];
        foreach ($request->input('service_docs_files', []) as $index => $docInput) {
            $title = trim((string) ($docInput['title'] ?? ''));
            $filePath = trim((string) ($docInput['existing_path'] ?? ''));

            if ($request->hasFile("service_docs_files.{$index}.file")) {
                $uploaded = $request->file("service_docs_files.{$index}.file");
                $baseName = Str::slug(pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'document';
                $ext = $uploaded->getClientOriginalExtension();
                $filename = time() . '_' . Str::random(6) . '_' . $baseName . ($ext ? '.' . $ext : '');
                $uploaded->move(public_path('uploads/products/docs'), $filename);
                $filePath = '/uploads/products/docs/' . $filename;
                if ($title === '') {
                    $title = pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME);
                }
            }

            if ($title !== '' || $filePath !== '') {
                $documents[] = [
                    'title' => $title ?: basename($filePath),
                    'file_path' => $filePath,
                ];
            }
        }

        $summary = trim((string) $request->input('service_docs_summary', ''));
        $ctaText = trim((string) $request->input('service_docs_cta_text', ''));
        $ctaLink = trim((string) $request->input('service_docs_cta_link', ''));

        $data['service_docs'] = ($summary !== '' || $ctaText !== '' || $ctaLink !== '' || ! empty($documents))
            ? [
                'summary' => $summary,
                'cta_text' => $ctaText,
                'cta_link' => $ctaLink,
                'documents' => $documents,
            ]
            : null;

        unset(
            $data['image_file'],
            $data['og_image_file'],
            $data['service_docs_summary'],
            $data['service_docs_cta_text'],
            $data['service_docs_cta_link'],
            $data['service_docs_files']
        );
        $data['featured'] = $request->boolean('featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function filterPairs(array $rows): ?array
    {
        $filtered = [];
        foreach ($rows as $row) {
            $label = trim((string) ($row['label'] ?? ''));
            $value = trim((string) ($row['value'] ?? ''));
            if ($label !== '' && $value !== '') {
                $filtered[] = ['label' => $label, 'value' => $value];
            }
        }

        return empty($filtered) ? null : $filtered;
    }
}

