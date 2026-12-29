<?php

use App\Models\SeoPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('seo_pages')) {
            Schema::create('seo_pages', function (Blueprint $table) {
                $table->id();
                $table->string('page_key')->unique();
                $table->string('page_name');
                $table->string('route_path')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->string('canonical_url')->nullable();
                $table->string('robots')->default('index, follow');
                $table->string('og_title')->nullable();
                $table->text('og_description')->nullable();
                $table->string('og_image')->nullable();
                $table->string('og_image_url')->nullable();
                $table->string('og_type')->default('website');
                $table->string('twitter_card')->default('summary_large_image');
                $table->longText('schema_json')->nullable();
                $table->timestamps();
            });
        }

        $tables = ['products', 'categories', 'services', 'industries', 'news_articles'];
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'meta_title')) {
                        $table->string('meta_title')->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'meta_description')) {
                        $table->text('meta_description')->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'meta_keywords')) {
                        $table->text('meta_keywords')->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'canonical_url')) {
                        $table->string('canonical_url')->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'robots')) {
                        $table->string('robots')->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'og_title')) {
                        $table->string('og_title')->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'og_description')) {
                        $table->text('og_description')->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'og_image')) {
                        $table->string('og_image')->nullable();
                    }
                });
            }
        }

        $pages = [
            [
                'page_key' => 'home',
                'page_name' => 'Home Page',
                'route_path' => '/',
                'meta_title' => 'AWC | Engineered Lifting Systems, Cranes & Hoists',
                'meta_description' => 'AWC provides overhead cranes, electric hoists, end trucks, automation controls, inspections, and lifecycle support for demanding industrial applications.',
                'meta_keywords' => 'overhead cranes, electric hoists, end trucks, industrial lifting, crane maintenance, AWC',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'about',
                'page_name' => 'About Us',
                'route_path' => '/about',
                'meta_title' => 'About AWC | Industrial Lifting & Engineering Partner',
                'meta_description' => 'Learn about AWC, our engineering-led approach, OEM brand partnerships, and 24/7 field support for industrial lifting systems.',
                'meta_keywords' => 'about AWC, crane engineering, industrial lifting partner, ISO 9001 lifting',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'products',
                'page_name' => 'Products Catalogue',
                'route_path' => '/products',
                'meta_title' => 'Industrial Lifting Equipment & Crane Products | AWC',
                'meta_description' => 'Browse hoists, end trucks, overhead bridge cranes, gantry cranes, and crane automation controls from leading global OEM brands.',
                'meta_keywords' => 'hoists, end trucks, overhead cranes, gantry cranes, crane components, AWC products',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'services',
                'page_name' => 'Lifecycle Services',
                'route_path' => '/services',
                'meta_title' => 'Crane Inspections, Maintenance & Modernization Services | AWC',
                'meta_description' => 'Certified crane inspections, load testing, preventive maintenance, VFD modernization, and 24/7 emergency breakdown support.',
                'meta_keywords' => 'crane inspection, hoist maintenance, crane modernization, load testing, lifecycle services',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'services_quote',
                'page_name' => 'Request RFQ / Service Quote',
                'route_path' => '/services/quote',
                'meta_title' => 'Request a Quote (RFQ) | AWC Engineering Desk',
                'meta_description' => 'Submit specifications for overhead cranes, hoists, replacement parts, or field service and receive a tailored engineering quote.',
                'meta_keywords' => 'crane RFQ, hoist quote, industrial lifting quotation, AWC service quote',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'industries',
                'page_name' => 'Industries Served',
                'route_path' => '/industries',
                'meta_title' => 'Industries Served | Heavy Manufacturing, Steel, Logistics & More | AWC',
                'meta_description' => 'Explore engineered crane and hoist solutions tailored for steel, automotive, energy, ports, warehousing, and heavy manufacturing.',
                'meta_keywords' => 'industrial sectors, steel mill cranes, manufacturing lifting, warehouse hoists',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'news',
                'page_name' => 'News & Updates',
                'route_path' => '/news',
                'meta_title' => 'News, Technical Updates & Case Studies | AWC',
                'meta_description' => 'Read the latest engineering updates, product launches, safety insights, and company news from AWC.',
                'meta_keywords' => 'AWC news, crane industry updates, lifting safety news',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'resources',
                'page_name' => 'Resources & Datasheets',
                'route_path' => '/resources',
                'meta_title' => 'Technical Resources, Datasheets & Videos | AWC',
                'meta_description' => 'Download product datasheets, CAD documentation, and watch instructional lifting equipment videos.',
                'meta_keywords' => 'crane datasheets, CAD drawings, lifting manuals, instructional videos',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'contact',
                'page_name' => 'Contact Us',
                'route_path' => '/contact',
                'meta_title' => 'Contact AWC | Engineering & Sales Support',
                'meta_description' => 'Get in touch with AWC for equipment inquiries, technical specifications, spare parts, or 24/7 field service support.',
                'meta_keywords' => 'contact AWC, crane support, sales inquiry, engineering desk',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'terms_and_conditions',
                'page_name' => 'Terms & Conditions',
                'route_path' => '/terms-and-conditions',
                'meta_title' => 'Terms & Conditions | AWC',
                'meta_description' => 'Review the general terms and conditions of sale, service, and website use for AWC.',
                'meta_keywords' => 'terms and conditions, AWC legal, terms of sale',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'privacy_policy',
                'page_name' => 'Privacy Policy',
                'route_path' => '/privacy-policy',
                'meta_title' => 'Privacy Policy | AWC',
                'meta_description' => 'Learn how AWC collects, uses, and protects your business and personal information.',
                'meta_keywords' => 'privacy policy, data protection, AWC privacy',
                'robots' => 'index, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'cart',
                'page_name' => 'Shopping Cart',
                'route_path' => '/cart',
                'meta_title' => 'Your Cart | AWC',
                'meta_description' => 'Review selected lifting equipment and parts in your AWC shopping cart.',
                'robots' => 'noindex, follow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'checkout',
                'page_name' => 'Checkout',
                'route_path' => '/checkout',
                'meta_title' => 'Checkout | AWC',
                'meta_description' => 'Complete your AWC equipment order and freight delivery details.',
                'robots' => 'noindex, nofollow',
                'og_type' => 'website',
            ],
            [
                'page_key' => 'profile',
                'page_name' => 'Customer Profile',
                'route_path' => '/profile',
                'meta_title' => 'My Account & Orders | AWC',
                'meta_description' => 'Manage your AWC account profile and view order history.',
                'robots' => 'noindex, nofollow',
                'og_type' => 'website',
            ],
        ];

        foreach ($pages as $page) {
            SeoPage::updateOrCreate(['page_key' => $page['page_key']], $page);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_pages');

        $tables = ['products', 'categories', 'services', 'industries', 'news_articles'];
        $cols = ['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots', 'og_title', 'og_description', 'og_image'];
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($cols, $tableName) {
                    $existing = array_filter($cols, fn ($c) => Schema::hasColumn($tableName, $c));
                    if (!empty($existing)) {
                        $table->dropColumn($existing);
                    }
                });
            }
        }
    }
};

