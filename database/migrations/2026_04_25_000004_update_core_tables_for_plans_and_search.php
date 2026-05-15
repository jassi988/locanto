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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('current_plan_id')->nullable()->after('status')->constrained('plans')->nullOnDelete();
            $table->index(['role', 'status', 'current_plan_id']);
        });

        Schema::table('cities', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
            $table->unique(['district_id', 'slug']);
        });

        Schema::table('ads', function (Blueprint $table) {
            $table->foreignId('plan_id')->nullable()->after('user_id')->constrained('plans')->nullOnDelete();
        });

        DB::statement("ALTER TABLE ads MODIFY status ENUM('draft', 'pending', 'active', 'paused', 'expired', 'rejected') DEFAULT 'draft'");
        DB::statement('ALTER TABLE ads MODIFY approved_by BIGINT UNSIGNED NULL');

        Schema::table('ads', function (Blueprint $table) {
            $table->index(['city_id', 'status', 'published_at']);
            $table->index(['is_promoted', 'promoted_until']);
        });

        Schema::table('ad_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('resolved_by')->nullable()->change();
        });

        Schema::table('ad_settings', function (Blueprint $table) {
            $table->dropColumn(['default_active_days', 'max_ads_per_user', 'promotion_days', 'promotion_price']);
            $table->unsignedSmallInteger('search_page_size')->default(20)->after('max_images');
            $table->boolean('promoted_first_in_search')->default(true)->after('require_approval');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ad_settings', function (Blueprint $table) {
            $table->dropColumn(['search_page_size', 'promoted_first_in_search']);
            $table->unsignedSmallInteger('default_active_days')->default(42);
            $table->unsignedTinyInteger('max_ads_per_user')->default(5);
            $table->unsignedSmallInteger('promotion_days')->default(7);
            $table->decimal('promotion_price', 8, 2)->default(0.00);
        });

        Schema::table('ad_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('resolved_by')->nullable(false)->change();
        });

        Schema::table('ads', function (Blueprint $table) {
            $table->dropIndex(['city_id', 'status', 'published_at']);
            $table->dropIndex(['is_promoted', 'promoted_until']);
            $table->dropConstrainedForeignId('plan_id');
        });

        DB::statement("ALTER TABLE ads MODIFY status ENUM('draft', 'pending', 'active', 'paused', 'promoted', 'expired', 'rejected') DEFAULT 'draft'");
        DB::statement('ALTER TABLE ads MODIFY approved_by BIGINT UNSIGNED NOT NULL');

        Schema::table('cities', function (Blueprint $table) {
            $table->dropUnique(['district_id', 'slug']);
            $table->dropColumn('slug');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'status', 'current_plan_id']);
            $table->dropConstrainedForeignId('current_plan_id');
        });
    }
};
