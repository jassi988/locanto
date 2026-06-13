<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pivot for ad-services
        Schema::table('ad_services', function (Blueprint $table) {
            $table->index('ad_id');
            $table->index('service_id');
        });
        // Districts to states relation
        Schema::table('districts', function (Blueprint $table) {
            $table->index('state_id');
        });
        // Services to category
        Schema::table('services', function (Blueprint $table) {
            $table->index('category_id');
        });
        // Ad images to ad
        Schema::table('ad_images', function (Blueprint $table) {
            $table->index('ad_id');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ad_services', function (Blueprint $table) {
            $table->dropIndex(['ad_id']);
            $table->dropIndex(['service_id']);
        });
        Schema::table('districts', function (Blueprint $table) {
            $table->dropIndex(['state_id']);
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
        });
        Schema::table('ad_images', function (Blueprint $table) {
            $table->dropIndex(['ad_id']);
        });
    }
};
