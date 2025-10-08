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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('bg_color');
            $table->string('icon_name');
            $table->boolean('is_active')->default(1);
            $table->longText('image');
            $table->decimal('contact_fee', 10, 2)->nullable();
            $table->decimal('platform_fee', 10, 2)->nullable();
            $table->enum('platform_fee_type', ['fixed', 'percentage'])->nullable();
            $table->decimal('client_order_fee', 10, 2)->nullable();
            $table->enum('client_order_fee_type', ['fixed', 'percentage'])->nullable();
            $table->timestamps();
            $table->fullText(['title_en', 'title_ar']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
