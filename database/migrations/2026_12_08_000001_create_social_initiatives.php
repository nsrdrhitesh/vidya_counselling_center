<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('social_initiatives', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 180)->unique();
            $table->foreignId('media_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->text('short_description');
            $table->longText('detailed_content')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'display_order']);
        });
        Schema::create('social_initiative_slugs', function (Blueprint $table) {
            $table->string('slug', 180)->primary();
            $table->foreignId('social_initiative_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_initiative_slugs');
        Schema::dropIfExists('social_initiatives');
    }
};
