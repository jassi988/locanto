<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('states', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('code');
            $table->unique('external_id');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('state_id');
            $table->unique(['state_id', 'external_id']);
        });

        Schema::table('ads', function (Blueprint $table) {
            $table->foreignId('district_id')->nullable()->after('plan_id')->constrained('districts')->nullOnDelete();
            $table->index(['district_id', 'status', 'published_at']);
        });

        DB::statement('UPDATE ads INNER JOIN cities ON cities.id = ads.city_id SET ads.district_id = cities.district_id WHERE ads.city_id IS NOT NULL');

        Schema::table('ads', function (Blueprint $table) {
            $table->dropIndex(['city_id', 'status']);
            $table->dropColumn('city_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->unsignedBigInteger('city_id')->nullable()->after('district_id');
            $table->index(['city_id', 'status']);
        });

        DB::statement('UPDATE ads INNER JOIN cities ON cities.district_id = ads.district_id SET ads.city_id = cities.id WHERE ads.district_id IS NOT NULL');

        Schema::table('ads', function (Blueprint $table) {
            $table->dropIndex(['district_id', 'status', 'published_at']);
            $table->dropConstrainedForeignId('district_id');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->dropUnique(['state_id', 'external_id']);
            $table->dropColumn('external_id');
        });

        Schema::table('states', function (Blueprint $table) {
            $table->dropUnique(['external_id']);
            $table->dropColumn('external_id');
        });
    }
};
