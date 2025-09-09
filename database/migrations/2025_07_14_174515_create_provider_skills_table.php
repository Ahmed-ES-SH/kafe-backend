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
        Schema::create('provider_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('users', 'id')->onDelete('cascade');
            $table->string('skill_name'); // direct name of the skill
            $table->string('level')->nullable(); // e.g. beginner, intermediate, expert
            $table->integer('years_experience')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_skills');
    }
};
