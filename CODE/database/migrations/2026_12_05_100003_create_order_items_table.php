<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Requires the `products` table to exist first: rename the timestamp prefix of the
// orders migrations if the products migration is dated later than 2026_12_05_100002.
return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');                        // snapshot: survives product edits/deletes
            $table->unsignedBigInteger('guest_price');             // list price at purchase time
            $table->unsignedBigInteger('unit_price');              // price actually charged (member price if member)
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('line_total');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
