<?php

use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'overview_details')) {
                $table->text('overview_details')->nullable()->after('description');
            }
            if (!Schema::hasColumn('services', 'whats_included')) {
                $table->json('whats_included')->nullable()->after('overview_details');
            }
        });

        $defaultIncluded = [
            'On-site inspection & mechanical assessment',
            'EN / ISO 9001 safety compliance reporting',
            'Genuine OEM spare parts & calibration',
            'Signed service log & certification',
        ];

        Service::query()->each(function (Service $service) use ($defaultIncluded) {
            $updates = [];
            if (empty($service->overview_details)) {
                $updates['overview_details'] = 'Our certified field engineers execute ' . strtolower($service->title) . ' using OEM-calibrated diagnostics, genuine replacement parts, and full compliance documentation for industrial facilities.';
            }
            if (empty($service->whats_included)) {
                $updates['whats_included'] = $defaultIncluded;
            }
            if (!empty($updates)) {
                $service->update($updates);
            }
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['overview_details', 'whats_included']);
        });
    }
};

