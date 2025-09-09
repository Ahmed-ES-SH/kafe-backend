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
            $table->string('title');
            $table->text('description');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // مقدم الخدمة
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->decimal('price', 10, 2);
            $table->decimal('contact_fee', 10, 2)->nullable();
            $table->decimal('platform_fee', 10, 2)->nullable();
            $table->enum('platform_fee_type', ['fixed', 'percentage'])->nullable();
            $table->integer('delivery_time'); // بالأيام
            $table->integer('revisions_numbers');
            $table->json('location')->nullable();
            $table->boolean('is_physical')->default(0);
            $table->string('image')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            $table->boolean('is_reviewed')->default(false);
            $table->float('rating')->default(0);
            $table->boolean('active')->default(0);
            $table->integer('order');
            $table->integer('orders_count')->default(0);
            $table->timestamps();
            $table->fullText(['title', 'description']);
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
