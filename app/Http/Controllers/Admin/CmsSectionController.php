<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CmsSectionController extends Controller
{
    public function index(): View
    {
        $sections = CmsSection::orderBy('sort_order')->get();

        return view('admin.cms.index', compact('sections'));
    }

    public function edit(CmsSection $cms): View
    {
        return view('admin.cms.edit', ['section' => $cms]);
    }

    public function update(Request $request, CmsSection $cms): RedirectResponse
    {
        $data = $request->validate([
            'section_name' => ['required', 'string', 'max:150'],
            'label' => ['nullable', 'string', 'max:150'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cta_text' => ['nullable', 'string', 'max:120'],
            'cta_link' => ['nullable', 'string', 'max:255'],
            'media_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg,mp4,webm,mov', 'max:51200'],
            'poster_file' => ['nullable', 'image', 'max:4096'],
            'media_type' => ['required', 'in:image,video'],
            'extra_data_json' => ['nullable', 'string'],
            'sort_order' => ['integer'],
        ]);

        if ($mediaPath = $this->uploadFile($request, 'media_file', 'cms')) {
            $data['media_url'] = $mediaPath;
        }
        if ($posterPath = $this->uploadFile($request, 'poster_file', 'cms')) {
            $data['poster_url'] = $posterPath;
        }

        if ($request->filled('extra_data_json')) {
            $decoded = json_decode($request->input('extra_data_json'), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['extra_data_json' => 'Invalid JSON format in Extra Data.'])->withInput();
            }
            $data['extra_data'] = $decoded;
        } else {
            $data['extra_data'] = null;
        }

        unset($data['extra_data_json'], $data['media_file'], $data['poster_file']);

        $cms->update($data);

        return redirect()->route('admin.cms.index')->with('success', "Section '{$cms->section_name}' updated.");
    }
}

