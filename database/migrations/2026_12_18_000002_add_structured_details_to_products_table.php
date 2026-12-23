<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('overview')->nullable()->after('description');
            $table->json('key_attributes')->nullable()->after('overview');
            $table->json('attributes')->nullable()->after('key_attributes');
            $table->json('service_docs')->nullable()->after('attributes');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['overview', 'key_attributes', 'attributes', 'service_docs']);
        });
    }
};

