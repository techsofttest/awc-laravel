<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('image_url', 500)->nullable()->after('image');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('image_url', 500)->nullable()->after('image');
        });

        Schema::table('industries', function (Blueprint $table) {
            $table->string('image_url', 500)->nullable()->after('image');
        });

        // Populate current Unsplash links for products
        $productLinks = [
            'KCE-250' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=85',
            'KCE-500' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85',
            'KMC-150' => 'https://images.unsplash.com/photo-1565610222536-ef125c59da2e?auto=format&fit=crop&w=1200&q=85',
            'KML-300' => 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1200&q=85',
            'KWR-1000' => 'https://images.unsplash.com/photo-1567789884554-0b844b597180?auto=format&fit=crop&w=1200&q=85',
            'KWT-2000' => 'https://images.unsplash.com/photo-1586864387967-d02ef85d93e8?auto=format&fit=crop&w=1200&q=85',
            'KBC-500' => 'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=1200&q=85',
            'KGC-300' => 'https://images.unsplash.com/photo-1565793298595-6a879b1d9492?auto=format&fit=crop&w=1200&q=85',
            'KVFD-400' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=85',
            'KSB-800' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85',
        ];

        for ($i = 0; $i < 13; $i++) {
            $code = 'KCE-' . (250 + ($i + 2) * 50);
            $productLinks[$code] ??= $i % 2 === 0
                ? 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=85'
                : 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85';
        }
        for ($i = 0; $i < 14; $i++) {
            $productLinks['KMC-' . (150 + ($i + 1) * 25)] ??= 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=85';
        }
        for ($i = 0; $i < 14; $i++) {
            $productLinks['KWR-' . (300 + ($i + 1) * 40)] ??= 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85';
        }
        for ($i = 0; $i < 13; $i++) {
            $productLinks['KCR-' . (600 + ($i + 1) * 50)] ??= 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=85';
        }

        foreach (DB::table('products')->get() as $product) {
            $link = $productLinks[$product->code] ?? null;
            if (! $link && $product->image && str_starts_with($product->image, 'http')) {
                $link = $product->image;
            }
            if ($link) {
                DB::table('products')->where('id', $product->id)->update(['image_url' => $link]);
            }
        }

        // Populate current links for services
        $serviceLinks = [
            '01' => '/banner/b1.png',
            '02' => '/banner/b2.png',
            '03' => '/banner/b3.png',
            '04' => '/banner/b4.png',
        ];
        foreach (DB::table('services')->get() as $service) {
            $link = $serviceLinks[$service->number] ?? ($service->image ?: null);
            if ($link) {
                DB::table('services')->where('id', $service->id)->update(['image_url' => $link]);
            }
        }

        // Populate current links for industries (move external URLs to image_url)
        foreach (DB::table('industries')->get() as $industry) {
            if ($industry->image) {
                DB::table('industries')->where('id', $industry->id)->update([
                    'image_url' => $industry->image,
                    'image' => str_starts_with($industry->image, '/uploads/') ? $industry->image : null,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('industries', function (Blueprint $table) {
            $table->dropColumn('image_url');
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('image_url');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('image_url');
        });
    }
};

