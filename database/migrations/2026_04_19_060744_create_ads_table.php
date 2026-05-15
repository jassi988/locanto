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
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('city_id');

            // Post info
            $table->string('title');
            $table->longText('description');
            $table->string('slug')->unique()->nullable();

            // Mandatory personal info
            $table->string('name');
            $table->enum('gender', ['female', 'male', 'transgender', 'other']);
            $table->string('nationality');
            $table->string('ethnicity');
            $table->unsignedTinyInteger('age');

            // Contact
            $table->string('whatsapp_number', 20);
            $table->string('alt_contact', 20)->nullable();

            // Status & lifecycle
            $table->enum('status', ['draft', 'pending', 'active', 'paused', 'promoted', 'expired', 'rejected'])
                ->default('draft');
            $table->unsignedSmallInteger('active_days')->default(42);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paused_at')->nullable();

            // Promotion
            $table->boolean('is_promoted')->default(false);
            $table->timestamp('promoted_at')->nullable();
            $table->timestamp('promoted_until')->nullable();

            // Analytics
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('contact_clicks')->default(0);

            // Admin
            $table->integer('sort_order')->default(0);
            $table->text('rejection_reason')->nullable();
            $table->unsignedBigInteger('approved_by');
            $table->timestamp('approved_at')->nullable();

            // Indexes
            $table->index(['status', 'expires_at']);
            $table->index(['city_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index('is_promoted');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
