<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsArticle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $articles = NewsArticle::orderBy('sort_order')->get();

        return view('admin.news.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.news.form', ['article' => new NewsArticle()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateArticle($request);
        $data['slug'] = Str::slug($data['title']) . '-' . uniqid();
        $data['is_published'] = $request->boolean('is_published');

        NewsArticle::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Article created.');
    }

    public function edit(NewsArticle $news): View
    {
        return view('admin.news.form', ['article' => $news]);
    }

    public function update(Request $request, NewsArticle $news): RedirectResponse
    {
        $data = $this->validateArticle($request);
        $data['is_published'] = $request->boolean('is_published');

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Article updated.');
    }

    private function validateArticle(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'published_date' => ['nullable', 'string', 'max:100'],
            'read_time' => ['nullable', 'string', 'max:50'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'summary' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'link' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['integer'],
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

        if ($imagePath = $this->uploadFile($request, 'image_file', 'news')) {
            $data['image'] = $imagePath;
        }
        if ($ogPath = $this->uploadFile($request, 'og_image_file', 'seo')) {
            $data['og_image'] = $ogPath;
        }

        unset($data['image_file'], $data['og_image_file']);

        return $data;
    }

    public function destroy(NewsArticle $news): RedirectResponse
    {
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Article deleted.');
    }
}

