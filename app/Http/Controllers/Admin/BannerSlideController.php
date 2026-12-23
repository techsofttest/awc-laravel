<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BannerSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BannerSlideController extends Controller
{
    public function index(): View
    {
        $slides = BannerSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.banners.index', compact('slides'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:120'],
            'cta_link' => ['nullable', 'string', 'max:255'],
            'media_files' => ['required', 'array', 'min:1'],
            'media_files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov', 'max:51200'],
            'poster_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $posterPath = $this->uploadFile($request, 'poster_file', 'banners/posters');
        $baseOrder = (int) $request->input('sort_order', BannerSlide::max('sort_order') + 1);
        $count = 0;

        foreach ($request->file('media_files', []) as $index => $file) {
            $mediaType = $this->detectMediaType($file);
            $mediaPath = $this->storeUploadedFile($file, 'banners');

            BannerSlide::create([
                'title' => $request->input('title'),
                'cta_text' => $request->input('cta_text'),
                'cta_link' => $request->input('cta_link'),
                'media_type' => $mediaType,
                'media_path' => $mediaPath,
                'poster_path' => $mediaType === 'video' ? $posterPath : null,
                'sort_order' => $baseOrder + $index,
                'is_active' => true,
            ]);
            $count++;
        }

        $label = $count === 1 ? 'Banner slide added.' : "{$count} banner slides added.";

        return redirect()->route('admin.banners.index')->with('success', $label);
    }

    public function edit(BannerSlide $banner): View
    {
        return view('admin.banners.form', ['slide' => $banner]);
    }

    public function update(Request $request, BannerSlide $banner): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:120'],
            'cta_link' => ['nullable', 'string', 'max:255'],
            'media_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov', 'max:51200'],
            'poster_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['integer'],
        ]);

        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $data['media_type'] = $this->detectMediaType($file);
            $data['media_path'] = $this->storeUploadedFile($file, 'banners');
        }

        if ($posterPath = $this->uploadFile($request, 'poster_file', 'banners/posters')) {
            $data['poster_path'] = $posterPath;
        }

        unset($data['media_file'], $data['poster_file']);
        $data['is_active'] = $request->boolean('is_active');

        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success', 'Banner slide updated.');
    }

    public function destroy(BannerSlide $banner): RedirectResponse
    {
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner slide deleted.');
    }

    private function detectMediaType(UploadedFile $file): string
    {
        $mime = $file->getMimeType() ?? '';

        return str_starts_with($mime, 'video/') ? 'video' : 'image';
    }

    private function storeUploadedFile(UploadedFile $file, string $directory): string
    {
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'banner';
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . Str::random(6) . '_' . $baseName . ($extension ? '.' . $extension : '');
        $file->move(public_path('uploads/' . $directory), $filename);

        return '/uploads/' . $directory . '/' . $filename;
    }
}

