<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhyAwcController extends Controller
{
    private const ICON_OPTIONS = [
        'Factory' => 'Factory (Industrial)',
        'ShieldCheck' => 'Shield Check (Engineering / Safety)',
        'Truck' => 'Truck (Supply & Logistics)',
        'Wrench' => 'Wrench (Service & Maintenance)',
        'Cog' => 'Cog (Machinery)',
        'Zap' => 'Zap (Power / Controls)',
        'Award' => 'Award (Quality)',
        'CheckCircle2' => 'Check Circle (Compliance)',
    ];

    public function edit(): View
    {
        $section = CmsSection::firstOrCreate(
            ['slug' => 'trust_capability'],
            [
                'section_name' => 'Trust & Capability Section',
                'label' => 'Why AWC',
                'title' => 'Specify. Supply. Maintain. Modernize.',
                'media_url' => '/banner/b6.jpeg',
                'media_type' => 'image',
                'is_active' => true,
                'sort_order' => 4,
            ]
        );

        $pillars = $section->extra_data['pillars'] ?? [];
        $iconOptions = self::ICON_OPTIONS;

        return view('admin.why-awc.edit', compact('section', 'pillars', 'iconOptions'));
    }

    public function update(Request $request): RedirectResponse
    {
        $section = CmsSection::where('slug', 'trust_capability')->firstOrFail();

        $data = $request->validate([
            'label' => ['required', 'string', 'max:150'],
            'title' => ['required', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'pillars' => ['required', 'array', 'min:1'],
            'pillars.*.icon' => ['required', 'string', 'max:60'],
            'pillars.*.title' => ['required', 'string', 'max:150'],
            'pillars.*.description' => ['required', 'string', 'max:500'],
        ]);

        $updatePayload = [
            'label' => $data['label'],
            'title' => $data['title'],
            'media_type' => 'image',
            'extra_data' => [
                'pillars' => array_values($data['pillars']),
            ],
        ];

        if ($imagePath = $this->uploadFile($request, 'image_file', 'cms')) {
            $updatePayload['media_url'] = $imagePath;
        }

        $section->update($updatePayload);

        return redirect()->route('admin.why-awc.edit')->with('success', 'Why AWC section updated successfully.');
    }
}

