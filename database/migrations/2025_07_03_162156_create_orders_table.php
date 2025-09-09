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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('image')->nullable();
            $table->json('location')->nullable();
            $table->unsignedBigInteger('deadline')->nullable();
            $table->decimal('min_budget', 10, 2);
            $table->decimal('max_budget', 10, 2);
            $table->boolean('is_physical')->default(0);
            $table->boolean('is_location_available')->default(false);
            $table->timestamp('closed_at')->nullable();
            $table->boolean('is_public')->default(1);
            $table->decimal('price_determined')->nullable();
            $table->unsignedBigInteger('duration_determined')->nullable();
            $table->enum('status', ['open_for_offers', 'in_progress', 'completed', 'cancelled'])->default('open_for_offers');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('provider_id')->nullable()->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
            $table->fullText(['title', 'description']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
