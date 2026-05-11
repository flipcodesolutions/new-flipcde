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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->enum('status', ['active', 'inactive'])->nullable()->default('active');
            $table->string('image', 255)->nullable();
            $table->string('image_mobile', 255)->nullable();
            $table->string('image_seo', 255)->nullable();
            $table->string('image_social_media', 255)->nullable();
            $table->text('detail')->nullable();
            $table->longText('detail_mobile')->nullable();
            $table->longText('detail_seo')->nullable();
            $table->longText('detail_social_media')->nullable();
            $table->timestamps();
            $table->longText('platform')->nullable()->collation('utf8mb4_bin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
