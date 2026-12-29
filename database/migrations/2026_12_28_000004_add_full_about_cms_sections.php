<?php

use App\Models\CmsSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $hero = CmsSection::where('slug', 'about_hero')->first();
        if ($hero && empty($hero->extra_data)) {
            $hero->update([
                'extra_data' => [
                    'secondary_cta_text' => 'Our Services',
                    'secondary_cta_link' => '/services',
                ],
            ]);
        }

        CmsSection::updateOrCreate(
            ['slug' => 'about_stats'],
            [
                'section_name' => 'About Key Stats',
                'label' => 'By the Numbers',
                'title' => 'Engineering & Service Reach',
                'subtitle' => null,
                'description' => null,
                'cta_text' => null,
                'cta_link' => null,
                'media_url' => null,
                'poster_url' => null,
                'media_type' => 'image',
                'extra_data' => [
                    'items' => [
                        ['value' => '64+', 'label' => 'Engineered Lifting Systems'],
                        ['value' => '17+', 'label' => 'Global OEM Brand Partners'],
                        ['value' => 'ISO 9001', 'label' => 'EN & Safety Compliance'],
                        ['value' => '24/7', 'label' => 'Field Engineering Support'],
                    ],
                ],
                'is_active' => true,
                'sort_order' => 10,
            ]
        );

        CmsSection::updateOrCreate(
            ['slug' => 'about_pillars'],
            [
                'section_name' => 'About Platform Pillars',
                'label' => 'Our Platform',
                'title' => 'Built for industrial procurement & engineering teams.',
                'subtitle' => null,
                'description' => null,
                'cta_text' => null,
                'cta_link' => null,
                'media_url' => null,
                'poster_url' => null,
                'media_type' => 'image',
                'extra_data' => [
                    'items' => [
                        [
                            'icon' => 'Factory',
                            'title' => 'Engineered Equipment',
                            'description' => 'From compact electric chain hoists to heavy-duty double girder bridge cranes, every system is specified for your exact duty cycle.',
                        ],
                        [
                            'icon' => 'Wrench',
                            'title' => 'Lifecycle Maintenance',
                            'description' => 'Certified field technicians provide statutory annual inspections, load testing, modernization, and 24/7 emergency breakdown response.',
                        ],
                        [
                            'icon' => 'ShieldCheck',
                            'title' => 'Global B2B Assurance',
                            'description' => '100% genuine OEM parts, transparent technical documentation, and dedicated freight coordination for industrial facilities.',
                        ],
                    ],
                ],
                'is_active' => true,
                'sort_order' => 11,
            ]
        );
    }

    public function down(): void
    {
        CmsSection::whereIn('slug', ['about_stats', 'about_pillars'])->delete();
    }
};

