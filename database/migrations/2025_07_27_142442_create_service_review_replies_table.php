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
        Schema::create('service_review_replies', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->integer('recommend_rating')->max(5)->default(1);
            $table->integer('service_quality_rating')->max(5)->default(1);
            $table->integer('communication_rating')->max(5)->default(1);
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('provider_id')->constrained('users', 'id')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('purchase_id')->constrained('service_purchases')->onDelete('cascade');
            $table->foreignId('review_id')->constrained('service_reviews')->onDelete('cascade');
            $table->unique(['review_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_review_replies');
    }
};
