<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourceItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(): View
    {
        $resources = ResourceItem::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.resources.index', compact('resources'));
    }

    public function create(): View
    {
        return view('admin.resources.form', ['resource' => new ResourceItem(['kind' => 'document', 'is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateResource($request);
        ResourceItem::create($data);

        return redirect()->route('admin.resources.index')->with('success', 'Resource added.');
    }

    public function edit(ResourceItem $resource): View
    {
        return view('admin.resources.form', compact('resource'));
    }

    public function update(Request $request, ResourceItem $resource): RedirectResponse
    {
        $data = $this->validateResource($request);
        $resource->update($data);

        return redirect()->route('admin.resources.index')->with('success', 'Resource updated.');
    }

    public function destroy(ResourceItem $resource): RedirectResponse
    {
        $resource->delete();

        return redirect()->route('admin.resources.index')->with('success', 'Resource deleted.');
    }

    private function validateResource(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'meta' => ['nullable', 'string', 'max:120'],
            'kind' => ['required', 'in:document,video,link'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,dwg,dxf,step,stp,zip,doc,docx,xls,xlsx,png,jpg,jpeg,webp', 'max:20480'],
            'external_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['integer'],
        ]);

        if ($filePath = $this->uploadFile($request, 'document_file', 'resources')) {
            $data['file_path'] = $filePath;
        }

        $data['is_active'] = $request->boolean('is_active');
        unset($data['document_file']);

        return $data;
    }
}

