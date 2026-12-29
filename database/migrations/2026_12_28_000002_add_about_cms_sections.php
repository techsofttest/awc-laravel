<?php

use App\Models\CmsSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $sections = [
            [
                'slug' => 'about_hero',
                'section_name' => 'About Hero Banner',
                'label' => 'About AWC',
                'title' => 'Making industrial lifting safer, smarter, and reliable worldwide.',
                'subtitle' => null,
                'description' => null,
                'cta_text' => 'Explore Products',
                'cta_link' => '/products',
                'media_url' => '/banner/about3.png',
                'poster_url' => null,
                'media_type' => 'image',
                'extra_data' => null,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'about_story',
                'section_name' => 'About Company Overview & Descriptions',
                'label' => 'Company Overview',
                'title' => 'Our Story & Engineering Focus',
                'subtitle' => null,
                'description' => implode("\n\n", [
                    'Founded to simplify how industrial facilities source, specify, and maintain heavy lifting equipment, AWC brings together certified OEM cranes, electric chain hoists, wire rope systems, and specialized rigging components under one engineering-led platform.',
                    'Every facility operates under different duty cycles, headroom constraints, and environmental demands. Our technical desk works directly with plant engineers and procurement teams to match each application with compliant, long-life lifting hardware.',
                    'Beyond initial supply, our field service network supports equipment across its full operating lifecycle—delivering statutory annual inspections, load testing, VFD modernization, and 24/7 emergency breakdown response.',
                ]),
                'cta_text' => null,
                'cta_link' => null,
                'media_url' => null,
                'poster_url' => null,
                'media_type' => 'image',
                'extra_data' => null,
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($sections as $section) {
            CmsSection::updateOrCreate(['slug' => $section['slug']], $section);
        }
    }

    public function down(): void
    {
        CmsSection::whereIn('slug', ['about_hero', 'about_story'])->delete();
    }
};

