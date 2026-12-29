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
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $industries = Industry::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.services-industries.index', compact('services', 'industries'));
    }

    public function storeService(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);
        $data['slug'] = $this->uniqueServiceSlug($data['title']);
        $data['is_active'] = true;
        Service::create($data);

        return redirect()->route('admin.services-industries.index')->with('success', 'Service added.');
    }

    public function editService(Service $service): View
    {
        return view('admin.services-industries.edit-service', compact('service'));
    }

    public function updateService(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validateService($request);
        $data['slug'] = $this->uniqueServiceSlug($data['title'], $service->id);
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

    public function editIndustry(Industry $industry): View
    {
        return view('admin.services-industries.edit-industry', compact('industry'));
    }

    public function updateIndustry(Request $request, Industry $industry): RedirectResponse
    {
        $data = $this->validateIndustry($request);
        $data['slug'] = Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active');
        $industry->update($data);

        return redirect()->route('admin.services-industries.index')->with('success', 'Industry updated.');
    }

    private function validateService(Request $request): array
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'overview_details' => ['nullable', 'string'],
            'whats_included_text' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['integer'],
        ]);

        if (array_key_exists('whats_included_text', $data)) {
            $lines = preg_split('/\r\n|\r|\n/', (string) $data['whats_included_text']);
            $items = array_values(array_filter(array_map('trim', $lines ?: []), fn ($v) => $v !== ''));
            $data['whats_included'] = count($items) > 0 ? $items : null;
        }

        if ($imagePath = $this->uploadFile($request, 'image_file', 'services')) {
            $data['image'] = $imagePath;
        }

        unset($data['image_file'], $data['whats_included_text']);

        return $data;
    }

    private function uniqueServiceSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'service';
        $slug = $base;
        $counter = 2;

        while (Service::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function validateIndustry(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'recommended_equipment' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:500'],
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
