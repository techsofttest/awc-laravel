<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(): View
    {
        $videos = Video::orderBy('sort_order')->get();

        return view('admin.videos.index', compact('videos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVideo($request);
        $data['is_active'] = true;
        Video::create($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video added.');
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $data = $this->validateVideo($request);
        $data['is_active'] = $request->boolean('is_active');
        $video->update($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video updated.');
    }

    private function validateVideo(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'published_date' => ['nullable', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:20'],
            'youtube_id' => ['required', 'string', 'max:60'],
            'thumbnail_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['integer'],
        ]);

        if ($thumbnailPath = $this->uploadFile($request, 'thumbnail_file', 'videos')) {
            $data['thumbnail'] = $thumbnailPath;
        }

        unset($data['thumbnail_file']);

        return $data;
    }

    public function destroy(Video $video): RedirectResponse
    {
        $video->delete();

        return redirect()->route('admin.videos.index')->with('success', 'Video deleted.');
    }
}

