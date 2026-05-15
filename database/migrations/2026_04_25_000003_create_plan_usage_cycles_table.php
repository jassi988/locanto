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
        Schema::create('plan_usage_cycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained()->restrictOnDelete();
            $table->date('cycle_start');
            $table->date('cycle_end');
            $table->unsignedInteger('ads_posted_count')->default(0);
            $table->unsignedInteger('promotions_used_count')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'cycle_start', 'cycle_end']);
            $table->index(['plan_id', 'cycle_start']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_usage_cycles');
    }
};
