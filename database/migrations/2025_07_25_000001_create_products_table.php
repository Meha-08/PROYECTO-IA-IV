<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('title', 255);
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->timestamp('discount_start')->nullable();
            $table->timestamp('discount_end')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('qr_image', 500)->nullable();

            $table->timestamps();

            $table->index('is_active');
            $table->index('discount_end');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
