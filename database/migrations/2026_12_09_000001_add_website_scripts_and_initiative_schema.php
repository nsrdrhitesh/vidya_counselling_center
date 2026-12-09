<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('social_initiatives', fn (Blueprint $table) => $table->text('manual_schema')->nullable());
        Schema::create('website_scripts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->text('content');
            $table->string('placement', 16);
            $table->string('scope', 16);
            $table->json('targets')->nullable();
            $table->string('strategy', 12);
            $table->boolean('enabled')->default(false);
            $table->unsignedInteger('priority')->default(100);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['enabled', 'priority', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_scripts');
        Schema::table('social_initiatives', fn (Blueprint $table) => $table->dropColumn('manual_schema'));
    }
};
