<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->string('image')->nullable()->after('icon');
        });

        Schema::table('industries', function (Blueprint $table) {
            $table->string('recommended_equipment')->nullable()->after('description');
        });

        $defaultServiceImages = [
            '01' => '/banner/b1.png',
            '02' => '/banner/b2.png',
            '03' => '/banner/b3.png',
            '04' => '/banner/b4.png',
        ];

        foreach (DB::table('services')->get() as $service) {
            $baseSlug = Str::slug($service->title ?: ('service-' . $service->id));
            $slug = $baseSlug ?: ('service-' . $service->id);
            if (DB::table('services')->where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
                $slug .= '-' . $service->id;
            }

            DB::table('services')
                ->where('id', $service->id)
                ->update([
                    'slug' => $slug,
                    'image' => $service->image ?? ($defaultServiceImages[$service->number] ?? null),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('industries', function (Blueprint $table) {
            $table->dropColumn('recommended_equipment');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['slug', 'image']);
        });
    }
};

