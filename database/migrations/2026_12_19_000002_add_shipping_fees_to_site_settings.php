<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $settings = [
            [
                'key' => 'shipping_standard_fee',
                'value' => '150',
                'group' => 'shipping',
                'type' => 'number',
                'label' => 'Standard Industrial Freight Fee ($)',
            ],
            [
                'key' => 'shipping_express_fee',
                'value' => '350',
                'group' => 'shipping',
                'type' => 'number',
                'label' => 'Expedited Dedicated Carrier Fee ($)',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }

    public function down(): void
    {
        SiteSetting::whereIn('key', ['shipping_standard_fee', 'shipping_express_fee'])->delete();
    }
};

