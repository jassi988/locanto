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
        Schema::create('ad_body_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ad_id');
            $table->string('body_type')->nullable();     // Slim, Athletic, Curvy, Plus-size
            $table->string('hair_color')->nullable();    // Black, Blonde, Brown, Red
            $table->string('breast_size')->nullable();   // 32B, 34C, 36D
            $table->string('breast_type')->nullable();   // Natural, Implants
            $table->string('height')->nullable();        // 5ft 4in / 163cm
            $table->string('weight')->nullable();        // 55kg
            $table->string('eye_color')->nullable();     // Brown, Blue, Green
            $table->string('skin_tone')->nullable();     // Fair, Wheatish, Dark
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_body_details');
    }
};
