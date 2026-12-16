<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->string('name', 150)->nullable()->change();
            $table->string('role', 150)->nullable()->change();
            $table->boolean('show_details')->default(false)->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn('show_details');
            $table->string('name', 150)->nullable(false)->change();
            $table->string('role', 150)->nullable(false)->change();
        });
    }
};
