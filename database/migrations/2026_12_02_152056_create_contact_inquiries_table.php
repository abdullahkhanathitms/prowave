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
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->string('email', 180);
            $table->string('phone', 50);
            $table->string('company_name', 150)->nullable();
            $table->string('required_service', 160);
            $table->string('budget', 100)->nullable();
            $table->text('project_description');
            $table->string('status', 40)->default('new');
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');
    }
};
