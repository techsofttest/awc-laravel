<?php

use App\Models\CmsSection;
use App\Models\ResourceItem;
use App\Models\SeoPage;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $items = [
            [
                'title' => 'Electric Chain Hoist KCE Series — Technical Datasheet',
                'category' => 'Datasheets',
                'description' => 'Complete load capacities, lifting speeds, headroom dimensions, and electrical ratings for KCE-250 to KCE-500.',
                'meta' => 'PDF • 2.4 MB • Nov 2026',
                'kind' => 'document',
                'sort_order' => 1,
            ],
            [
                'title' => 'Wire Rope Hoist KWR Series — Load & Duty Cycle Chart',
                'category' => 'Datasheets',
                'description' => 'FEM/ISO duty classifications, drum grooving specs, and dual-brake torque ratings for heavy wire rope hoists.',
                'meta' => 'PDF • 3.1 MB • Oct 2026',
                'kind' => 'document',
                'sort_order' => 2,
            ],
            [
                'title' => 'Overhead Bridge Crane — Commissioning & Maintenance Manual',
                'category' => 'Manuals',
                'description' => 'Step-by-step installation, rail alignment tolerances, VFD ramp setup, and preventative maintenance intervals.',
                'meta' => 'PDF • 5.8 MB • Nov 2026',
                'kind' => 'document',
                'sort_order' => 3,
            ],
            [
                'title' => 'Manual Chain Block & Lever Hoist — Operator Handbook',
                'category' => 'Manuals',
                'description' => 'Pre-operation rigging checks, load chain wear limits, and lubrication schedule for field maintenance crews.',
                'meta' => 'PDF • 1.9 MB • Sep 2026',
                'kind' => 'document',
                'sort_order' => 4,
            ],
            [
                'title' => 'Annual Crane Safety Inspection & Load Testing Checklist',
                'category' => 'Safety & Compliance',
                'description' => 'EN / ISO 9001 and ASME B30 compliant inspection checklist covering hooks, brakes, limit switches, and structural welds.',
                'meta' => 'PDF • 1.2 MB • Dec 2026',
                'kind' => 'document',
                'sort_order' => 5,
            ],
            [
                'title' => 'Hazardous & High-Temperature Lifting Compliance Guide',
                'category' => 'Safety & Compliance',
                'description' => 'Engineering guidelines for operating hoists and cranes in foundry, chemical, and outdoor marine environments.',
                'meta' => 'PDF • 2.7 MB • Oct 2026',
                'kind' => 'document',
                'sort_order' => 6,
            ],
            [
                'title' => 'Single & Double Girder Bridge Crane — 2D/3D CAD Package',
                'category' => 'CAD & Drawings',
                'description' => 'Dimensional DWG/STEP files for facility layout, runway beam clearance, and hook approach planning.',
                'meta' => 'ZIP (DWG/STEP) • 14.5 MB • Nov 2026',
                'kind' => 'document',
                'sort_order' => 7,
            ],
            [
                'title' => 'Spreader Beam & Below-the-Hook — Rigging Geometry Drawings',
                'category' => 'CAD & Drawings',
                'description' => 'Standard span drawings and lifting lug details for modular spreader beams from 10 to 80 tonnes.',
                'meta' => 'DWG / PDF • 4.6 MB • Oct 2026',
                'kind' => 'document',
                'sort_order' => 8,
            ],
        ];

        foreach ($items as $item) {
            ResourceItem::updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['is_active' => true])
            );
        }

        CmsSection::where('slug', 'resources_page')->update([
            'section_name' => 'Safety Standards Page Header & CTA',
            'label' => 'Safety & Technical Library',
        ]);

        SeoPage::where('page_key', 'resources')->update([
            'page_name' => 'Safety Standards',
            'route_path' => '/safety-standards',
            'meta_title' => 'Safety Standards, Datasheets & Resources | AWC',
        ]);
    }

    public function down(): void
    {
        //
    }
};

