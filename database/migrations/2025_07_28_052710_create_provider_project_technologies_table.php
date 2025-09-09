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
        Schema::create('provider_project_technologies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('provider_projects', 'id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('technology_id')->constrained('technologies_useds', 'id')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_project_technologies');
    }
};
