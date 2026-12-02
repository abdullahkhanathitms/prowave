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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('slug', 160)->unique();
            $table->string('category', 120)->index();
            $table->string('category_slug', 120)->index();
            $table->text('short_description');
            $table->longText('full_description');
            $table->json('business_challenges')->nullable();
            $table->text('our_solution')->nullable();
            $table->json('key_features')->nullable();
            $table->json('benefits')->nullable();
            $table->string('icon', 80)->default('code-2');
            $table->string('image', 255)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
