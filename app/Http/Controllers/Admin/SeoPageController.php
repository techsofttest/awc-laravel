<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoPageController extends Controller
{
    public function index(): View
    {
        $pages = SeoPage::orderBy('id')->get();

        return view('admin.seo.index', compact('pages'));
    }

    public function create(): View
    {
        return view('admin.seo.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSeo($request, true);
        SeoPage::create($data);

        return redirect()->route('admin.seo.index')->with('success', 'SEO page entry created.');
    }

    public function edit(SeoPage $seo): View
    {
        return view('admin.seo.edit', ['page' => $seo]);
    }

    public function update(Request $request, SeoPage $seo): RedirectResponse
    {
        $data = $this->validateSeo($request, false);
        $seo->update($data);

        return redirect()->route('admin.seo.index')->with('success', "SEO settings updated for {$seo->page_name}.");
    }

    public function destroy(SeoPage $seo): RedirectResponse
    {
        $seo->delete();

        return redirect()->route('admin.seo.index')->with('success', 'SEO page entry deleted.');
    }

    private function validateSeo(Request $request, bool $isCreate): array
    {
        $rules = [
            'page_name' => ['required', 'string', 'max:150'],
            'route_path' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
            'canonical_url' => ['nullable', 'string', 'max:500'],
            'robots' => ['required', 'string', 'max:100'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:1000'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
            'og_image_url' => ['nullable', 'string', 'max:500'],
            'og_type' => ['required', 'string', 'max:60'],
            'twitter_card' => ['required', 'string', 'max:60'],
            'schema_json' => ['nullable', 'string'],
        ];

        if ($isCreate) {
            $rules['page_key'] = ['required', 'string', 'max:100', 'alpha_dash', 'unique:seo_pages,page_key'];
        }

        $data = $request->validate($rules);

        if ($imgPath = $this->uploadFile($request, 'og_image_file', 'seo')) {
            $data['og_image'] = $imgPath;
        }

        unset($data['og_image_file']);

        return $data;
    }
}

