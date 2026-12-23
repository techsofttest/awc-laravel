<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceIndustryController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('sort_order')->get();
        $industries = Industry::orderBy('sort_order')->get();

        return view('admin.services-industries.index', compact('services', 'industries'));
    }

    public function storeService(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['integer'],
        ]);
        $data['is_active'] = true;
        Service::create($data);

        return redirect()->route('admin.services-industries.index')->with('success', 'Service added.');
    }

    public function updateService(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['integer'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $service->update($data);

        return redirect()->route('admin.services-industries.index')->with('success', 'Service updated.');
    }

    public function destroyService(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services-industries.index')->with('success', 'Service deleted.');
    }

    public function storeIndustry(Request $request): RedirectResponse
    {
        $data = $this->validateIndustry($request);
        $data['slug'] = Str::slug($data['title']);
        $data['is_active'] = true;
        Industry::create($data);

        return redirect()->route('admin.services-industries.index')->with('success', 'Industry added.');
    }

    public function updateIndustry(Request $request, Industry $industry): RedirectResponse
    {
        $data = $this->validateIndustry($request);
        $data['slug'] = Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active');
        $industry->update($data);

        return redirect()->route('admin.services-industries.index')->with('success', 'Industry updated.');
    }

    private function validateIndustry(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['integer'],
        ]);

        if ($imagePath = $this->uploadFile($request, 'image_file', 'industries')) {
            $data['image'] = $imagePath;
        }

        unset($data['image_file']);

        return $data;
    }

    public function destroyIndustry(Industry $industry): RedirectResponse
    {
        $industry->delete();

        return redirect()->route('admin.services-industries.index')->with('success', 'Industry deleted.');
    }
}

