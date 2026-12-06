<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Remove this file if the products table already exists. Checkout only needs: id, name, price (VND), stock.
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            return;
        }
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price');               // whole VND, guest price
            $table->unsignedInteger('stock')->default(0);
            $table->string('roast_level', 20)->nullable();     // light | medium | dark
            $table->string('origin', 100)->nullable();
            $table->unsignedInteger('weight_grams')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
