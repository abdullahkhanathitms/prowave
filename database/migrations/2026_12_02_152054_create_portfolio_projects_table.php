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
        Schema::create('portfolio_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 180)->unique();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('category_id')->constrained('project_categories')->cascadeOnDelete();
            $table->string('subtitle', 180)->nullable();
            $table->text('short_description');
            $table->longText('full_description');
            $table->text('business_challenge')->nullable();
            $table->text('our_solution')->nullable();
            $table->string('cover_image', 255);
            $table->json('gallery_images')->nullable();
            $table->json('features')->nullable();
            $table->json('technology_stack')->nullable();
            $table->string('project_url', 255)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_draft_entry')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_projects');
    }
};
