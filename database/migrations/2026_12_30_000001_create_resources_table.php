<?php

use App\Models\CmsSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('resources')) {
            Schema::create('resources', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category', 100)->default('Datasheets & CAD');
                $table->text('description')->nullable();
                $table->string('meta', 120)->nullable();
                $table->string('kind', 30)->default('document');
                $table->string('file_path')->nullable();
                $table->string('external_url', 500)->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        CmsSection::updateOrCreate(
            ['slug' => 'resources_page'],
            [
                'section_name' => 'Resources Page Header & CTA',
                'label' => 'Technical Library',
                'title' => 'Datasheets, manuals & CAD resources.',
                'subtitle' => null,
                'description' => 'Access engineering specifications, instructional videos, and dimensional drawings for AWC lifting systems.',
                'cta_text' => 'Contact Engineering',
                'cta_link' => '/contact',
                'media_type' => 'image',
                'extra_data' => [
                    'cta_heading' => 'Need custom CAD drawings or compliance certificates?',
                    'cta_description' => 'Contact our engineering desk for project-specific documentation.',
                ],
                'is_active' => true,
                'sort_order' => 12,
            ]
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
        CmsSection::where('slug', 'resources_page')->delete();
    }
};

