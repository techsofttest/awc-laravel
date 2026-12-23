<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\CmsSection;
use App\Models\Industry;
use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FrontendContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@awc.com'],
            [
                'name' => 'AWC Admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->forceFill(['is_admin' => true])->save();

        // 2. Site Settings & Contact Details
        $settings = [
            ['key' => 'brand_name', 'value' => 'AWC', 'group' => 'general', 'type' => 'text', 'label' => 'Brand Name'],
            ['key' => 'site_title', 'value' => 'AWC | Engineered lifting systems', 'group' => 'seo', 'type' => 'text', 'label' => 'Site Title'],
            ['key' => 'meta_description', 'value' => 'AWC provides cranes, hoists, material handling equipment, components, inspections, maintenance and lifecycle support for demanding industrial applications.', 'group' => 'seo', 'type' => 'textarea', 'label' => 'Meta Description'],
            ['key' => 'logo_url', 'value' => '/logo/AWC-logo.png', 'group' => 'general', 'type' => 'text', 'label' => 'Logo Path'],

            // Contact Details
            ['key' => 'contact_email', 'value' => 'info@AWC.com', 'group' => 'contact', 'type' => 'email', 'label' => 'Contact Email'],
            ['key' => 'contact_phone', 'value' => '+1 (800) 555-0199', 'group' => 'contact', 'type' => 'text', 'label' => 'Contact Phone'],
            ['key' => 'office_hours', 'value' => 'Monday – Friday: 07:30 – 17:30', 'group' => 'contact', 'type' => 'text', 'label' => 'Office Hours'],
            ['key' => 'hotline_note', 'value' => '24/7 hotline for contract clients', 'group' => 'contact', 'type' => 'text', 'label' => 'Hotline Note'],
            ['key' => 'office_address', 'value' => 'Industrial Park Drive, Building 4, Houston, TX', 'group' => 'contact', 'type' => 'textarea', 'label' => 'Office Address'],

            // Social Links
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com', 'group' => 'social', 'type' => 'url', 'label' => 'LinkedIn URL'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com', 'group' => 'social', 'type' => 'url', 'label' => 'YouTube URL'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com', 'group' => 'social', 'type' => 'url', 'label' => 'X / Twitter URL'],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com', 'group' => 'social', 'type' => 'url', 'label' => 'Facebook URL'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com', 'group' => 'social', 'type' => 'url', 'label' => 'Instagram URL'],

            // Footer
            ['key' => 'footer_mission', 'value' => 'AWC is a specialized manufacturer and supplier of engineered overhead cranes, hoists, radio controls, and comprehensive maintenance for demanding industrial facilities worldwide.', 'group' => 'footer', 'type' => 'textarea', 'label' => 'Footer Mission'],
            ['key' => 'footer_rfq_text', 'value' => 'Need technical sizing, crane span drawings, or a replacement quote? Speak with our engineering desk.', 'group' => 'footer', 'type' => 'textarea', 'label' => 'Footer RFQ Text'],
            ['key' => 'copyright_text', 'value' => '© 2026 AWC. All rights reserved.', 'group' => 'footer', 'type' => 'text', 'label' => 'Copyright Text'],

            // Shipping Fees
            ['key' => 'shipping_standard_fee', 'value' => '150', 'group' => 'shipping', 'type' => 'number', 'label' => 'Standard Industrial Freight Fee ($)'],
            ['key' => 'shipping_express_fee', 'value' => '350', 'group' => 'shipping', 'type' => 'number', 'label' => 'Expedited Dedicated Carrier Fee ($)'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 3. CMS Sections
        $sections = [
            [
                'slug' => 'hero',
                'section_name' => 'Hero Banner',
                'label' => 'Hero',
                'title' => 'Products Engineered to lift and move safely.',
                'subtitle' => null,
                'description' => null,
                'cta_text' => 'Explore products',
                'cta_link' => '#products',
                'media_url' => '/home-hero/b3.mp4',
                'poster_url' => '/home-hero/mock.jpg',
                'media_type' => 'video',
                'extra_data' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'product_finder',
                'section_name' => 'Product Finder Strip',
                'label' => 'Quick Actions',
                'title' => 'Product Finder',
                'subtitle' => null,
                'description' => null,
                'cta_text' => null,
                'cta_link' => null,
                'media_url' => null,
                'poster_url' => null,
                'media_type' => 'image',
                'extra_data' => [
                    'cards' => [
                        [
                            'title' => 'Browse products',
                            'description' => 'Find cranes, hoists and components by product family.',
                            'link' => '#products',
                            'image' => '/home-p-finder/Browse%20products2.png',
                            'theme' => 'orange',
                        ],
                        [
                            'title' => 'Find by application',
                            'description' => 'Start with the environment, capacity or lifting requirement.',
                            'link' => '#industries',
                            'image' => '/home-p-finder/Find%20by%20application2.png',
                            'theme' => 'dark',
                        ],
                        [
                            'title' => 'Get Instant Quotes',
                            'description' => 'Get Instant Quote of Standard Products in 24 hours.',
                            'link' => '#contact',
                            'image' => '/home-p-finder/Get%20expert%20help2.png',
                            'theme' => 'orange',
                        ],
                    ],
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'product_story',
                'section_name' => 'Product Story Banner',
                'label' => 'Application Focus',
                'title' => 'The right lifting system starts with the application.',
                'subtitle' => null,
                'description' => 'Every lifting environment has different requirements. Capacity, duty cycle, headroom, travel distance and operating conditions all influence the right equipment.',
                'cta_text' => 'Know More About Us',
                'cta_link' => '#contact',
                'media_url' => '/banner/b2.png',
                'poster_url' => null,
                'media_type' => 'image',
                'extra_data' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'trust_capability',
                'section_name' => 'Trust & Capability Section',
                'label' => 'Why AWC',
                'title' => 'Specify. Supply. Maintain. Modernize.',
                'subtitle' => null,
                'description' => null,
                'cta_text' => null,
                'cta_link' => null,
                'media_url' => '/banner/b6.jpeg',
                'poster_url' => null,
                'media_type' => 'image',
                'extra_data' => [
                    'pillars' => [
                        ['icon' => 'Factory', 'title' => 'Industrial capability', 'description' => 'Equipment designed for demanding production and material handling environments.'],
                        ['icon' => 'ShieldCheck', 'title' => 'Engineering confidence', 'description' => 'Technical guidance that helps you specify the right system for the job.'],
                        ['icon' => 'Truck', 'title' => 'Supply & support', 'description' => 'Equipment, components and support across the full lifecycle.'],
                        ['icon' => 'Wrench', 'title' => 'Long-term service', 'description' => 'Inspection, repair and modernization when your equipment needs attention.'],
                    ],
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'contact_banner',
                'section_name' => 'Contact / Quote Banner',
                'label' => 'Request a Quote',
                'title' => 'Tell us what you need to move.',
                'subtitle' => null,
                'description' => null,
                'cta_text' => 'Request a quote',
                'cta_link' => '#contact',
                'media_url' => '/banner/b7.png',
                'poster_url' => null,
                'media_type' => 'image',
                'extra_data' => null,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($sections as $section) {
            CmsSection::updateOrCreate(['slug' => $section['slug']], $section);
        }

        // 4. Categories (12 equipment families)
        $categories = [
            ['name' => 'Electric Chain Hoists', 'matching_category' => 'Electric chain hoists', 'icon' => 'Zap', 'image' => '/uploads/categories/Industrial Orange Electric Chain Hoist.png'],
            ['name' => 'Manual Chain Hoists', 'matching_category' => 'Manual chain hoists', 'icon' => 'Cog', 'image' => '/uploads/categories/Industrial Chain Hoist Product Photo.png'],
            ['name' => 'Wire Rope Hoists', 'matching_category' => 'Wire rope hoists', 'icon' => 'Cable', 'image' => '/uploads/categories/Industrial Orange Wire Rope Hoist.png'],
            ['name' => 'Hoist/Trolley Parts', 'matching_category' => 'All products', 'icon' => 'Wrench', 'image' => '/uploads/categories/Industrial Trolley Hoist Wheel Assembly.png'],
            ['name' => 'Trolleys/Beam Clamps', 'matching_category' => 'All products', 'icon' => 'Link', 'image' => '/uploads/categories/Industrial Orange Beam Trolley Assembly.png'],
            ['name' => 'VFD-Motor Controls', 'matching_category' => 'All products', 'icon' => 'Cpu', 'image' => '/uploads/categories/Industrial Drive Controller with Orange Accents.png'],
            ['name' => 'Pendant/PB Stations', 'matching_category' => 'All products', 'icon' => 'Sliders', 'image' => '/uploads/categories/Industrial Orange Pendant Control Station.png'],
            ['name' => 'Radio Controls', 'matching_category' => 'All products', 'icon' => 'Radio', 'image' => '/uploads/categories/Industrial Orange Joystick Transmitter.png'],
            ['name' => 'Electrification', 'matching_category' => 'All products', 'icon' => 'Power', 'image' => '/uploads/categories/Industrial Overhead Conductor Rail Assembly.png'],
            ['name' => 'Cranes', 'matching_category' => 'Cranes', 'icon' => 'Warehouse', 'image' => '/uploads/categories/Orange and Black Industrial Overhead Crane.png'],
            ['name' => 'Below The Hook', 'matching_category' => 'All products', 'icon' => 'Anchor', 'image' => '/uploads/categories/Industrial Lifting Spreader Beam.png'],
            ['name' => 'Clearance Items', 'matching_category' => 'All products', 'icon' => 'Tag', 'image' => '/uploads/categories/Clearance Items.png'],
        ];

        $categoryMap = [];
        foreach ($categories as $index => $cat) {
            $slug = Str::slug($cat['name']);
            $record = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $cat['name'],
                    'matching_category' => $cat['matching_category'],
                    'icon' => $cat['icon'],
                    'image' => $cat['image'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
            $categoryMap[$cat['matching_category']] = $categoryMap[$cat['matching_category']] ?? $record->id;
            $categoryMap[$cat['name']] = $record->id;
        }

        // 5. Brands (17 brands)
        $brandIds = [];
        for ($i = 1; $i <= 17; $i++) {
            $name = "Brand {$i}";
            $brand = Brand::updateOrCreate(
                ['slug' => "brand-{$i}"],
                [
                    'name' => $name,
                    'logo' => "/products/brands/brand{$i}.png",
                    'is_active' => true,
                    'sort_order' => $i,
                ]
            );
            $brandIds[] = $brand->id;
        }

        // 6. Products (10 products from data/catalogue.ts)
        $products = [
            [
                'name' => 'Electric chain hoist',
                'category_name' => 'Electric Chain Hoists',
                'code' => 'KCE-250',
                'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Compact electric lifting system for dependable everyday material handling.',
                'capacity' => '250–5,000 kg',
                'lift' => '3–12 m',
                'application' => 'Production & assembly',
                'availability' => 'In stock',
                'featured' => true,
            ],
            [
                'name' => 'Heavy-duty electric hoist',
                'category_name' => 'Electric Chain Hoists',
                'code' => 'KCE-500',
                'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85',
                'description' => 'High-cycle electric hoist designed for demanding industrial lifting applications.',
                'capacity' => '5,000–10,000 kg',
                'lift' => '6–18 m',
                'application' => 'Heavy industry',
                'availability' => 'Out of stock',
                'featured' => false,
            ],
            [
                'name' => 'Manual chain hoist',
                'category_name' => 'Manual Chain Hoists',
                'code' => 'KMC-150',
                'image' => 'https://images.unsplash.com/photo-1565610222536-ef125c59da2e?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Simple mechanical lifting solution for maintenance and controlled positioning.',
                'capacity' => '500–5,000 kg',
                'lift' => '3–6 m',
                'application' => 'Maintenance',
                'availability' => 'In stock',
                'featured' => false,
            ],
            [
                'name' => 'Low-headroom chain hoist',
                'category_name' => 'Manual Chain Hoists',
                'code' => 'KML-300',
                'image' => 'https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Low-headroom configuration for restricted lifting environments.',
                'capacity' => '1,000–3,000 kg',
                'lift' => '3–9 m',
                'application' => 'Workshops',
                'availability' => 'In stock',
                'featured' => false,
            ],
            [
                'name' => 'Wire rope hoist',
                'category_name' => 'Wire Rope Hoists',
                'code' => 'KWR-1000',
                'image' => 'https://images.unsplash.com/photo-1567789884554-0b844b597180?auto=format&fit=crop&w=1200&q=85',
                'description' => 'High-capacity lifting system engineered for demanding industrial duty cycles.',
                'capacity' => '5,000–50,000 kg',
                'lift' => '6–30 m',
                'application' => 'Heavy manufacturing',
                'availability' => 'Out of stock',
                'featured' => true,
            ],
            [
                'name' => 'Wire rope trolley hoist',
                'category_name' => 'Wire Rope Hoists',
                'code' => 'KWT-2000',
                'image' => 'https://images.unsplash.com/photo-1586864387967-d02ef85d93e8?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Integrated trolley and hoist arrangement for overhead crane systems.',
                'capacity' => '10,000–50,000 kg',
                'lift' => '6–24 m',
                'application' => 'Fabrication',
                'availability' => 'Out of stock',
                'featured' => false,
            ],
            [
                'name' => 'Overhead bridge crane',
                'category_name' => 'Cranes',
                'code' => 'KBC-500',
                'image' => 'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Engineered overhead crane system for controlled movement across production areas.',
                'capacity' => '5–150 tonnes',
                'lift' => 'Up to 30 m',
                'application' => 'Industrial facilities',
                'availability' => 'Out of stock',
                'featured' => true,
            ],
            [
                'name' => 'Gantry crane system',
                'category_name' => 'Cranes',
                'code' => 'KGC-300',
                'image' => 'https://images.unsplash.com/photo-1565793298595-6a879b1d9492?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Freestanding crane configuration for yards, workshops and large handling areas.',
                'capacity' => '5–100 tonnes',
                'lift' => 'Up to 20 m',
                'application' => 'Yards & fabrication',
                'availability' => 'Out of stock',
                'featured' => false,
            ],
            [
                'name' => 'Industrial variable frequency drive',
                'category_name' => 'VFD-Motor Controls',
                'code' => 'KVFD-400',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Precision speed micro-control drive unit with electronic thermal monitoring.',
                'capacity' => 'Up to 75 kW',
                'lift' => 'Dual Speed',
                'application' => 'Crane & Hoist Control',
                'availability' => 'In stock',
                'featured' => false,
            ],
            [
                'name' => 'Below the hook spreader lifting beam',
                'category_name' => 'Below The Hook',
                'code' => 'KSB-800',
                'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Certified heavy engineered modular lifting beam with multi-point swivel hooks.',
                'capacity' => '10–80 tonnes',
                'lift' => 'Custom Span',
                'application' => 'Container & Cargo Handling',
                'availability' => 'In stock',
                'featured' => true,
            ],
        ];

        // Additional 54 products matching frontend catalogue.ts
        for ($i = 0; $i < 13; $i++) {
            $products[] = [
                'name' => 'Electric chain hoist ' . (250 * ($i + 2)) . ' kg',
                'category_name' => 'Electric Chain Hoists',
                'code' => 'KCE-' . (250 + ($i + 2) * 50),
                'image' => $i % 2 === 0
                    ? 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=85'
                    : 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Industrial electric chain hoist engineered for reliable continuous-duty lifting.',
                'capacity' => ['250–5,000 kg', '5,000–10,000 kg', '500–2,000 kg', '1,000–3,200 kg'][$i % 4],
                'lift' => ['3–12 m', '6–18 m', '4–15 m'][$i % 3],
                'application' => ['Production & assembly', 'Heavy industry', 'Warehouse & logistics'][$i % 3],
                'availability' => $i % 3 === 0 ? 'Out of stock' : 'In stock',
                'featured' => false,
            ];
        }

        for ($i = 0; $i < 14; $i++) {
            $products[] = [
                'name' => 'Manual chain hoist ' . (500 * ($i + 1)) . ' kg',
                'category_name' => 'Manual Chain Hoists',
                'code' => 'KMC-' . (150 + ($i + 1) * 25),
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Durable manual hand chain hoist for maintenance, rigging, and confined workspaces.',
                'capacity' => ['500–3,000 kg', '1,000–5,000 kg', '250–2,000 kg'][$i % 3],
                'lift' => ['3–9 m', '3–12 m', '6–15 m'][$i % 3],
                'application' => ['Field maintenance', 'Rigging & erection', 'Workshop lifting'][$i % 3],
                'availability' => $i % 4 === 0 ? 'Out of stock' : 'In stock',
                'featured' => false,
            ];
        }

        for ($i = 0; $i < 14; $i++) {
            $products[] = [
                'name' => 'Wire rope hoist ' . (($i + 2) * 5) . 'T',
                'category_name' => 'Wire Rope Hoists',
                'code' => 'KWR-' . (300 + ($i + 1) * 40),
                'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85',
                'description' => 'High-capacity wire rope hoist with precision drum grooving and dual braking.',
                'capacity' => ['5–25 tonnes', '10–50 tonnes', '2–16 tonnes'][$i % 3],
                'lift' => ['6–24 m', '9–30 m', '12–36 m'][$i % 3],
                'application' => ['Steel & manufacturing', 'Heavy fabrication', 'Power & energy'][$i % 3],
                'availability' => $i % 2 === 0 ? 'Out of stock' : 'In stock',
                'featured' => false,
            ];
        }

        for ($i = 0; $i < 13; $i++) {
            $products[] = [
                'name' => 'Industrial overhead crane ' . (10 + $i * 5) . 'T',
                'category_name' => 'Cranes',
                'code' => 'KCR-' . (600 + ($i + 1) * 50),
                'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=85',
                'description' => 'Engineered overhead bridge and gantry crane system tailored to facility span.',
                'capacity' => ['10–80 tonnes', '5–40 tonnes', '20–100 tonnes'][$i % 3],
                'lift' => ['Custom Span', '6–18 m', '9–24 m'][$i % 3],
                'application' => ['Container & Cargo Handling', 'Heavy manufacturing', 'Outdoor yards'][$i % 3],
                'availability' => $i % 3 === 0 ? 'In stock' : 'Out of stock',
                'featured' => false,
            ];
        }

        foreach ($products as $index => $prod) {
            Product::updateOrCreate(
                ['code' => $prod['code']],
                [
                    'category_id' => $categoryMap[$prod['category_name']] ?? null,
                    'brand_id' => $brandIds[$index % count($brandIds)] ?? null,
                    'name' => $prod['name'],
                    'slug' => Str::slug($prod['name'] . '-' . $prod['code']),
                    'image' => '/uploads/products/' . strtolower($prod['code']) . '.jpg',
                    'description' => $prod['description'],
                    'capacity' => $prod['capacity'],
                    'lift' => $prod['lift'],
                    'application' => $prod['application'],
                    'availability' => $prod['availability'],
                    'featured' => $prod['featured'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }

        // 7. Services (4 services)
        $services = [
            ['number' => '01', 'title' => 'Field service', 'description' => 'On-site technical support, troubleshooting and equipment servicing to keep lifting systems working.', 'icon' => 'Wrench'],
            ['number' => '02', 'title' => 'Inspection & testing', 'description' => 'Inspection programs and testing support designed around your equipment and operating environment.', 'icon' => 'ShieldCheck'],
            ['number' => '03', 'title' => 'Repair & modernization', 'description' => 'Upgrade aging equipment, replace critical components and extend the working life of your systems.', 'icon' => 'Settings2'],
            ['number' => '04', 'title' => 'Parts & components', 'description' => 'Replacement components and accessories for cranes, hoists and material handling equipment.', 'icon' => 'Zap'],
        ];

        foreach ($services as $index => $srv) {
            Service::updateOrCreate(
                ['number' => $srv['number']],
                array_merge($srv, ['is_active' => true, 'sort_order' => $index + 1])
            );
        }

        // 8. Industries (4 industries)
        $industries = [
            ['title' => 'Manufacturing', 'description' => 'Reliable lifting systems for production, fabrication, assembly and plant operations.', 'image' => 'https://images.unsplash.com/photo-1565514020179-026b92b84bb6?auto=format&fit=crop&w=1400&q=85'],
            ['title' => 'Energy', 'description' => 'Material handling equipment for demanding energy and infrastructure environments.', 'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1400&q=85'],
            ['title' => 'Heavy industry', 'description' => 'Engineered lifting solutions where capacity, reliability and uptime matter.', 'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1400&q=85'],
            ['title' => 'Specialized applications', 'description' => 'Custom equipment and engineering support for complex lifting requirements.', 'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1400&q=85'],
        ];

        foreach ($industries as $index => $ind) {
            Industry::updateOrCreate(
                ['slug' => Str::slug($ind['title'])],
                array_merge($ind, ['is_active' => true, 'sort_order' => $index + 1])
            );
        }

        // 9. News & Updates (3 articles)
        $articles = [
            [
                'title' => 'AWC Launches High-Capacity Heavy Duty Wire Rope Hoist Series',
                'category' => 'Product Release',
                'published_date' => 'November 14, 2026',
                'read_time' => '4 min read',
                'image' => '/banner/b3.png',
                'summary' => 'Engineered for harsh steel mill and foundry operations, our new generation hoists deliver IP66-rated enclosed gearboxes and precision thermal load monitoring.',
                'link' => '#',
            ],
            [
                'title' => 'Automated Overhead Crane Modernization for Next-Gen Automotive Plants',
                'category' => 'Case Study',
                'published_date' => 'November 08, 2026',
                'read_time' => '6 min read',
                'image' => '/banner/b4.png',
                'summary' => 'How automated tandem lifting and precision optical positioning increased stamping line throughput while eliminating manual load handling hazards.',
                'link' => '#',
            ],
            [
                'title' => 'Updated Crane Safety & Load Standards: What Operators Need to Know',
                'category' => 'Safety & Compliance',
                'published_date' => 'October 29, 2026',
                'read_time' => '5 min read',
                'image' => '/banner/b1.png',
                'summary' => 'A practical engineering guide to safety recertification schedules, emergency brake redundancies, and mandatory digital inspection records.',
                'link' => '#',
            ],
        ];

        foreach ($articles as $index => $art) {
            NewsArticle::updateOrCreate(
                ['slug' => Str::slug($art['title'])],
                array_merge($art, ['is_published' => true, 'sort_order' => $index + 1])
            );
        }

        // 10. Instructional Videos (6 videos)
        $videos = [
            ['title' => 'Electric Chain Hoist Pre-Operation Inspection & Rigging Checks', 'published_date' => 'November 09th, 2026', 'duration' => '04:15', 'youtube_id' => 'dQw4w9WgXcQ', 'thumbnail' => '/banner/b1.png'],
            ['title' => 'Overhead Bridge Crane Remote Radio Transmitter Pairing Guide', 'published_date' => 'November 04th, 2026', 'duration' => '03:40', 'youtube_id' => 'jNQXAC9IVRw', 'thumbnail' => '/banner/b2.png'],
            ['title' => 'Wire Rope Hoist Drum Lubrication & Brake Gap Adjustment', 'published_date' => 'November 01st, 2026', 'duration' => '06:12', 'youtube_id' => 'L_LUpnjgPso', 'thumbnail' => '/banner/b3.png'],
            ['title' => 'Annual Load Testing & Crane Modernization Walkthrough', 'published_date' => 'October 24th, 2026', 'duration' => '05:08', 'youtube_id' => 'fJ9rUzIMcZQ', 'thumbnail' => '/banner/b4.png'],
            ['title' => 'Pendant Pushbutton Cable Strain Relief & Enclosure Sealing', 'published_date' => 'October 18th, 2026', 'duration' => '03:22', 'youtube_id' => 'kJQP7kiw5Fk', 'thumbnail' => '/banner/b6.png'],
            ['title' => 'Motor VFD Inverter Speed Ramp & Dynamic Braking Setup', 'published_date' => 'October 10th, 2026', 'duration' => '07:34', 'youtube_id' => '9bZkp7q19f0', 'thumbnail' => '/banner/b7.png'],
        ];

        foreach ($videos as $index => $vid) {
            Video::updateOrCreate(
                ['youtube_id' => $vid['youtube_id']],
                array_merge($vid, ['is_active' => true, 'sort_order' => $index + 1])
            );
        }
    }
}

