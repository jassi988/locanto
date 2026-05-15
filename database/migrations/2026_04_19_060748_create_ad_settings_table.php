<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ad_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('default_active_days')->default(42);
            $table->unsignedTinyInteger('min_images')->default(2);
            $table->unsignedTinyInteger('max_images')->default(15);
            $table->unsignedTinyInteger('max_ads_per_user')->default(5);
            $table->unsignedSmallInteger('promotion_days')->default(7);
            $table->decimal('promotion_price', 8, 2)->default(0.00);
            $table->boolean('require_approval')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_settings');
    }
};
