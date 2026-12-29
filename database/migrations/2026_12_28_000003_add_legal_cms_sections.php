<?php

use App\Models\CmsSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        CmsSection::updateOrCreate(
            ['slug' => 'terms_and_conditions'],
            [
                'section_name' => 'Terms & Conditions Page',
                'label' => 'Legal',
                'title' => 'Terms & Conditions',
                'subtitle' => 'General Terms and Conditions of Sale, Service & Website Use',
                'description' => '<h2>1. Acceptance of Terms</h2><p>By accessing or using the American Wire &amp; Crane (AWC) website, requesting a quote, or purchasing equipment and services, you agree to be bound by these Terms &amp; Conditions and all applicable laws and regulations.</p><h2>2. Quotes, Pricing &amp; Orders</h2><p>All online prices and quotations are subject to final engineering review, availability, and confirmation. Formal written quotations remain valid for 30 days unless otherwise stated.</p><h2>3. Equipment Specifications &amp; Compliance</h2><p>Customers are responsible for verifying that selected cranes, hoists, end trucks, and components meet site structural, electrical, and duty-cycle requirements (CMAA, OSHA, ASME, and NEC standards).</p><h2>4. Shipping, Delivery &amp; Risk of Loss</h2><p>Freight charges and estimated transit times depend on the selected delivery method and carrier availability. Risk of loss passes to the buyer upon tender to the carrier unless agreed otherwise in writing.</p><h2>5. Warranty &amp; Limitation of Liability</h2><p>Equipment carries the applicable manufacturer warranty. AWC shall not be liable for indirect, incidental, or consequential damages arising from improper installation, unauthorized modification, or operation beyond rated capacity.</p>',
                'media_type' => 'image',
                'is_active' => true,
                'sort_order' => 8,
            ]
        );

        CmsSection::updateOrCreate(
            ['slug' => 'privacy_policy'],
            [
                'section_name' => 'Privacy Policy Page',
                'label' => 'Legal',
                'title' => 'Privacy Policy',
                'subtitle' => 'How American Wire & Crane collects, uses, and protects your information',
                'description' => '<h2>1. Information We Collect</h2><p>We collect contact and business details you provide when creating an account, placing an order, submitting a contact inquiry, or requesting an engineering quote (such as your name, company, email address, phone number, and shipping address).</p><h2>2. How We Use Your Information</h2><p>Your information is used to process orders, coordinate freight and field services, respond to technical inquiries, manage your account, and improve our products and digital experience.</p><h2>3. Data Security &amp; Retention</h2><p>We implement appropriate technical and organizational safeguards to protect your personal and commercial data against unauthorized access, alteration, or disclosure.</p><h2>4. Cookies &amp; Session Data</h2><p>We use essential cookies and local storage to maintain your authentication session, shopping cart, and site preferences.</p><h2>5. Contact Us</h2><p>If you have questions regarding this Privacy Policy or wish to update or delete your account information, please reach out through our <a href="/contact">Contact page</a>.</p>',
                'media_type' => 'image',
                'is_active' => true,
                'sort_order' => 9,
            ]
        );
    }

    public function down(): void
    {
        CmsSection::whereIn('slug', ['terms_and_conditions', 'privacy_policy'])->delete();
    }
};

